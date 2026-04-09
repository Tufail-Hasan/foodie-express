<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    public function index()
    {
        $items = OrderItem::with(['order', 'food'])->get();
        return view('admin.order_items.index', compact('items'));
    }

    public function create()
    {
        $orders = Order::all();
         $products = Product::all();

        return view('admin.order_items.create', compact('orders', 'products'));
    }

    //public function store(Request $request)
    //{
        //$request->validate([
            //'order_id' => 'required',
            //'food_id' => 'required',
            //'quantity' => 'required|integer|min:1'
        //]);

        //OrderItem::create($request->all());

        //return redirect()->route('order_items.index');
    //}
    public function store(Request $request)
{
    $request->validate([
        'order_id' => 'required',
        'food_id' => 'required',
        'quantity' => 'required|integer|min:1'
    ]);

    $item = OrderItem::create($request->all());

    // total update
    $price = $item->food->price * $item->quantity;

    $order = Order::find($request->order_id);
    $order->increment('total_price', $price);

    return redirect()->route('admin.order_items.index');
}

    public function edit($id)
    {
        $item = OrderItem::findOrFail($id);
        $orders = Order::all();
        $foods = Product::all();

        return view('admin.order_items.edit', compact('item', 'orders', 'foods'));
    }

    public function update(Request $request, $id)
    {
        $item = OrderItem::findOrFail($id);

        $item->update($request->all());

        return redirect()->route('order_items.index');
    }

    public function delete($id)
    {
        OrderItem::destroy($id);
        return back();
    }
}
