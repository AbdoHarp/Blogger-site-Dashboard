@extends('layouts.app')


@section('title', "$post->meta_title")
@section('meta_description', "$post->meta_description")
@section('meta_keyword', "$post->meta_keyword")

@section('content')
    <div class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="categor-heading">
                        <h4>{{ $post->name }}</h4>
                    </div>
                    <div class="mt-3">
                        <h6>{{ $post->category->name . ' /' . $post->name }}
                            <span class="ms-3">Posted By: {{ $post->user->name }}</span>
                        </h6>
                    </div>
                    <div class="card card-shadow mt-4">
                        <div class="card-body post_description">
                            {!! clean($post->description) !!}
                        </div>
                    </div>
                    @if ($post->youtube_embed_url)
                        <div class="ratio ratio-16x9 mt-4">
                            <iframe src="{{ $post->youtube_embed_url }}" title="{{ $post->name }}"
                                allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen loading="lazy"></iframe>
                        </div>
                    @endif
                </div>
                <div class="col-md-4">
                    <div class="border p-2">
                        <h4>Advertising Area</h4>
                    </div>
                    <div class="border p-2">
                        <h4>Advertising Area</h4>
                    </div>
                    <div class="border p-2">
                        <h4>Advertising Area</h4>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header">
                            <h4>Latest Posts</h4>
                        </div>
                        <div class="card-body">
                            @foreach ($latest_post as $latest_post_item)
                                <a href="{{ url('tutorial/' . $latest_post_item->category->slug . '/' . $latest_post_item->slug) }}"
                                    class="text-decoration-none text-dark">
                                    <h6> > {{ $latest_post_item->name }}</h6>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
