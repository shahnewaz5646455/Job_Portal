<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            background: #f4f6f9;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: linear-gradient(180deg, #1e3c72, #2a5298);
            color: white;
            padding-top: 30px;
            position: fixed;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 40px;
        }

        .sidebar a {
            display: block;
            padding: 15px 25px;
            text-decoration: none;
            color: white;
            transition: 0.3s;
            font-size: 16px;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.2);
            padding-left: 35px;
        }

        .active {
            background: rgba(0, 0, 0, 0.3);
            border-left: 4px solid #fff;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 40px;
            width: 100%;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        @media(max-width:768px){
            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
            }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Admin Panel</h2>

        <a href="{{ route('admin.home') }}">
            Dashboard
        </a>

        <a href="{{ route('jobs.all') }}" class="{{ request()->routeIs('all-jobs') ? 'active' : '' }}">
            All Jobs
        </a>

        <a href="{{ route('admin.addJob') }}" class="{{ request()->routeIs('admin.addJob') ? 'active' : '' }}">
            Add Jobs
        </a>

        
    </div>

    <div class="main-content">
        @yield('content')
    </div>

    {{-- page-specific scripts --}}
    @stack('scripts')
</body>
</html>