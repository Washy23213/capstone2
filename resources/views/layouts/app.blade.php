<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CMU ARLO | @yield('title')</title>

    <!-- Global CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/surveydashboardcss.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/announcementdashboardcss.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/accountsettings_css.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/login.css') }}">

    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Page-specific CSS -->
    @yield('styles')
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-user-info">
            <img src="{{ asset('frontend/images/profile-placeholder.png') }}" alt="Profile" class="sidebar-profile-img">
            <div class="user-details">
                <p class="user-name">Washeley Tan</p>
                <p class="user-role">CMU Alumni</p>
            </div>
        </div>
    </div>

    <div class="sidebar-menu">
        <ul>
            <li>
                <a href="{{ url('/dashboard') }}" class="{{ Request::is('dashboard') ? 'active' : '' }}">
                    <i class='bx bxs-dashboard'></i> Home
                </a>
            </li>
            <li>
                <a href="{{ url('/surveys') }}" class="{{ Request::is('surveys') ? 'active' : '' }}">
                    <i class='bx bx-list-check'></i> Surveys
                </a>
            </li>
            <li>
                <a href="{{ route('announcements') }}" class="{{ request()->routeIs('announcements') ? 'active' : '' }}">
                    <i class='bx bxs-megaphone'></i> Announcements
                </a>
            </li>

            <li>
                <a href="{{ route('account-settings') }}" class="{{ request()->routeIs('account-settings') ? 'active' : '' }}">
                    <i class='bx bxs-cog'></i> Settings
                </a>
            </li>
        </ul> 
    </div>

    <a href="{{ url('/login') }}" class="logout-link">
        <i class='bx bx-log-out'></i> Logout
    </a>
</div>

<!-- MAIN CONTENT -->
<main class="main-content">
    @yield('content')
</main>

<!-- Chatbot Component -->
@include('components.chatbot')

<!-- Chatbot CSS -->
<link rel="stylesheet" href="{{ asset('frontend/css/chatbot.css') }}">

<!-- Chatbot JS -->
<script src="{{ asset('frontend/js/chatbot.js') }}"></script>

<!-- Global JS -->
<script src="{{ asset('frontend/js/dashboard.js') }}"></script>

<!-- Page-specific JS -->
@yield('scripts')

</body>
</html>
