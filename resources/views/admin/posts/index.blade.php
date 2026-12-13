@extends('layouts.admin')

@section('title', 'Posts')

@section('content')
    <div class="container-fluid px-4 mt-3 mb-3">

        <div class="card">
            <div class="card-header">
                <h4>View Posts
                    <a href="{{ url('/admin/add_post') }}" class="btn btn-success btn-sm float-end">
                        Add Post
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
                                placeholder="Search posts by name">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">Search</button>
                        </div>
                    </form>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Category</th>
                                <th>Post Name</th>
                                <th>Status</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($posts as $postitem)
                                <tr>
                                    <td>{{ $postitem->id }}</td>
                                    <td>{{ $postitem->category->name ?? '-' }}</td>
                                    <td>{{ $postitem->name }}</td>
                                    <td>@if ($postitem->status == 1)
                                            <span class="badge bg-success">Published</span>
                                        @else
                                            <span class="badge bg-secondary">Hidden</span>
                                        @endif</td>
                                    <td>
                                        <a href="{{ url('admin/edit_post/' . $postitem->id) }}"
                                            class="btn btn-success btn-sm">
                                            Edit
                                        </a>
                                    </td>
                                    <td>
                                        <form action="{{ url('admin/delete_post/' . $postitem->id) }}" method="POST"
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
                    {{ $posts->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
