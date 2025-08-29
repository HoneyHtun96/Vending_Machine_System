<x-app-layout>
    <div style="max-width:400px; margin:40px auto; background:#fff; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.08); padding:32px;">
        <h1 style="text-align:center; margin-bottom:18px; color:#17a2b8;">{{ $product->name }}</h1>
        <p style="font-size:1.1em; margin-bottom:10px;"><strong>Price:</strong> ${{ number_format($product->price, 2) }}</p>
        <p style="font-size:1.1em; margin-bottom:22px;"><strong>Quantity Available:</strong> {{ $product->quantity_available }}</p>

        <form action="{{ route('products.purchase', $product) }}" method="POST" style="margin-top:10px;">
            @csrf
            <label for="quantity" style="display:block; margin-bottom:6px; font-weight:500;">Quantity:</label>
            <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $product->quantity_available }}"
                style="width:100%; padding:8px 12px; border:1px solid #ced4da; border-radius:4px; margin-bottom:16px;">
            <button type="submit"
                style="width:100%; background:#17a2b8; color:#fff; border:none; padding:10px 0; border-radius:4px; font-size:1.1em; font-weight:500; cursor:pointer; transition:background 0.2s;">
                Purchase
            </button>
        </form>
    </div>
</x-app-layout>
