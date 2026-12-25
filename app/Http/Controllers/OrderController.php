<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // List orders with search and filters
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'from'   => ['nullable', 'date'],
            'to'     => ['nullable', 'date', ...($request->filled('from') ? ['after_or_equal:from'] : [])],
            'status' => ['nullable', 'in:' . implode(',', Order::STATUSES)],
        ]);

        $orders = Order::with('items')
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('order_number', 'like', "%{$search}%")
                      ->orWhere('customer_ref', 'like', "%{$search}%")
                      ->orWhereHas('items', fn ($i) => $i->where('item_name', 'like', "%{$search}%"));
                });
            })
            ->when($filters['from'] ?? null, fn ($q, $from) => $q->whereDate('ordered_at', '>=', $from))
            ->when($filters['to'] ?? null, fn ($q, $to) => $q->whereDate('ordered_at', '<=', $to))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('ordered_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact('orders', 'filters'));
    }

    public function create()
    {
        $order = new Order(['ordered_at' => now(), 'status' => 'placed']);

        return view('orders.create', compact('order'));
    }

    public function store(OrderRequest $request)
    {
        $order = DB::transaction(function () use ($request) {
            // Temporary unique number, replaced once we know the id
            $order = new Order(['order_number' => (string) Str::uuid()]);
            $this->saveOrder($order, $request->validated());
            $order->update(['order_number' => 'ORD-' . str_pad($order->id, 4, '0', STR_PAD_LEFT)]);

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('success', 'Order created successfully.');
    }

    public function show(Order $order)
    {
        $order->load('items');

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load('items');

        return view('orders.edit', compact('order'));
    }

    public function update(OrderRequest $request, Order $order)
    {
        DB::transaction(fn () => $this->saveOrder($order, $request->validated()));

        return redirect()->route('orders.show', $order)->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order)
    {
        $order->delete(); // items are removed by cascade

        return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
    }

    // One-click status change from the list, dashboard or details page
    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', Order::STATUSES)],
        ]);

        // A served or cancelled order is closed
        if (! $order->nextStatuses() || ! in_array($data['status'], $order->nextStatuses())) {
            return back()->with('error', "{$order->order_number} cannot be moved to {$data['status']}.");
        }

        $order->update($data);

        return back()->with('success', "{$order->order_number} is now {$data['status']}.");
    }

    // Shared by store() and update(). Total is calculated on the server.
    private function saveOrder(Order $order, array $data): void
    {
        $total = collect($data['items'])->sum(fn ($item) => $item['quantity'] * $item['price']);

        $order->fill([
            'customer_ref' => $data['customer_ref'],
            'ordered_at'   => $data['ordered_at'],
            'status'       => $data['status'],
            'total_amount' => $total,
        ])->save();

        $order->items()->delete();
        $order->items()->createMany(array_values($data['items']));
    }
}
