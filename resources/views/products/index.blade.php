@extends('template')
@section('title', 'Daftar Produk')

@section('content')
<div class="container mt-4">
    <h2>All Product</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

   
    <form method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Cari produk berdasarkan nama..." value="{{ request()->query('search') }}">
            <button class="btn btn-outline-secondary" type="submit">Cari</button>
            @if(request()->has('search'))
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    
    @if(request()->has('search') && $products->isEmpty())
        <div class="alert alert-warning">Tidak ada produk yang cocok dengan "{{ request()->query('search') }}".</div>
    @endif

    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Add Product</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Description</th>
                <th>Variant</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                <td>{{ $product->quantity }}</td>
                <td>{{ $product->description ?? '—' }}</td>
                <td>
                    <ul class="mb-0 ps-3">
                        @forelse($product->variants as $variant)
                            <li>{{ $variant->name }}</li>
                        @empty
                            <em>Belum ada varian</em>
                        @endforelse
                    </ul>
                </td>
                <td>
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection