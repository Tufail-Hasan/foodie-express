<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Foodie Express - Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #343a40;
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
        }

        .sidebar a {
            color: #fff;
            display: block;
            padding: 12px 20px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #495057;
        }

        .main-wrapper {
            margin-left: 250px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .navbar-custom {
            background: #ffffff;
            padding: 10px 20px;
            border-bottom: 1px solid #ddd;
        }

        .content {
            flex: 1;
            padding: 20px;
        }

        .footer {
            background: #3471ae;
            color: #fff;
            text-align: center;
            padding: 15px;
        }
    </style>
</head>
<body>

    {{-- Sidebar --}}
    @include('layouts.sidebar')

    {{-- Right Side (Navbar + Content + Footer) --}}
    <div class="main-wrapper">

        {{-- Navbar --}}
        @include('layouts.navbar')

        {{-- Content --}}
        <div class="content">
            @yield('content')
        </div>

        {{-- Footer --}}
        @include('layouts.footer')

    </div>

</body>
</html>
