<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\BookOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BookOrderController extends Controller
{
    /**
     * Store a new book order with payment receipt proof.
     */
    public function store(Request $request)
    {
        $books = BookOrder::getOfficialBooks();
        $validSlugs = array_keys($books);

        $validated = $request->validate([
            'book_slug' => ['required', 'string', 'in:' . implode(',', $validSlugs)],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:50'],
            'whatsapp_number' => ['nullable', 'string', 'max:50'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
            'payment_method' => ['required', 'string', 'in:cbe_birr,cbe_usd,telebirr,international_wire,cash_pickup'],
            'transaction_reference' => ['nullable', 'string', 'max:100'],
            'receipt_image' => ['required', 'file', 'mimes:jpeg,png,jpg,webp,pdf', 'max:10240'], // 10MB
            'customer_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $book = $books[$validated['book_slug']];
        $quantity = (int) ($validated['quantity'] ?? 1);
        if ($quantity < 1) {
            $quantity = 1;
        }

        // Determine currency and price based on payment method
        $isUsd = in_array($validated['payment_method'], ['cbe_usd', 'international_wire']);
        $currency = $isUsd ? 'USD' : 'ETB';
        $totalPrice = $isUsd
            ? '$' . number_format($book['price_usd'] * $quantity) . ' USD'
            : 'ETB ' . number_format($book['price_etb'] * $quantity);

        // Upload payment receipt image to public uploads directory
        $receiptPath = null;
        if ($request->hasFile('receipt_image') && $request->file('receipt_image')->isValid()) {
            $uploadDir = public_path('uploads/book_receipts');
            if (!File::exists($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }

            $file = $request->file('receipt_image');
            $extension = $file->getClientOriginalExtension();
            $filename = 'receipt_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
            $file->move($uploadDir, $filename);
            $receiptPath = 'uploads/book_receipts/' . $filename;
        }

        $orderReference = BookOrder::generateOrderReference();

        $order = BookOrder::create([
            'order_reference' => $orderReference,
            'book_slug' => $book['slug'],
            'book_title' => $book['title'] . ' – ' . $book['subtitle'],
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'phone_number' => $validated['phone_number'],
            'whatsapp_number' => $validated['whatsapp_number'] ?? null,
            'shipping_address' => $validated['shipping_address'],
            'city' => $validated['city'] ?? null,
            'country' => $validated['country'],
            'quantity' => $quantity,
            'currency' => $currency,
            'total_price' => $totalPrice,
            'payment_method' => $validated['payment_method'],
            'transaction_reference' => $validated['transaction_reference'] ?? null,
            'receipt_path' => $receiptPath,
            'status' => 'Pending Verification',
            'admin_notes' => $validated['customer_notes'] ?? null,
        ]);

        // Log public activity
        try {
            ActivityLog::create([
                'action' => 'book_order_placed',
                'description' => "New book order {$order->order_reference} placed by {$order->customer_name} for {$book['title']}",
                'ip_address' => $request->ip(),
            ]);
        } catch (\Throwable $e) {
            // Ignore activity log errors in case table is not ready
        }

        return redirect()->route('books.confirmation', $order->order_reference)
            ->with('success', 'Your book order has been placed successfully! The Secretariat will verify your payment proof.');
    }

    /**
     * Show order confirmation page.
     */
    public function confirmation(string $reference)
    {
        $order = BookOrder::where('order_reference', $reference)->firstOrFail();
        $book = BookOrder::findBook($order->book_slug);

        return view('public.book-order-confirmation', compact('order', 'book'));
    }
}
