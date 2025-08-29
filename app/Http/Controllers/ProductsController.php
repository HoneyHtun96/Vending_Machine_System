<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductsController extends Controller
{
    public function __construct()
    {
        // Ensures only Admins can access management functions
        $this->middleware('admin')->except(['index', 'show', 'purchase']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $products = Product::query();

        // Sorting feature
        if ($request->has('sort')) {
            $direction = $request->get('dir', 'asc');
            $products->orderBy($request->get('sort'), $direction);
        }

        // Pagination feature
        $products = $products->paginate(5);
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        Product::create($request->validated());
        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($request->validated());
        // $product->update($request->all());
        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }

    /**
     * Manages the purchasing process.
     */
    public function purchase(Request $request, Product $product)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $quantityToPurchase = $request->input('quantity');

        if ($product->quantity_available < $quantityToPurchase) {
            return back()->withErrors(['quantity' => 'Not enough stock available.']);
        }

        DB::transaction(function () use ($product, $quantityToPurchase) {
            // Updating product quantity
            $product->decrement('quantity_available', $quantityToPurchase);

            // Logging transactions
            Transaction::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $quantityToPurchase,
                'total_price' => $product->price * $quantityToPurchase,
            ]);
        });

        return redirect()->route('products.index')->with('success', 'Purchase successful!');
    }
}
