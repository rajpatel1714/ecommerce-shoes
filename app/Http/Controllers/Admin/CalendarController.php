<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminCalendarNote;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index()
    {
        return view('admin.calendar.index');
    }

    public function events(Request $request)
    {
        $start = $request->query('start');
        $end = $request->query('end');

        $events = collect();

        $orders = Order::with('user:id,name')
            ->whereBetween('created_at', [$start, $end])
            ->get();
        foreach ($orders as $order) {
            $label = $order->order_no ?: ('#' . $order->id);
            $events->push([
                'id' => 'order-created-' . $order->id,
                'title' => "Order Created {$label}",
                'start' => $order->created_at->toIso8601String(),
                'color' => '#2563eb',
                'extendedProps' => [
                    'type' => 'order_created',
                    'order_no' => $label,
                    'user_name' => $order->full_name ?: optional($order->user)->name,
                    'amount' => $order->amount,
                    'status' => $order->order_status,
                    'payment_method' => $order->payment_method,
                ],
            ]);
        }

        $statusOrders = Order::with('user:id,name')
            ->whereIn('order_status', ['delivered', 'canceled', 'cancelled'])
            ->whereBetween('updated_at', [$start, $end])
            ->get();

        foreach ($statusOrders as $order) {
            $label = $order->order_no ?: ('#' . $order->id);
            $isDelivered = $order->order_status === 'delivered';

            $events->push([
                'id' => 'order-status-' . $order->id,
                'title' => $isDelivered ? "Delivered {$label}" : "Canceled {$label}",
                'start' => $order->updated_at->toIso8601String(),
                'color' => $isDelivered ? '#16a34a' : '#dc2626',
                'extendedProps' => [
                    'type' => 'order_status',
                    'order_no' => $label,
                    'user_name' => $order->full_name ?: optional($order->user)->name,
                    'status' => $order->order_status,
                    'amount' => $order->amount,
                    'payment_method' => $order->payment_method,
                ],
            ]);
        }

        $categories = Category::whereBetween('created_at', [$start, $end])->get();
        foreach ($categories as $category) {
            $events->push([
                'id' => 'cat-' . $category->id,
                'title' => "Category Added: {$category->name}",
                'start' => $category->created_at->toIso8601String(),
                'color' => '#8b5cf6',
                'extendedProps' => [
                    'type' => 'category',
                    'entity_id' => $category->id,
                    'name' => $category->name,
                ],
            ]);
        }

        $products = Product::whereBetween('created_at', [$start, $end])->get();
        foreach ($products as $product) {
            $events->push([
                'id' => 'product-' . $product->id,
                'title' => "Product Added: {$product->name}",
                'start' => $product->created_at->toIso8601String(),
                'color' => '#f59e0b',
                'extendedProps' => [
                    'type' => 'product',
                    'entity_id' => $product->id,
                    'name' => $product->name,
                ],
            ]);
        }

        $users = User::whereBetween('created_at', [$start, $end])->get();
        foreach ($users as $user) {
            $events->push([
                'id' => 'user-' . $user->id,
                'title' => "New User: {$user->name}",
                'start' => $user->created_at->toIso8601String(),
                'color' => '#0ea5e9',
                'extendedProps' => [
                    'type' => 'user',
                    'entity_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
            ]);
        }

        $notes = AdminCalendarNote::whereBetween('reminder_at', [$start, $end])->get();
        foreach ($notes as $note) {
            $color = match ($note->priority) {
                'high' => '#ef4444',
                'low' => '#22c55e',
                default => '#f97316',
            };

            $events->push([
                'id' => 'note-' . $note->id,
                'title' => "Reminder: {$note->title}",
                'start' => $note->reminder_at->toIso8601String(),
                'color' => $color,
                'extendedProps' => [
                    'type' => 'reminder',
                    'reminder_id' => $note->id,
                    'notes' => $note->notes,
                    'priority' => $note->priority,
                    'is_done' => $note->is_done,
                ],
            ]);
        }
        return response()->json($events->values());
    }

    public function dayEvents(Request $request)
    {
        $date = $request->query('date');
        if (!$date || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return redirect()->route('admin.calendar.index')->with('error', 'Date is required.');
        }

        $start = \Carbon\Carbon::parse($date)->startOfDay();
        $end = \Carbon\Carbon::parse($date)->endOfDay();

        $items = collect();

        $orders = \App\Models\Order::with('user:id,name')
            ->whereBetween('created_at', [$start, $end])
            ->get();
        foreach ($orders as $order) {
            $label = $order->order_no ?: ('#' . $order->id);
            $items->push([
                'sort_at' => $order->created_at->timestamp,
                'time' => $order->created_at->format('h:ia'),
                'title' => "Order Created {$label}",
                'type' => 'order_created',
                'color' => '#2563eb',
                'order_no' => $label,
                'user_name' => $order->full_name ?: optional($order->user)->name,
                'amount' => $order->amount,
                'status' => $order->order_status,
                'payment_method' => $order->payment_method,
            ]);
        }

        $statusOrders = \App\Models\Order::with('user:id,name')
            ->whereIn('order_status', ['delivered', 'canceled', 'cancelled'])
            ->whereBetween('updated_at', [$start, $end])
            ->get();

        foreach ($statusOrders as $order) {
            $label = $order->order_no ?: ('#' . $order->id);
            $isDelivered = $order->order_status === 'delivered';
            $items->push([
                'sort_at' => $order->updated_at->timestamp,
                'time' => $order->updated_at->format('h:ia'),
                'title' => $isDelivered ? "Delivered {$label}" : "Canceled {$label}",
                'type' => 'order_status',
                'color' => $isDelivered ? '#16a34a' : '#dc2626',
                'order_no' => $label,
                'user_name' => $order->full_name ?: optional($order->user)->name,
                'amount' => $order->amount,
                'status' => $order->order_status,
                'payment_method' => $order->payment_method,
            ]);
        }

        $categories = \App\Models\Category::whereBetween('created_at', [$start, $end])->get();
        foreach ($categories as $category) {
            $items->push([
                'sort_at' => $category->created_at->timestamp,
                'time' => $category->created_at->format('h:ia'),
                'title' => "Category Added: {$category->name}",
                'type' => 'category',
                'color' => '#8b5cf6',
                'name' => $category->name,
            ]);
        }

        $products = \App\Models\Product::whereBetween('created_at', [$start, $end])->get();
        foreach ($products as $product) {
            $items->push([
                'sort_at' => $product->created_at->timestamp,
                'time' => $product->created_at->format('h:ia'),
                'title' => "Product Added: {$product->name}",
                'type' => 'product',
                'color' => '#f59e0b',
                'name' => $product->name,
            ]);
        }

        $users = \App\Models\User::whereBetween('created_at', [$start, $end])->get();
        foreach ($users as $user) {
            $items->push([
                'sort_at' => $user->created_at->timestamp,
                'time' => $user->created_at->format('h:ia'),
                'title' => "New User: {$user->name}",
                'type' => 'user',
                'color' => '#0ea5e9',
                'name' => $user->name,
                'email' => $user->email,
            ]);
        }

        $reminders = \App\Models\AdminCalendarNote::whereBetween('reminder_at', [$start, $end])->get();
        foreach ($reminders as $note) {
            $color = $note->priority === 'high' ? '#ef4444' : ($note->priority === 'low' ? '#22c55e' : '#f97316');
            $items->push([
                'sort_at' => $note->reminder_at->timestamp,
                'time' => $note->reminder_at->format('h:ia'),
                'title' => "Reminder: {$note->title}",
                'type' => 'reminder',
                'color' => $color,
                'reminder_id' => $note->id,
                'notes' => $note->notes,
                'priority' => $note->priority,
            ]);
        }

        $items = $items
            ->sortBy('sort_at')
            ->values()
            ->map(function ($item) {
                unset($item['sort_at']);
                return $item;
            });

        return view('admin.calendar.events', [
            'date' => $start->toDateString(),
            'items' => $items,
        ]);
    }

    public function storeReminder(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'reminder_at' => 'required|date',
            'priority' => 'required|in:low,medium,high',
        ]);

        AdminCalendarNote::create([
            'admin_user_id' => auth('admin')->id(),
            'title' => $data['title'],
            'notes' => $data['notes'] ?? null,
            'reminder_at' => $data['reminder_at'],
            'priority' => $data['priority'],
            'is_done' => false,
        ]);

        return back()->with('success', 'Reminder added successfully.');
    }

    public function destroyReminder(AdminCalendarNote $note)
    {
        if ((int) $note->admin_user_id !== (int) auth('admin')->id()) {
            abort(403);
        }

        $note->delete();

        return back()->with('success', 'Reminder deleted successfully.');
    }

    public function markNotificationsRead(Request $request)
    {
        $admin = auth('admin')->user();

        if ($admin) {
            $admin->unreadNotifications()->update(['read_at' => now()]);
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back();
    }
}
