@extends('admin.layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card bg-dark border-secondary">
            <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                <h4 class="card-title text-white">Products Management</h4>
                <div class="d-flex align-items-center">
                    <form action="{{ route('admin.products.index') }}" method="GET" class="mr-3 d-flex align-items-center">
                        <!-- Main Category Filter -->
                        <select name="parent_id" class="form-control form-control-sm bg-dark text-white border-secondary mr-2" onchange="this.form.submit()">
                            <option value="">All Main Categories</option>
                            @foreach($mainCategories as $mCat)
                                <option value="{{ $mCat->id }}" {{ request('parent_id') == $mCat->id ? 'selected' : '' }}>
                                    {{ $mCat->name }}
                                </option>
                            @endforeach
                        </select>

                        <!-- Sub Category Filter -->
                        <select name="category_id" class="form-control form-control-sm bg-dark text-white border-secondary" onchange="this.form.submit()">
                            <option value="">All Sub Categories</option>
                            @foreach($subCategories as $sCat)
                                <option value="{{ $sCat->id }}" {{ request('category_id') == $sCat->id ? 'selected' : '' }}>
                                    {{ $sCat->name }} ({{ $sCat->parent->name ?? '' }})
                                </option>
                            @endforeach
                        </select>
                    </form>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-carolina btn-sm"><i class="ti-plus"></i> Add New Product</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive admin-table-wrap">
                    <table class="table table-dark table-hover mb-0">
                        <thead>
                            <tr class="text-secondary">
                                <th>#</th>
                                <th>Photo</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Brand</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                            <tr>
                                <td>{{ $loop->iteration + ($products->firstItem() - 1) }}</td>
                                <td>
                                    @php
                                        $primaryImage = $product->images->where('is_primary', true)->first()->image_path
                                            ?? $product->images->first()->image_path
                                            ?? $product->image;
                                    @endphp
                                    <img src="{{ $primaryImage ? asset($primaryImage) : 'https://via.placeholder.com/50' }}" 
                                         alt="{{ $product->name }}" 
                                         class="rounded" 
                                         style="width: 50px; height: 50px; object-fit: cover; border: 1px solid rgba(255,255,255,0.1);">
                                </td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category->name }}</td>
                                <td>{{ $product->brand->name }}</td>
                                <td>{{ (int) $product->variants->groupBy(fn ($variant) => trim((string) $variant->size))->sum(fn ($variantsBySize) => (int) $variantsBySize->min('stock_quantity')) }}</td>
                                <td>₹{{ number_format($product->base_price, 2) }}</td>
                                <td>
                                    <div class="admin-action-group">
                                        <a href="{{ route('admin.products.edit', array_merge(['product' => $product->id], request()->only('parent_id','category_id','page'))) }}" class="btn btn-info admin-action-btn"><i class="ti-pencil"></i></a>
                                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="parent_id" value="{{ request('parent_id') }}">
                                            <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                                            <input type="hidden" name="page" value="{{ request('page') }}">
                                            <button type="submit" class="btn btn-danger admin-action-btn"><i class="ti-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">No products found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $products->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
