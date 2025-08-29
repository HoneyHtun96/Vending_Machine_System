<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductsApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $products = Product::query();

        if ($request->has('sort')) {
            $direction = $request->get('dir', 'asc');
            $products->orderBy($request->get('sort'), $direction);
        }

        return response()->json($products->paginate(10));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $this->authorizeAdmin();
        $product = Product::create($request->validated());
        return response()->json(['message' => 'Product created', 'product' => $product], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return response()->json($product);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $this->authorizeAdmin();
        $product->update($request->validated());
        return response()->json(['message' => 'Product updated', 'product' => $product]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $this->authorizeAdmin();
        $product->delete();
        return response()->json(['message' => 'Product deleted']);
    }

    public function purchase(Request $request, Product $product)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $quantityToPurchase = $request->input('quantity');

        if ($product->quantity_available < $quantityToPurchase) {
            return response()->json(['error' => 'Not enough stock available'], 400);
        }

        DB::transaction(function () use ($product, $quantityToPurchase) {
            $product->decrement('quantity_available', $quantityToPurchase);

            Transaction::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $quantityToPurchase,
                'total_price' => $product->price * $quantityToPurchase,
            ]);
        });

        return response()->json(['message' => 'Purchase successful']);
    }
    private function authorizeAdmin()
    {
        $user = Auth::user();
        if (! $user || $user->role !== 'Admin') {
            abort(403, 'Only admins can perform this action');
        }
    }
}
