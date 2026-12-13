@extends('layouts.admin')

@section('title', 'Add Category')

@section('content')
    <div class="container-fluid px-4 mt-3 mb-3">
        <div class="card">
            <div class="card-header">
                <h4>Add Category
                    <a href="{{ url('/admin/category') }}" class="btn btn-danger float-end">
                        Back
                    </a>
                </h4>
            </div>
            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif


                <form action="{{ url('admin/add_category') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label>Category Name</label>
                        <input type="text" class="form-control" name="name" value="{{ old('name') }}">
                    </div>
                    <div class="mb-3">
                        <label>Slug</label>
                        <input type="text" class="form-control" name="slug" value="{{ old('slug') }}">
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea type="text" id="mySummernote" class="form-control" rows="3" name="description">{{ old('description') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label>Image</label>
                        <input type="file" class="form-control" name="image" accept="image/png,image/jpeg">
                    </div>

                    <h6>SED Tags :</h6>
                    <div class="mb-3">
                        <label>Meta Title</label>
                        <input type="text" class="form-control" name="meta_title" value="{{ old('meta_title') }}">
                    </div>
                    <div class="mb-3">
                        <label>Meta Description</label>
                        <textarea type="text" class="form-control" rows="3" name="meta_description">{{ old('meta_description') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label>Meta Keyword</label>
                        <textarea type="text" class="form-control" rows="3" name="meta_keyword">{{ old('meta_keyword') }}</textarea>
                    </div>
                    <h6>Status Mode :</h6>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <input type="checkbox" name="navbar_status" id="navbar_status" @checked(old('navbar_status'))>
                            <label for="navbar_status">Show in navbar</label>
                        </div>
                        <div class="col-md-3 mb-3">
                            <input type="checkbox" name="status" id="status" @checked(old('status', !$errors->any()))>
                            <label for="status">Published (visible on the site)</label>
                        </div>
                        <div class="col-md-3 mb-3">
                            <button type="submit" class="btn btn-success">Save Category</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
