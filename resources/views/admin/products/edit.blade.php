@extends('admin.layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-10 offset-md-1">
        <div class="card bg-dark border-secondary">
            <div class="card-header border-secondary">
                <h4 class="card-title text-white">Edit Product: {{ $product->name }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="parent_id" value="{{ request('parent_id') }}">
                    <input type="hidden" name="category_id_filter" value="{{ request('category_id') }}">
                    <input type="hidden" name="page" value="{{ request('page') }}">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-secondary">Product Name</label>
                                <input type="text" name="name" value="{{ $product->name }}" class="form-control bg-dark text-white border-secondary" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-secondary">Base Price (₹)</label>
                                <input type="number" step="0.01" name="base_price" value="{{ $product->base_price }}" class="form-control bg-dark text-white border-secondary" required>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-secondary">Discount %</label>
                                <input type="number" step="0.01" name="discount_percent" value="{{ $product->discount_percent ?? 10 }}" class="form-control bg-dark text-white border-secondary" min="0" max="90">
                                <small class="text-muted">Set 0 for no discount.</small>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-secondary">Category</label>
                                <select name="category_id" class="form-control bg-dark text-white border-secondary" required>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-secondary">Brand</label>
                                <select name="brand_id" class="form-control bg-dark text-white border-secondary" required>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-3">
                        <label class="text-secondary">Description</label>
                        <textarea name="description" class="form-control bg-dark text-white border-secondary" rows="5">{{ $product->description }}</textarea>
                    </div>

                    <div class="form-group mt-4">
                        <label class="text-secondary">Current Images</label>
                        <div class="row mb-3">
                            @forelse($product->images as $image)
                                <div class="col-md-2 col-sm-4 mb-3 position-relative">
                                    <div class="border border-secondary p-1 rounded bg-dark">
                                        <img src="{{ asset($image->image_path) }}" class="img-fluid rounded" style="height: 120px; width: 100%; object-fit: cover;">
                                        @if($image->is_primary)
                                            <span class="badge badge-carolina position-absolute" style="top: 5px; right: 20px;">Primary</span>
                                        @endif
                                        <div class="text-center mt-1">
                                            <div class="btn-group btn-group-xs">
                                                @if(!$image->is_primary)
                                                    <button type="button" class="btn btn-xs btn-carolina" onclick="setPrimary({{ $image->id }})" title="Set as Primary">
                                                        <i class="ti-star"></i>
                                                    </button>
                                                @endif
                                                <button type="button" class="btn btn-xs btn-danger" onclick="deleteImage({{ $image->id }})" title="Delete Image">
                                                    <i class="ti-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <p class="text-muted italic">No images uploaded for this product.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="form-group mt-3">
                        <label class="text-secondary">Add More Images</label>
                        <input type="file" name="images[]" id="image-input" class="form-control-file text-white" multiple onchange="previewImages()">
                        <small class="text-muted">Select one or more images to add to this product.</small>
                    </div>

                    <div id="new-images-preview" class="row mt-3"></div>

                    <div class="form-group mt-4">
                        <label class="text-secondary">Variants (Size/Color)</label>
                        <div class="table-responsive">
                            <table class="table table-dark table-bordered mb-2" id="variants-table">
                                <thead>
                                    <tr>
                                        <th>Size</th>
                                        <th>Color</th>
                                        <th>Stock Qty</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($product->variants as $variant)
                                        <tr>
                                            <td><input type="text" name="variant_size[]" class="form-control bg-dark text-white border-secondary" value="{{ $variant->size }}" required></td>
                                            <td><input type="text" name="variant_color[]" class="form-control bg-dark text-white border-secondary" value="{{ $variant->color }}" required></td>
                                            <td><input type="number" name="variant_stock_quantity[]" class="form-control bg-dark text-white border-secondary" value="{{ $variant->stock_quantity }}" min="0"></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-danger remove-variant">Remove</button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td><input type="text" name="variant_size[]" class="form-control bg-dark text-white border-secondary" required></td>
                                            <td><input type="text" name="variant_color[]" class="form-control bg-dark text-white border-secondary" required></td>
                                            <td><input type="number" name="variant_stock_quantity[]" class="form-control bg-dark text-white border-secondary" value="0" min="0"></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-danger remove-variant" disabled>Remove</button>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-light" id="add-variant">Add Variant</button>
                        <small class="text-muted mt-2 d-block">Add at least one size/color variant.</small>
                    </div>

                    <div class="mt-4 border-top border-secondary pt-4">
                        <button type="submit" class="btn btn-carolina">Update Product</button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>

                <form id="delete-image-form" action="" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>

                <form id="set-primary-form" action="" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function deleteImage(imageId) {
        if (confirm('Are you sure you want to delete this image?')) {
            const form = document.getElementById('delete-image-form');
            form.action = `/admin/product-images/${imageId}`;
            form.submit();
        }
    }

    function setPrimary(imageId) {
        const form = document.getElementById('set-primary-form');
        form.action = `/admin/product-images/${imageId}/set-primary`;
        form.submit();
    }

    const imageInput = document.getElementById('image-input');
    if (imageInput) {
        imageInput.addEventListener('click', function () {
            this.value = null;
        });
    }

    function previewImages() {
        const preview = document.getElementById('new-images-preview');
        const files = document.getElementById('image-input').files;
        preview.innerHTML = '';

        if (files) {
            [].forEach.call(files, readAndPreview);
        }

        function readAndPreview(file) {
            if (!/\.(jpe?g|png|gif|webp|avif|jfif|svg|bmp|tiff)$/i.test(file.name)) {
                return;
            }

            const reader = new FileReader();
            reader.addEventListener("load", function() {
                const col = document.createElement('div');
                col.className = 'col-md-2 col-sm-4 mb-3';
                col.innerHTML = `
                    <div class="border border-carolina p-1 rounded bg-dark">
                        <img src="${this.result}" class="img-fluid rounded" style="height: 120px; width: 100%; object-fit: cover;">
                        <div class="text-center mt-1">
                            <span class="badge badge-carolina">New</span>
                        </div>
                    </div>
                `;
                preview.appendChild(col);
            }, false);

            reader.readAsDataURL(file);
        }
    }

    (function () {
        const tableBody = document.querySelector('#variants-table tbody');
        const addBtn = document.getElementById('add-variant');
        if (!tableBody || !addBtn) {
            return;
        }

        function updateRemoveButtons() {
            const rows = tableBody.querySelectorAll('tr');
            rows.forEach((row) => {
                const btn = row.querySelector('.remove-variant');
                if (btn) {
                    btn.disabled = rows.length === 1;
                }
            });
        }

        addBtn.addEventListener('click', function () {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td><input type="text" name="variant_size[]" class="form-control bg-dark text-white border-secondary" required></td>
                <td><input type="text" name="variant_color[]" class="form-control bg-dark text-white border-secondary" required></td>
                <td><input type="number" name="variant_stock_quantity[]" class="form-control bg-dark text-white border-secondary" value="0" min="0"></td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-danger remove-variant">Remove</button>
                </td>
            `;
            tableBody.appendChild(row);
            updateRemoveButtons();
        });

        tableBody.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-variant')) {
                e.target.closest('tr').remove();
                updateRemoveButtons();
            }
        });

        updateRemoveButtons();
    })();
</script>
@endpush
@endsection
