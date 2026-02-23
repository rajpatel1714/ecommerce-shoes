<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-dark px-3">
        <a class="navbar-brand text-white" href="/admin/dashboard">
            Admin Panel
        </a>

        <div class="text-white">
            {{ auth('admin')->user()?->name }}
        </div>
    </nav>

    <!-- Content Area -->
    <div class="container mt-4">
        @yield('content')
    </div>

</body>
</html>
