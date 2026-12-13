@extends('layouts.admin')

@section('title', 'Users')

@section('content')
    <div class="container-fluid px-4 mt-3 mb-3">

        <div class="card">
            <div class="card-header">
                <h4>View Users
                    <a href="{{ url('/admin/add_users') }}" class="btn btn-success btn-sm float-end">
                        Add User
                    </a>
                </h4>

            </div>
            <div class="card-body">
                @if (session('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif

                <div>
                    <form method="GET" class="row g-2 mb-3">
                        <div class="col-md-4">
                            <input type="search" name="search" value="{{ request('search') }}" class="form-control"
                                placeholder="Search users by name or email">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">Search</button>
                        </div>
                    </form>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User Name</th>
                                <th>Email</th>
                                <th>Type</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $usersitem)
                                <tr>
                                    <td>{{ $usersitem->id }}</td>
                                    <td>{{ $usersitem->name }}</td>
                                    <td>{{ $usersitem->email }}</td>
                                    <td>{{ $usersitem->role_as == '1' ? 'Admin' : 'User' }}</td>
                                    <td>
                                        <a href="{{ url('admin/edit_users/' . $usersitem->id) }}"
                                            class="btn btn-success btn-sm">
                                            Edit
                                        </a>
                                    </td>
                                    <td>
                                        <form action="{{ url('admin/delete_users/' . $usersitem->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
