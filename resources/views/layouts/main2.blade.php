<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Main Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <!-- Google Fonts - Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- CDN Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-..." crossorigin="anonymous">
    <style>
       body {
            background-color: #ffffff;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }
        
        /* Main content area dengan margin untuk sidebar */
        .main-content {
            margin-left: 300px; /* Sesuai dengan width sidebar */
            min-height: 100vh;
            padding: 0;
        }
        
        /* Responsive untuk mobile */
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="navbar-container">
        @include('layouts.navbar2')
        @include('partials.notifications')
    </div>

    <div class="main-content">
        <main class="content" style="border: 0px solid #ccc; padding-top: 20px">
            @yield('content')
        </main>
    </div>
    </div>

    {{-- @include('layouts.footer') --}}

    <!-- CDN Bootstrap JS dengan Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-..." crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.min.js" integrity="sha384-..." crossorigin="anonymous"></script>
</body>
</html>
