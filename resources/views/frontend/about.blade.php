@extends('layouts.app')

@section('title', 'About - ' . config('app.name'))
@section('meta_description', config('app.description'))

@section('content')
    <div class="container my-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1>About {{ config('app.name') }}</h1>
                <div class="underline"></div>
                <p class="mt-3">{{ config('app.description') }}</p>
                <p>
                    Browse the categories on the home page to find tutorials on the topics you are interested in.
                    New posts are added regularly, and the latest ones are always listed on the home page.
                </p>
                <p>
                    Have a question or a suggestion? Use the contact links at the bottom of the page.
                </p>
            </div>
            <div class="col-md-6">
                <img src="{{ asset('assets/image/annie-spratt-QckxruozjRg-unsplash.jpg') }}" alt="About us"
                    class="img-fluid rounded">
            </div>
        </div>
    </div>
@endsection
