<x-app-layout>
    <div style="max-width:900px; margin:40px auto; background:#fff; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,0.08); padding:32px;">
        <h1 style="text-align:center; margin-bottom:28px; color:#28a745; font-size:2em; font-weight:700;">Vending Machine Products</h1>

        @auth
            @if(Auth::user()->role === 'Admin')
                <a href="{{ route('products.create') }}"
                   style="display:inline-block; margin-bottom:24px; padding:3px 10px;
                          background:linear-gradient(90deg,#28a745 0%,#43e97b 100%);
                          color:#fff; border:none; border-radius:8px; text-decoration:none;
                          font-weight:700; font-size:1.15em; box-shadow:0 4px 16px rgba(40,167,69,0.10);
                          letter-spacing:0.5px; transition:background 0.2s, box-shadow 0.2s, transform 0.2s;">
                    <span style="font-size:1.3em; vertical-align:middle; margin-right:8px;">&#43;</span>
                    Create New Product
                </a>
            @endif
        @endauth

        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; margin-bottom:20px; font-size:1.05em;">
                <thead>
                    <tr style="background:#f8f9fa;">
                        <th style="padding:12px; border-bottom:2px solid #dee2e6; text-align:left;">
                            <a href="?sort=name&dir={{ request('sort')=='name' && request('dir')=='asc' ? 'desc' : 'asc' }}"
                               style="color:#007bff; text-decoration:none; font-weight:600;">
                                Name
                                @if(request('sort')=='name')
                                    {!! request('dir')=='asc' ? '▲' : '▼' !!}
                                @endif
                            </a>
                        </th>
                        <th style="padding:12px; border-bottom:2px solid #dee2e6; text-align:left;">
                            <a href="?sort=price&dir={{ request('sort')=='price' && request('dir')=='asc' ? 'desc' : 'asc' }}"
                               style="color:#007bff; text-decoration:none; font-weight:600;">
                                Price
                                @if(request('sort')=='price')
                                    {!! request('dir')=='asc' ? '▲' : '▼' !!}
                                @endif
                            </a>
                        </th>
                        <th style="padding:12px; border-bottom:2px solid #dee2e6; text-align:left;">Available</th>
                        <th style="padding:12px; border-bottom:2px solid #dee2e6; text-align:left;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr style="background:{{ $loop->even ? '#f6f6f6' : '#fff' }}; transition:background 0.2s;"
                            onmouseover="this.style.background='#e9f7ef'"
                            onmouseout="this.style.background='{{ $loop->even ? '#f6f6f6' : '#fff' }}'">
                            <td style="padding:12px; border-bottom:1px solid #eee;">{{ $product->name }}</td>
                            <td style="padding:12px; border-bottom:1px solid #eee;">${{ number_format($product->price, 2) }}</td>
                            <td style="padding:12px; border-bottom:1px solid #eee;">{{ $product->quantity_available }}</td>
                            <td style="padding:12px; border-bottom:1px solid #eee;">
                                <a href="{{ route('products.show', $product) }}"
                                   style="margin-right:10px; color:#17a2b8; text-decoration:none; font-weight:500; transition:color 0.2s;"
                                   onmouseover="this.style.color='#138496'" onmouseout="this.style.color='#17a2b8'">View/Purchase</a>

                                @auth
                                    @if(Auth::user()->role === 'Admin')
                                        <a href="{{ route('products.edit', $product) }}"
                                           style="margin-right:10px; color:#ffc107; text-decoration:none; font-weight:500; transition:color 0.2s;"
                                           onmouseover="this.style.color='#e0a800'" onmouseout="this.style.color='#ffc107'">Edit</a>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST"
                                              style="display:inline;"
                                              onsubmit="return confirm('Are you sure you want to delete this product?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    style="background:#dc3545; color:#fff; border:none; padding:6px 14px;
                                                           border-radius:4px; font-weight:500; cursor:pointer; transition:background 0.2s;"
                                                    onmouseover="this.style.background='#b21f2d'"
                                                    onmouseout="this.style.background='#dc3545'">Delete</button>
                                        </form>
                                    @endif
                                @endauth
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="text-align:center;">
            {{ $products->links() }}
        </div>
    </div>
</x-app-layout>
