<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('title', 'MyBlog')</title>
        <script>
            (() => {
                const stored = localStorage.getItem('theme');
                const theme = (stored === 'light' || stored === 'dark')
                    ? stored
                    : (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
                document.documentElement.setAttribute('data-bs-theme', theme);
            })();
        </script>
        @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    </head>
    <body>
    @include('common.blogheader')

    <div class="container my-3">
        @yield('blogcontent')
    </div>

    <x-toast-container />
    <x-delete-modal />
    </body>
</html>
