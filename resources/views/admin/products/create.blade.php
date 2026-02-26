@extends('admin.layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card bg-dark border-secondary">
            <div class="card-header border-secondary">
                <h4 class="card-title text-white">Add New Product</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-4">
                                <label class="text-secondary uppercase small font-weight-bold">Product Name</label>
                                <input type="text" name="name" class="form-control bg-transparent text-white border-secondary" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-4">
                                <label class="text-secondary uppercase small font-weight-bold">Base Price (₹)</label>
                                <input type="number" step="0.01" name="base_price" class="form-control bg-transparent text-white border-secondary" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-4">
                                <label class="text-secondary uppercase small font-weight-bold">Discount %</label>
                                <input type="number" step="0.01" name="discount_percent" class="form-control bg-transparent text-white border-secondary" value="10" min="0" max="90">
                                <small class="text-muted">Set 0 for no discount.</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-4">
                                <label class="text-secondary uppercase small font-weight-bold">Category</label>
                                <select name="category_id" class="form-control bg-dark text-white border-secondary" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-4">
                                <label class="text-secondary uppercase small font-weight-bold">Brand</label>
                                <select name="brand_id" class="form-control bg-dark text-white border-secondary" required>
                                    <option value="">Select Brand</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label class="text-secondary uppercase small font-weight-bold">Description</label>
                        <textarea name="description" rows="4" class="form-control bg-transparent text-white border-secondary"></textarea>
                    </div>

                    <div class="form-group mb-4">
                        <label class="text-secondary uppercase small font-weight-bold">Product Images (You can select multiple)</label>
                        <input type="file" name="images[]" class="form-control-file text-white" multiple required>
                        <small class="text-muted mt-2 d-block">The first image will be set as primary.</small>
                    </div>

                    <div class="form-group mb-4">
                        <label class="text-secondary uppercase small font-weight-bold">Variants (Size)</label>
                        <div class="table-responsive">
                            <table class="table table-dark table-bordered mb-2" id="variants-table">
                                <thead>
                                    <tr>
                                        <th>Size</th>
                                        <th>Stock Qty</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><input type="text" name="variant_size[]" class="form-control bg-dark text-white border-secondary" required></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-1 qty-wrap">
                                                <button type="button" class="btn btn-sm btn-secondary qty-minus">-</button>
                                                <input type="number" name="variant_stock_quantity[]" class="form-control bg-dark text-white border-secondary qty-input" value="0" min="0">
                                                <button type="button" class="btn btn-sm btn-secondary qty-plus">+</button>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-danger remove-variant" disabled>Remove</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-light" id="add-variant">Add Variant</button>
                        <small class="text-muted mt-2 d-block">Add at least one size variant.</small>
                    </div>

                    <div class="mt-5 border-top border-secondary pt-4">
                        <button type="submit" class="btn btn-carolina">Save Product</button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary ml-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const tableBody = document.querySelector('#variants-table tbody');
        const addBtn = document.getElementById('add-variant');
        if (!tableBody || !addBtn) {
            return;
        }

        function updateRemoveButtons() {
            const rows = tableBody.querySelectorAll('tr');
            rows.forEach((row, index) => {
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
                <td><input type="number" name="variant_stock_quantity[]" class="form-control bg-dark text-white border-secondary" value="0" min="0"></td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-danger remove-variant">Remove</button>
                </td>
            `;
            tableBody.appendChild(row);
            updateRemoveButtons();
        });

        tableBody.addEventListener('click', function (e) {
            if (e.target.classList.contains('qty-plus')) {
                const input = e.target.closest('.qty-wrap').querySelector('.qty-input');
                input.value = parseInt(input.value || 0, 10) + 1;
            }

            if (e.target.classList.contains('qty-minus')) {
                const input = e.target.closest('.qty-wrap').querySelector('.qty-input');
                const next = parseInt(input.value || 0, 10) - 1;
                input.value = next < 0 ? 0 : next;
            }
        });

        updateRemoveButtons();
    })();
</script>
@endpush
