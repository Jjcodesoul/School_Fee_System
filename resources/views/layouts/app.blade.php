<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School ERP System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --sidebar-bg: #1e293b;
            --sidebar-hover: #334155;
            --body-bg: #f1f5f9;
            --card-bg: #ffffff;
            --primary-blue: #2563eb;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--body-bg);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            overflow-x: hidden;
        }

        /* Fixed Side-by-Side Flex Split Wrapper */
        .app-wrapper {
            display: flex;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
        }

        /* Sidebar Component Panel Layout Rules */
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            height: 100vh;
            z-index: 1000;
        }

        .sidebar .brand {
            padding: 24px;
            color: #ffffff;
            font-size: 24px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 12px;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 14px;
            color: #cbd5e1;
            text-decoration: none;
            padding: 14px 16px;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: var(--sidebar-hover);
            color: #ffffff;
        }

        /* Main Scrollable View Workspace Window Frame */
        .main-workspace {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow-y: auto;
            background-color: var(--body-bg);
        }

        /* Top Header Area Grid Rules */
        .top-navbar {
            background: #ffffff;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            flex-shrink: 0;
        }

        .top-navbar h4 {
            margin: 0;
            font-weight: 700;
            color: #0f172a;
        }

        .top-navbar .profile-badge {
            font-weight: 700;
            color: #0f172a;
        }

        /* Standardized Content Container Space Blocks */
        .content-container {
            padding: 30px;
            width: 100%;
        }

        .card-box {
            background: var(--card-bg);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.05);
            margin-bottom: 24px;
        }

        .stat-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.05);
            transition: 0.3s;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-4px);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            margin-bottom: 15px;
        }

        .bg-blue { background: var(--primary-blue); }
        .bg-green { background: #16a34a; }
        .bg-red { background: #dc2626; }
        .bg-yellow { background: #f59e0b; }

        .stat-title {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
        }

        /* Clean Light Table Custom Style Layout Settings */
        .custom-table-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0,0,0,0.05);
        }

        .table-custom {
            width: 100%;
            margin-bottom: 0;
            vertical-align: middle;
        }

        .table-custom thead {
            background: var(--primary-blue);
            color: white;
        }

        .table-custom th {
            padding: 16px;
            font-weight: 600;
            border-bottom: none;
        }

        .table-custom td {
            padding: 16px;
            border-bottom: 1px solid #f1f5f9;
            color: #0f172a;
        }
        
    .fa-fade {
        animation: fa-fade 1.5s infinite;
    }
    @keyframes fa-fade {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.3; }
    }
    .badge { font-size: 0.85rem; }

    </style>
</head>
<body>

<div class="app-wrapper">
    <aside class="sidebar">
        <div class="brand">
            🎓 School ERP
        </div>

        <ul class="sidebar-menu">
    <li><a href="{{ route('dashboard') }}"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>

    @if(auth()->check() && auth()->user()->role === 'admin')
        <li><a href="{{ route('students.index') }}"><i class="fa-solid fa-users"></i> Students</a></li>
        <li><a href="{{ route('fees.index') }}"><i class="fa-solid fa-file-invoice-dollar"></i> Fee Structures</a></li>
        <li><a href="{{ route('reports.index') }}"><i class="fa-solid fa-chart-pie"></i> Reports</a></li>
    @endif

    @if(auth()->check() && (auth()->user()->role === 'cashier' || auth()->user()->role === 'admin'))
        <li><a href="{{ route('payments.index') }}"><i class="fa-solid fa-money-bill-wave"></i> Payments</a></li>
        <li><a href="{{ route('balances.index') }}"><i class="fa-solid fa-wallet"></i> Balances</a></li>
        <li><a href="{{ route('balances.delinquent') }}"><i class="fa-solid fa-triangle-exclamation"></i> Delinquent</a></li>
    @endif
</ul>
</aside>

    <main class="main-workspace">
        <header class="top-navbar">
            <h4>School Fee Collection Management System</h4>
            <div class="profile-badge">
                <strong>{{ auth()->user()->name ?? 'Operator' }}</strong>
                <span class="badge bg-secondary ms-1 text-capitalize">{{ auth()->user()->role ?? 'Guest' }}</span>
            </div>
        </header>

        <div class="content-container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>