<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMU ARLO | Alumni Login</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/css/login.css') }}">

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

<div class="login-page-wrapper">
    
    <!-- Login Form -->
    <form id="loginForm" class="login-box" method="POST" action="{{ route('login.submit') }}">
        @csrf <!-- Laravel CSRF protection -->

         {{-- Success message after registration --}}
        @if(session('success'))
            <div class="alert alert-success" style="color: green; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif
        
        <header class="login-header">Alumni Portal Login</header>

        <div class="input-group">
            <input type="email" name="email" class="input-field" placeholder="Username or Email" required>
        </div>

        <div class="input-group">
            <input type="password" name="password" class="input-field" placeholder="Password" required>
        </div>

        <div class="forgot-section">
            <div class="remember-me">
                <input type="checkbox" id="check" name="remember">
                <label for="check">Remember me</label>
            </div>
            <a href="#" class="forgot-link">Forgot Password?</a>
        </div>

        <div class="input-group">
            <button type="submit" class="submit-btn">Sign in</button>
        </div>
        
        <footer class="sign-up-link">
            <p>Don't have an account? <a href="{{ route('signup') }}">Sign up here</a></p>
        </footer>
    </form>

    <!-- Image Side -->
    <div class="image-side">
        <img src="{{ asset('frontend/images/login_img.png') }}" alt="Career progress tracking tools" class="cmu-logo-img">
    </div>

</div>

<!-- JavaScript -->
<script src="{{ asset('frontend/js/login.js') }}"></script>

</body>
</html>
