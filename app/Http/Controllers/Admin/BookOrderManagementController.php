<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\BookOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BookOrderManagementController extends Controller
{
    /**
     * Display a listing of book orders with filtering and search.
     */
    public function index(Request $request)
    {
        $query = BookOrder::latest();

        // Filter by status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by book
        if ($request->filled('book') && $request->book !== 'all') {
            $query->where('book_slug', $request->book);
        }

        // Search query
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('order_reference', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhere('transaction_reference', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        // Status counts for badge tabs
        $counts = [
            'all' => BookOrder::count(),
            'pending' => BookOrder::where('status', 'Pending Verification')->count(),
            'confirmed' => BookOrder::where('status', 'Payment Confirmed')->count(),
            'completed' => BookOrder::where('status', 'Completed')->count(),
            'rejected' => BookOrder::where('status', 'Rejected')->count(),
        ];

        $books = BookOrder::getOfficialBooks();

        return view('admin.books.orders', compact('orders', 'counts', 'books'));
    }

    /**
     * Display the specified book order.
     */
    public function show(BookOrder $order)
    {
        $book = BookOrder::findBook($order->book_slug);
        return view('admin.books.show', compact('order', 'book'));
    }

    /**
     * Update the status and admin notes of a book order.
     */
    public function updateStatus(Request $request, BookOrder $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Pending Verification,Payment Confirmed,Completed,Rejected'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $oldStatus = $order->status;
        $order->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? $order->admin_notes,
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'book_order_status_updated',
            'description' => "Updated status of book order #{$order->order_reference} from '{$oldStatus}' to '{$order->status}'",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->back()->with('success', "Order #{$order->order_reference} has been updated to {$order->status}.");
    }

    /**
     * Remove the specified order from storage.
     */
    public function destroy(Request $request, BookOrder $order)
    {
        $ref = $order->order_reference;

        // Delete receipt file if exists
        if ($order->receipt_path && File::exists(public_path($order->receipt_path))) {
            File::delete(public_path($order->receipt_path));
        }

        $order->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'book_order_deleted',
            'description' => "Deleted book order #{$ref}",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.books.orders.index')->with('success', "Order #{$ref} deleted successfully.");
    }
}
