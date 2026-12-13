@extends('layouts.admin')

@section('title', 'Add Post')

@section('content')
    <div class="container-fluid px-4">
        <div class="card mt-3">



            <div class="card-header">
                <h4>Add Post
                    <a href="{{ url('admin/post') }}" class="btn btn-danger float-end">Back</a>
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


                <form action="{{ url('admin/add_post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="">Category</label>
                        <select name="category_id" class="form-control">
                            <option value="">-- Select category --</option>
                            @foreach ($category as $cate_item)
                                <option value="{{ $cate_item->id }}" @selected(old('category_id') == $cate_item->id)>
                                    {{ $cate_item->name }}{{ $cate_item->status == 1 ? '' : ' (hidden)' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="">Post Name</label>
                        <input type="text" class="form-control" name="name" value="{{ old('name') }}">
                    </div>
                    <div class="mb-3">
                        <label for="">Slug</label>
                        <input type="text" class="form-control" name="slug" value="{{ old('slug') }}">
                    </div>
                    <div class="mb-3">
                        <label for="">Description</label>
                        <textarea rows="4" id="mySummernote" class="form-control" name="description">{{ old('description') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="">YouTube Video (link or embed code, optional)</label>
                        <input type="text" class="form-control" name="yt_iframe" value="{{ old('yt_iframe') }}"
                            placeholder="https://www.youtube.com/watch?v=...">
                    </div>
                    <h4>SEO Tags</h4>
                    <div class="mb-3">
                        <label for="">Meta Title</label>
                        <input type="text" class="form-control" name="meta_title" value="{{ old('meta_title') }}">
                    </div>
                    <div class="mb-3">
                        <label for="">Meta Description</label>
                        <textarea rows="3" class="form-control" name="meta_description">{{ old('meta_description') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="">Meta Keyword</label>
                        <textarea rows="3" class="form-control" name="meta_keyword">{{ old('meta_keyword') }}</textarea>
                    </div>
                    <h4>Status</h4>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <input type="checkbox" name="status" id="status" @checked(old('status', !$errors->any()))>
                                <label for="status">Published (visible on the site)</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <button type="submit" class="btn btn-success float-end ">Add Post</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>


    </div>
@endsection
