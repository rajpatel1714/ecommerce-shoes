@extends('admin.layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card bg-dark border-secondary">
            <div class="card-header border-secondary">
                <h4 class="card-title text-white">Edit Category: {{ $category->name }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label class="text-secondary">Category Name</label>
                        <input type="text" name="name" value="{{ $category->name }}" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="form-group">
                        <label class="text-secondary">Parent Category (Optional)</label>
                        <select name="parent_id" class="form-control bg-dark text-white border-secondary">
                            <option value="">None</option>
                            @foreach($parentCategories as $parent)
                                <option value="{{ $parent->id }}" {{ $category->parent_id == $parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="text-secondary">Add More Images</label>
                        <input type="file" name="images[]" class="form-control bg-dark text-white border-secondary" multiple accept="image/*">
                    </div>
                    @if($category->images->count())
                        <div class="form-group">
                            <label class="text-secondary">Existing Images</label>
                            <div class="row">
                                @foreach($category->images as $img)
                                    <div class="col-md-4 mb-3">
                                        <div class="border border-secondary p-2 rounded">
                                            <img src="{{ asset($img->image_path) }}" alt="Category image" class="img-fluid mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="primary_image" value="{{ $img->id }}" {{ $img->is_primary ? 'checked' : '' }}>
                                                <label class="form-check-label text-secondary">Primary</label>
                                            </div>
                                            <div class="form-check mt-1">
                                                <input class="form-check-input" type="checkbox" name="remove_images[]" value="{{ $img->id }}">
                                                <label class="form-check-label text-secondary">Remove</label>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <small class="text-muted">Select primary image and/or mark images to remove.</small>
                        </div>
                    @endif
                    <div class="mt-4">
                        <button type="submit" class="btn btn-carolina">Update Category</button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
