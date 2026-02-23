@extends('admin.layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card bg-dark border-secondary">
            <div class="card-header border-secondary">
                <h4 class="card-title text-white">Add New Category</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label class="text-secondary">Category Name</label>
                        <input type="text" name="name" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="form-group">
                        <label class="text-secondary">Parent Category (Optional)</label>
                        <select name="parent_id" class="form-control bg-dark text-white border-secondary">
                            <option value="">None</option>
                            @foreach($parentCategories as $parent)
                                <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="text-secondary">Category Images (Men/Women/Kids)</label>
                        <input type="file" name="images[]" class="form-control bg-dark text-white border-secondary" multiple accept="image/*">
                        <small class="text-muted">Upload multiple images. First image becomes primary.</small>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-carolina">Create Category</button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
