<x-app-layout>
    <div style="max-width:400px; margin:40px auto; background:#fff; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.08); padding:32px;">
        <h1 style="text-align:center; margin-bottom:24px; color:#c7a747;">Edit Product: {{ $product->name }}</h1>
        <form action="{{ route('products.update', $product) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom:18px;">
                <label for="name" style="display:block; margin-bottom:6px; font-weight:500;">Product Name:</label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required
                    style="width:100%; padding:8px 12px; border:1px solid #ced4da; border-radius:4px;">
                @error('name')
                    <div style="color: #dc3545; margin-top:4px; font-size:0.95em;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label for="price" style="display:block; margin-bottom:6px; font-weight:500;">Price (USD):</label>
                <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" step="0.001" min="0.001" required
                    style="width:100%; padding:8px 12px; border:1px solid #ced4da; border-radius:4px;">
                @error('price')
                    <div style="color: #dc3545; margin-top:4px; font-size:0.95em;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom:24px;">
                <label for="quantity_available" style="display:block; margin-bottom:6px; font-weight:500;">Quantity Available:</label>
                <input type="number" id="quantity_available" name="quantity_available" value="{{ old('quantity_available', $product->quantity_available) }}" min="0" required
                    style="width:100%; padding:8px 12px; border:1px solid #ced4da; border-radius:4px;">
                @error('quantity_available')
                    <div style="color: #dc3545; margin-top:4px; font-size:0.95em;">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit"
                style="width:100%; background:#c7a747; color:#212529; border:none; padding:10px 0; border-radius:4px; font-size:1.1em; font-weight:500; cursor:pointer; transition:background 0.2s;">
                Update Product
            </button>
        </form>
    </div>
</x-app-layout>
