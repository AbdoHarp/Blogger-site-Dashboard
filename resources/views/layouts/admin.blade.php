<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title')</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    {{-- styles --}}
    <link rel="stylesheet" href="{{ asset('asstes/css/styles.css') }}">
    <!-- Scripts -->
    {{-- @vite(['resources/sass/app.scss', 'resources/js/app.js']) --}}
    <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
    {{-- summernote css link --}}
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">



    <style>
        .post-code-bg {
            width: fit-content;
            min-width: 10%;
            background-color: #212121 !important;
            width: 10% !important;
            overflow-x: scroll !important;
            position: relative;
            padding: 1rem 1rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
            border-radius: 0.25rem;
        }
    </style>
</head>




<body>
    @include('layouts/inc/adminnavbar')

    <div id="layoutSidenav">
        @include('layouts/inc/adminsidbar')
        <div id="layoutSidenav_content">
            <main>
                @yield('content')
            </main>
            @include('layouts/inc/adminfooter')
        </div>
    </div>


    <script src="{{ asset('asstes/js/jquery-3.6.0.min.js') }}"></script>

    <script src="{{ asset('asstes/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('asstes/js/scripts.js') }}"></script>
    {{-- summernote js link --}}

    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#mySummernote").summernote({
                height: 250
            });

            $('.dropdown-toggle').dropdown();
        });
    </script>
</body>

</html>
