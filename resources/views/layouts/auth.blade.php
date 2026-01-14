<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CMU ARLO | @yield('title')</title>

    <!-- Global CSS -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Page-specific CSS -->
    @yield('styles')
</head>
<body>

<div class="auth-wrapper">
    @yield('content')
</div>

<!-- Page-specific JS -->
@yield('scripts')

</body>
</html>
