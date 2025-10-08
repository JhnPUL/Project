<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'CyberLand')</title>

    <!-- Font Awesome & Your CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('stylesheet/style.css') }}">
    @stack('styles')
</head>
<body>

    <video class="video-background" autoplay loop muted playsinline>
        <source src="{{ asset('pictures/backgroundmp4.mp4') }}" type="video/mp4">
        Your browser does not support the video tag.
    </video>

    <div class="content">
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>
