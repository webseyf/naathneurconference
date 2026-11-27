<?php

namespace Tests\Feature;

use App\Models\BookOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_place_book_order_with_payment_proof(): void
    {
        Storage::fake('public');
        $fakeReceipt = UploadedFile::fake()->image('cbe_receipt.jpg', 600, 800);

        $response = $this->post('/books/order', [
            'book_slug' => 'queen-of-kings-edition-2',
            'customer_name' => 'Koang Deng',
            'customer_email' => 'koang@example.com',
            'phone_number' => '+251911223344',
            'whatsapp_number' => '+251911223344',
            'shipping_address' => 'Bole Subcity, House 452',
            'city' => 'Addis Ababa',
            'country' => 'Ethiopia',
            'quantity' => 1,
            'payment_method' => 'cbe_birr',
            'transaction_reference' => 'FT260001234567',
            'receipt_image' => $fakeReceipt,
            'customer_notes' => 'Please request Dr. Rebecca for dedication.',
        ]);

        $this->assertDatabaseHas('book_orders', [
            'book_slug' => 'queen-of-kings-edition-2',
            'customer_name' => 'Koang Deng',
            'customer_email' => 'koang@example.com',
            'payment_method' => 'cbe_birr',
            'status' => 'Pending Verification',
        ]);

        $order = BookOrder::where('customer_email', 'koang@example.com')->first();
        $this->assertNotNull($order);
        $this->assertStringStartsWith('BK-', $order->order_reference);

        $response->assertRedirect(route('books.confirmation', $order->order_reference));

        // Follow redirect to confirmation view
        $confirmationResponse = $this->get(route('books.confirmation', $order->order_reference));
        $confirmationResponse->assertStatus(200);
        $confirmationResponse->assertSee($order->order_reference);
        $confirmationResponse->assertSee('Koang Deng');
        $confirmationResponse->assertSee('Pending Verification');
        $confirmationResponse->assertSee('WhatsApp Desk');
        $confirmationResponse->assertSee('no automated PDF download is provided', false);
    }

    public function test_order_fails_without_receipt_proof(): void
    {
        $response = $this->post('/books/order', [
            'book_slug' => 'queen-of-kings-edition-2',
            'customer_name' => 'Koang Deng',
            'customer_email' => 'koang@example.com',
            'phone_number' => '+251911223344',
            'shipping_address' => 'Bole Subcity',
            'country' => 'Ethiopia',
            'payment_method' => 'cbe_birr',
            // receipt_image missing
        ]);

        $response->assertSessionHasErrors(['receipt_image']);
        $this->assertDatabaseCount('book_orders', 0);
    }

    public function test_admin_can_view_and_update_book_order_status(): void
    {
        $admin = User::factory()->create([
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $order = BookOrder::create([
            'order_reference' => 'BK-2026-TEST1',
            'book_slug' => 'queen-of-kings-edition-2',
            'book_title' => 'QUEEN OF KINGS',
            'customer_name' => 'Sarah Johnson',
            'customer_email' => 'sarah@example.com',
            'phone_number' => '+12025550199',
            'shipping_address' => '1200 K Street NW',
            'country' => 'United States',
            'quantity' => 1,
            'currency' => 'USD',
            'total_price' => '$100 USD',
            'payment_method' => 'cbe_usd',
            'status' => 'Pending Verification',
        ]);

        // Admin lists orders
        $listResponse = $this->actingAs($admin)->get('/admin/book-orders');
        $listResponse->assertStatus(200);
        $listResponse->assertSee('BK-2026-TEST1');
        $listResponse->assertSee('Sarah Johnson');

        // Admin views order detail
        $showResponse = $this->actingAs($admin)->get("/admin/book-orders/{$order->id}");
        $showResponse->assertStatus(200);
        $showResponse->assertSee('BK-2026-TEST1');
        $showResponse->assertSee('Commercial Bank of Ethiopia (USD: 1000811061631)');

        // Admin updates status to Payment Confirmed
        $patchResponse = $this->actingAs($admin)->patch("/admin/book-orders/{$order->id}/status", [
            'status' => 'Payment Confirmed',
            'admin_notes' => 'USD wire deposit confirmed via CBE international bank statement.',
        ]);

        $patchResponse->assertSessionHas('success');
        $order->refresh();
        $this->assertEquals('Payment Confirmed', $order->status);
        $this->assertStringContainsString('CBE international bank statement', $order->admin_notes);
    }
}
