<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Restaurant;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $restaurants = Restaurant::all();
        return view('admin.products.create', compact('restaurants'));
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'name' => 'required',
        'price' => 'required',
        'restaurant_id' => 'required|exists:restaurants,id',
        'image' => 'nullable|image',
    ]);

    if ($request->hasFile('image')) {
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images'), $imageName);
        $data['image'] = $imageName;
    }

    Product::create($data);

    return redirect()->route('admin.products');
}

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $data['image'] = $imageName;
        }

        $product->update($data);

        return redirect()->route('admin.products.index');
    }

    public function delete($id)
    {
        Product::destroy($id);
        return back();
    }
}
