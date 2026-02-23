@extends('admin.layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card bg-dark border-secondary">
            <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                <h4 class="card-title text-white">Categories Management</h4>
                <div class="d-flex align-items-center">
                    <form action="{{ route('admin.categories.index') }}" method="GET" class="mr-3 d-flex align-items-center">
                        <div class="form-check text-white mr-3">
                            <input class="form-check-input" type="checkbox" name="main_only" value="1" id="main_only" {{ request('main_only') == '1' ? 'checked' : '' }} onchange="this.form.submit()">
                            <label class="form-check-label" for="main_only">
                                Main Categories Only
                            </label>
                        </div>
                    </form>
                    <a href="{{ route('admin.categories.create') }}" class="btn btn-carolina btn-sm"><i class="ti-plus"></i> Add New Category</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0">
                        <thead>
                            <tr class="text-secondary">
                                <th>#</th>
                                <th>Name</th>
                                <th>Parent</th>
                                <th>Slug</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration + ($categories->firstItem() - 1) }}</td>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->parent ? $category->parent->name : '-' }}</td>
                                <td>{{ $category->slug }}</td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-info mr-2"><i class="ti-pencil"></i></a>
                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"><i class="ti-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">No categories found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $categories->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
