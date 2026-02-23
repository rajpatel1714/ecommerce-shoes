@extends('admin.layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card bg-dark border-secondary">
            <div class="card-header border-secondary">
                <h4 class="card-title text-white">Edit Brand: {{ $brand->name }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.brands.update', $brand->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label class="text-secondary">Brand Name</label>
                        <input type="text" name="name" value="{{ $brand->name }}" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-carolina">Update Brand</button>
                        <a href="{{ route('admin.brands.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
