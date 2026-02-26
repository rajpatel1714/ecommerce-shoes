@extends('admin.layouts.admin')

<style>
    .users-table thead th:nth-child(1),
    .users-table thead th:nth-child(2),
    .users-table tbody td:nth-child(1),
    .users-table tbody td:nth-child(2) {
        text-align: center !important;
        vertical-align: middle;
    }

    .users-table thead th:nth-child(1),
    .users-table thead th:nth-child(2) {
        white-space: nowrap;
    }
</style>

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card bg-dark border-secondary">
            <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                <h4 class="card-title text-white">Users Management</h4>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Add User
                    </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0 users-table">
                        <thead>
                            <tr class="text-secondary">
                                <th class="text-center">#</th>
                                <th class="text-center">User_id</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            <tr>
                                <td class="text-center">{{ $loop->iteration + ($users->firstItem() - 1) }}</td>
                                <td class="text-center">{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->created_at->format('M d, Y') }}</td>
                                <td>
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"><i class="ti-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">No users found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $users->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
