<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Jobs\ProcessOrderJob;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with('customer')->get();
        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::all(); // список клиентов для выпадающего списка
        return view('orders.create', compact('customers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id'    => 'required|exists:customers,id',
            'number'         => 'required|string|max:255',
            'catalog_colors' => 'nullable|string|max:255',
            'number_colors'  => 'nullable|string|max:255',
            'height'         => 'nullable|numeric|min:0',
            'width'          => 'nullable|numeric|min:0',
            'amt'            => 'nullable|integer|min:1',
        ]);

        $validated['status'] = 'new';

        Order::create($validated);

        return redirect()->route('orders.index')->with('success', 'Заказ успешно создан!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        $customers = Customer::all(); // для выпадающего списка
        return view('orders.edit', compact('order', 'customers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'customer_id'    => 'required|exists:customers,id',
            'number'         => 'required|string|max:255',
            'catalog_colors' => 'nullable|string|max:255',
            'number_colors'  => 'nullable|string|max:255',
            'height'         => 'nullable|numeric|min:0',
            'width'          => 'nullable|numeric|min:0',
            'amt'            => 'nullable|integer|min:1',
            'status'         => 'nullable|string|max:255',
        ]);

        $order->update($validated);

        // Отправка задачи в очередь
        ProcessOrderJob::dispatch($order);

        return redirect()->route('orders.index')->with('success', 'Заказ обновлён и отправлен на обработку!');
    }

    public function process(Order $order)
    {
        ProcessOrderJob::dispatch($order);
        return redirect()->route('orders.index')->with('success', 'Заказ отправлен на обработку!');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Заказ удалён!');
    }
}
