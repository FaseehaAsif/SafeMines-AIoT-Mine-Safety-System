<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mining Safety Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome (Icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            overflow-x: hidden;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
        }

        .content {
            margin-left: 250px;
        }

        .nav-link:hover {
            background-color: #495057;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">
        <i class="fas fa-industry me-2"></i> Mining Safety Dashboard
    </span>
</nav>

<!-- Sidebar -->
<div class="bg-dark text-white p-3 sidebar">
    <h4 class="text-center mb-4">Control Panel</h4>

    <ul class="nav flex-column">

        <li class="nav-item mb-2">
            <a href="/" class="nav-link text-white">
                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="#" class="nav-link text-white">
                <i class="fas fa-chart-line me-2"></i> Analytics
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="#" class="nav-link text-white">
                <i class="fas fa-exclamation-triangle me-2"></i> Alerts
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="#" class="nav-link text-white">
                <i class="fas fa-microchip me-2"></i> Sensors
            </a>
        </li>

    </ul>
</div>

<!-- Main Content -->
<div class="content p-4">
    @yield('content')
</div>

</body>
</html>