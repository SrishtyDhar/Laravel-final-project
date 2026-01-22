<?php

namespace App\Http\Controllers\Backend\Order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        // Fetch orders ordered by ID descending (newest first)
        $orders = Order::orderBy('id', 'desc')->paginate(10);

        return view('backend.order.order', compact('orders'));
    }
    // Delete
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->back();
    }
    // Order-View
    public function view($id)
    {
        $order = Order::findOrFail($id);
        return view('backend.order.orderView', compact('order'));
    }
}
