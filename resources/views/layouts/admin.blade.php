<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    {{-- styles --}}
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
    <!-- Scripts -->
    {{-- @vite(['resources/sass/app.scss', 'resources/js/app.js']) --}}
    <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
    {{-- summernote css link --}}
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">



</head>


<body>
    @include('layouts/inc/adminnavbar')

    <div id="layoutSidenav">
        @include('layouts/inc/adminsidebar')
        <div id="layoutSidenav_content">
            <main>
                @yield('content')
            </main>
            @include('layouts/inc/adminfooter')
        </div>
    </div>

    <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/scripts.js') }}"></script>
    {{-- summernote js link --}}

    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script>
        $(document).ready(function() {
            // Images added in the editor are uploaded to the server instead of
            // being stored inside the post as base64 text.
            $("#mySummernote").summernote({
                height: 250,
                callbacks: {
                    onImageUpload: function(files) {
                        const editor = $(this);
                        Array.from(files).forEach(function(file) {
                            const data = new FormData();
                            data.append('image', file);
                            fetch("{{ url('admin/upload_image') }}", {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                    'Accept': 'application/json'
                                },
                                body: data
                            })
                            .then(function(response) {
                                return response.json().then(function(json) {
                                    if (!response.ok) {
                                        throw new Error(json.message || 'Upload failed');
                                    }
                                    return json;
                                });
                            })
                            .then(function(json) {
                                editor.summernote('insertImage', json.url);
                            })
                            .catch(function(error) {
                                alert('Image upload failed: ' + error.message);
                            });
                        });
                    }
                }
            });

            $('.dropdown-toggle').dropdown();
        });
    </script>
</body>

</html>
