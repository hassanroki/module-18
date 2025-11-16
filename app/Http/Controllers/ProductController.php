<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    // All Products
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->paginate(8);
        return view('products.index', compact('products'));
    }

    // Product Create
    public function create()
    {
        return view('products.create');
    }

    // Product Store
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|string|unique:products,product_id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'stock' => 'nullable|integer',
            'image_base64' => 'required|string'
        ]);

        $product = Product::create([
            'product_id' => $data['product_id'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'stock' => $data['stock'] ?? null,
            'image' => $data['image_base64']
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    // Individual Product Show
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    // Single Product Edit
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    // Single Product Update
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'product_id' => [
                'required',
                'string',
                Rule::unique('products', 'product_id')->ignore($product->id)
            ],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'stock' => 'nullable|integer',
            'image_base64' => 'nullable|string'
        ]);

        $product->product_id = $data['product_id'];
        $product->name = $data['name'];
        $product->description = $data['description'] ?? null;
        $product->price = $data['price'];
        $product->stock = $data['stock'] ?? null;

        if (!empty($data['image_base64'])) {
            $product->image = $data['image_base64'];
        }

        $product->save();

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    // Delete
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
