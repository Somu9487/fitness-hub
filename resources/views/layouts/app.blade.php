<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GymPro</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #111827;
            color: white;
            position: fixed;
            padding-top: 10px;
        }

        .sidebar h4 {
            padding: 15px;
            font-weight: bold;
        }

        .sidebar .nav-section {
            font-size: 11px;
            color: #6b7280;
            padding: 10px 16px;
            text-transform: uppercase;
        }

        .sidebar a {
            color: #9ca3af;
            display: block;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 8px;
            margin: 4px 10px;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #1f2937;
            color: #fff;
            transform: translateX(3px);
        }

        .sidebar a.active {
            background: linear-gradient(135deg,#667eea,#764ba2);
            color: #fff;
        }

        /* Content */
        .content {
            margin-left: 250px;
            padding: 25px;
        }

        /* Cards */
        .stat-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        /* Buttons */
        .btn-gym {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            color: white;
        }

        .btn-gym:hover {
            opacity: 0.9;
        }

        /* Tables */
        .table thead {
            background: #f8fafc;
        }

        .table-hover tbody tr:hover {
            background: #f1f5f9;
        }

        /* Badge */
        .badge {
            border-radius: 50px;
            padding: 6px 12px;
        }
        .form-control:focus {
            border-color: #764ba2;
            box-shadow: 0 0 0 0.15rem rgba(118,75,162,.25);
        }
    </style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4>🏋️ Fitness_hub </h4>

    <!-- MAIN -->
    <div class="nav-section">Main</div>

    <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2 me-2"></i> Dashboard
    </a>

    <a href="/members" class="{{ request()->is('members*') ? 'active' : '' }}">
        <i class="bi bi-people me-2"></i> Members
    </a>

    <a href="/plans" class="{{ request()->is('plans*') ? 'active' : '' }}">
        <i class="bi bi-card-list me-2"></i> Plans
    </a>

    <a href="/payments" class="{{ request()->is('payments*') ? 'active' : '' }}">
        <i class="bi bi-cash me-2"></i> Payments
    </a>

    <a href="/attendance" class="{{ request()->is('attendance*') ? 'active' : '' }}">
        <i class="bi bi-calendar-check me-2"></i> Attendance
    </a>

    <!-- TRAINING SECTION -->
    <div class="nav-section mt-3">Training</div>

    <a href="{{ route('trainers.index') }}"
       class="{{ request()->is('trainers*') ? 'active' : '' }}">
        <i class="bi bi-person-badge-fill me-2"></i> Personal Trainers
    </a>

    <a href="{{ route('trainers.browse') }}"
       class="{{ request()->is('trainers-browse') ? 'active' : '' }}">
        <i class="bi bi-search-heart me-2"></i> Book Trainer
    </a>

    <a href="{{ route('trainers.bookings') }}"
       class="{{ request()->is('trainer-bookings*') ? 'active' : '' }}">
        <i class="bi bi-calendar2-check-fill me-2"></i> PT Bookings
    </a>

</div>

<!-- Content -->
<div class="content">
    @yield('content')
</div>

</body>
@stack('scripts')
</html>