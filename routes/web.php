<?php

use Illuminate\Support\Facades\Route;
use App\Models\Order;
use App\Models\Customer;
use App\Models\ProductionLog;
use Illuminate\Http\Request;

Route::get('/', function (Request $request) {
    $search = $request->input('search');
    $status = $request->input('status');

    try {
        $orders = Order::with(['customer', 'productionLogs'])
            ->when($search, function ($query, $search) {
                $query->where('order_number', 'like', "%{$search}%")
                      ->orWhereHas('customer', function ($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                      });
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10);

        $stats = [
            'total' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'design' => Order::where('status', 'design')->count(),
            'printing' => Order::where('status', 'printing')->count(),
            'finishing' => Order::where('status', 'finishing')->count(),
            'completed' => Order::where('status', 'completed')->count(),
        ];
    } catch (\Exception $e) {
        // Fallback if db is not migrated on serverless first request
        $orders = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 10);
        $stats = ['total' => 0, 'pending' => 0, 'design' => 0, 'printing' => 0, 'finishing' => 0, 'completed' => 0];
    }

    return view('orders.index', compact('orders', 'stats', 'search', 'status'));
})->name('orders.index');

Route::get('/orders/create', function () {
    $customers = Customer::all();
    return view('orders.create', compact('customers'));
})->name('orders.create');

Route::post('/orders', function (Request $request) {
    $validated = $request->validate([
        'customer_name' => 'required_without:customer_id|string|max:255',
        'customer_phone' => 'required_without:customer_id|string|max:20',
        'customer_address' => 'nullable|string',
        'customer_id' => 'nullable|exists:customers,id',
        'product_type' => 'required|string|max:255',
        'quantity' => 'required|integer|min:1',
        'total_price' => 'required|numeric|min:0',
        'payment_status' => 'required|in:unpaid,down_payment,paid',
        'deadline' => 'required|date',
        'notes' => 'nullable|string',
    ]);

    if (empty($validated['customer_id'])) {
        $customer = Customer::create([
            'name' => $validated['customer_name'],
            'phone' => $validated['customer_phone'],
            'address' => $validated['customer_address'] ?? null,
        ]);
        $customerId = $customer->id;
    } else {
        $customerId = $validated['customer_id'];
    }

    $latestOrder = Order::latest('id')->first();
    $nextId = $latestOrder ? $latestOrder->id + 1 : 1;
    $orderNumber = 'PSN-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

    $order = Order::create([
        'order_number' => $orderNumber,
        'customer_id' => $customerId,
        'product_type' => $validated['product_type'],
        'quantity' => $validated['quantity'],
        'total_price' => $validated['total_price'],
        'status' => 'pending',
        'payment_status' => $validated['payment_status'],
        'deadline' => $validated['deadline'],
        'notes' => $validated['notes'] ?? null,
    ]);

    ProductionLog::create([
        'order_id' => $order->id,
        'stage' => 'pending',
        'operator_name' => 'Sistem Admin',
        'description' => 'Pesanan berhasil dibuat dan dimasukkan ke antrean.',
    ]);

    return redirect()->route('orders.index')->with('success', "Pesanan {$orderNumber} berhasil ditambahkan!");
})->name('orders.store');

Route::get('/production', function (Request $request) {
    $orders = Order::with(['customer', 'productionLogs'])
        ->whereIn('status', ['pending', 'design', 'printing', 'finishing'])
        ->orderBy('deadline', 'asc')
        ->get();

    return view('orders.production', compact('orders'));
})->name('orders.production');

Route::patch('/orders/{order}/status', function (Request $request, Order $order) {
    $validated = $request->validate([
        'status' => 'required|in:pending,design,printing,finishing,completed,cancelled',
        'operator_name' => 'required|string|max:255',
        'description' => 'nullable|string',
    ]);

    $order->update(['status' => $validated['status']]);

    ProductionLog::create([
        'order_id' => $order->id,
        'stage' => $validated['status'],
        'operator_name' => $validated['operator_name'],
        'description' => $validated['description'] ?? "Status diperbarui ke " . ucfirst($validated['status']),
    ]);

    return back()->with('success', "Status pesanan {$order->order_number} diperbarui!");
})->name('orders.update-status');
