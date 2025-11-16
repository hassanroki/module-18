@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <img src="{{ $product->image }}" class="img-fluid img-preview" alt="product image">
                </div>
                <div class="col-md-8">
                    <h4>{{ $product->name }}</h4>
                    <p><strong>Product ID:</strong> {{ $product->product_id }}</p>
                    <p><strong>Price:</strong> ৳ {{ number_format($product->price, 2) }}</p>
                    <p><strong>Stock:</strong> {{ $product->stock ?? 'N/A' }}</p>
                    <p><strong>Description:</strong><br> {!! nl2br(e($product->description)) !!}</p>

                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-secondary">Back</a>
                </div>
            </div>
        </div>
    </div>
@endsection
