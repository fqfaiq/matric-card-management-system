<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'UIS Matric Card Management System')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        .topbar {
            width: 100%;
            height: 70px;
            background: #018125fb;
            border-bottom: 2px solid #ccc;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
        }
        .navbar__menu {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
            gap: 20px;
            flex-wrap: wrap;
        }
        .navbar__item { display: flex; align-items: center; }
        .navbar__link {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #ffffff;
            font-weight: 500;
            font-size: 14px;
        }
        .navbar__link:hover { color: #cce8ff; text-decoration: none; }
        .nav-icon {
            width: 24px;
            height: 24px;
            margin-right: 6px;
            object-fit: contain;
        }
        .homepage-banner {
            width: 100%;
            text-align: center;
            margin-top: 20px;
            padding: 0 20px 40px;
        }
        .homepage-banner img {
            max-width: 60%;
            height: auto;
            border-radius: 8px;
        }
        .banner-title {
            color: #02912a;
            font-weight: bold;
            margin-bottom: 20px;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="topbar">
        <nav class="navbar p-0">
            <ul class="navbar__menu">
                <li class="navbar__item">
                    <a href="{{ route('profile') }}" class="navbar__link">
                        <img src="{{ asset('images/icons/user.png') }}" alt="" class="nav-icon">
                        <span>Profile</span>
                    </a>
                </li>
                <li class="navbar__item">
                    <a href="{{ route('application.create') }}" class="navbar__link">
                        <img src="{{ asset('images/icons/id-card.png') }}" alt="" class="nav-icon">
                        <span>Application Form</span>
                    </a>
                </li>
                <li class="navbar__item">
                    <a href="{{ route('matric-card.show') }}" class="navbar__link">
                        <img src="{{ asset('images/icons/id-card.png') }}" alt="" class="nav-icon">
                        <span>My Matric Card</span>
                    </a>
                </li>
                <li class="navbar__item">
                    <a href="{{ route('photo.edit') }}" class="navbar__link">
                        <img src="{{ asset('images/icons/gallery.png') }}" alt="" class="nav-icon">
                        <span>Upload New Photo</span>
                    </a>
                </li>
                <li class="navbar__item">
                    <a href="{{ route('replacement.create') }}" class="navbar__link">
                        <img src="{{ asset('images/icons/47883.png') }}" alt="" class="nav-icon">
                        <span>Physical Matric Card Replacement</span>
                    </a>
                </li>
                <li class="navbar__item">
                    <a href="{{ route('edit-request.create') }}" class="navbar__link">
                        <img src="{{ asset('images/icons/edit.png') }}" alt="" class="nav-icon">
                        <span>Request Edit Information</span>
                    </a>
                </li>
            </ul>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="mb-0"
              onsubmit="return confirm('Are you sure you want to log out?');">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">Log Out</button>
        </form>
    </div>

    <main>
        @if (session('status'))
            <div class="alert alert-info text-center mb-0 rounded-0">{{ session('status') }}</div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
