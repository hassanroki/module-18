@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Products</h3>
    </div>

    <div class="row">
        @forelse($products as $product)
            <div class="col-md-6 col-lg-4 mb-3">
                <div class="card h-100" id="classTable">
                    <img src="{{ $product->image }}" class="card-img-top img-preview" alt="product image">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="mb-1"><strong>ID:</strong> {{ $product->product_id }}</p>
                        <p class="mb-1"><strong>Price:</strong> ৳ {{ number_format($product->price, 2) }}</p>
                        <p class="mb-2"><strong>Stock:</strong> {{ $product->stock ?? 'N/A' }}</p>
                        <div class="mt-auto d-flex gap-2">
                            <a href="{{ route('products.show', $product->id) }}"
                                class="btn btn-sm btn-outline-primary">View</a>
                            <a href="{{ route('products.edit', $product->id) }}"
                                class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                onsubmit="return confirm('Delete this product?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">No products found.</div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center">
        {{ $products->withQueryString()->links() }}
    </div>
@endsection

