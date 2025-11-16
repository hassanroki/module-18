@extends('layouts.app')

@section('content')
    <h3>Create Product</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('products.store') }}" id="productForm">
        @csrf

        <div class="mb-3">
            <label class="form-label">Product ID</label>
            <input type="text" name="product_id" class="form-control" value="{{ old('product_id') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" value="{{ old('stock') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Image (will be stored via localStorage)</label>
            <input type="file" accept="image/*" id="imageInput" class="form-control">
            <input type="hidden" name="image_base64" id="imageBase64">
            <div class="mt-2">
                <img id="preview" class="img-preview d-none" alt="preview">
            </div>
        </div>

        <button class="btn btn-success">Create</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Back</a>
    </form>
@endsection

@push('scripts')
    <script>
        (function() {
            const imageInput = document.getElementById('imageInput');
            const imageBase64 = document.getElementById('imageBase64');
            const preview = document.getElementById('preview');


            const saved = localStorage.getItem('product_image_base64_temp');
            if (saved) {
                imageBase64.value = saved;
                preview.src = saved;
                preview.classList.remove('d-none');
            }

            imageInput.addEventListener('change', function() {
                const file = this.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = function(e) {
                    const base64 = e.target.result;
                    imageBase64.value = base64;
                    localStorage.setItem('product_image_base64_temp', base64);
                    preview.src = base64;
                    preview.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            });

            document.getElementById('productForm').addEventListener('submit', function() {
                if (!imageBase64.value) {
                    alert('Please select an image.');
                    event.preventDefault();
                    return false;
                }
                localStorage.removeItem('product_image_base64_temp');
            });
        })();
    </script>
@endpush
