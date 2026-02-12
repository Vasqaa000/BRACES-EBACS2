<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'BRACES - Barangay Records, Actions, &amp; Civil E-Services System' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(180deg, rgba(3,169,244,0.65), rgba(13,71,161,0.7)),
                        url('/uploads/images/barangay.png') no-repeat center center fixed;
            background-size: cover;
        }

        /* Sidebar layout - soft iOS-style column with floating nav pills */
        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            background-color: rgba(255, 255, 255, 0.96);
            padding-top: 18px;
            padding-bottom: 18px;
            border-right: 1px solid rgba(148, 163, 184, 0.35);
            overflow-y: auto;
        }

        /* Sidebar branding block: logo + titles */
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0 1rem 14px 1rem;
        }

        .sidebar .site-logo-sm {
            height: 52px;
            width: 52px;
            flex-shrink: 0;
            object-fit: contain;
        }

        .sidebar-brand-text {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .sidebar-brand-title {
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #0f172a;
            margin-bottom: 2px;
        }

        .sidebar-brand-subtitle {
            font-size: 0.78rem;
            line-height: 1.3;
            color: #4b5563;
        }

        /* Nav links as compact pill rows with icon then label */
        .sidebar .nav-link {
            color: #334155;
            padding: 0.55rem 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 530;
            font-size: 1.3rem;
            font-family: Tahoma, Geneva, Verdana, sans-serif;
            border-radius: 999px;
            margin: 2px 8px;
            border-left: 0;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .sidebar .nav-link i {
            font-size: 1.5rem;
            color: #000000ff;
            min-width: 22px;
            text-align: center;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(37, 99, 235, 0.08);
            color: #1d4ed8;
            text-decoration: none;
        }

        .sidebar .nav-link.active {
            background-color: #2563eb;
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.45);
        }

        .sidebar .nav-link.active i {
            color: inherit;
        }

        /* Apply consistent page padding (all pages) to match BRACES with UI */
        .main-content {
            padding: 32px 25px !important;
            padding-top: 32px !important;
        }

        /* Inner white/light-blue panel used by BRACES dashboard and other pages */
        .inner-white {
            margin-top: 24px !important;
            margin-bottom: 24px !important;
            padding: 24px 24px 32px !important;
            background: rgba(230,247,255,0.96);
            border-radius: 24px !important;
            box-shadow: 0 4px 10px rgba(0,0,0,0.06);
        }

        /* Small screens: allow content to grow naturally instead of forcing fixed height */
        @media (max-width: 768px) {
            .inner-white {
                margin-top: 16px !important;
                margin-bottom: 16px !important;
                padding: 16px 16px 24px !important;
                border-radius: 18px !important;
            }
        }

        .consent-notice {
            background-color: #fff3cd;
            border: 1px solid #ffecb5;
            padding: 1rem;
            border-radius: 0.25rem;
            margin-bottom: 1rem;
        }

        /* Toast Notification Styles (unchanged behaviour, refined visual) */
        .toast-container {
            position: fixed;
            bottom: 20px;
            left: 20px;
            z-index: 9999;
            max-width: 350px;
        }

        .toast {
            margin-bottom: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border-radius: 8px;
            overflow: hidden;
        }

        .toast-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            padding: 0.5rem 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .toast-body {
            padding: 1rem;
        }

        .toast.success .toast-header {
            background-color: #d1e7dd;
            color: #0f5132;
        }

        .toast.error .toast-header {
            background-color: #f8d7da;
            color: #842029;
        }

        /* Global dashboard-style date shown in header (used by BRACES UI) */
        .dashboard-date {
            text-align: right;
            color: #667;
            font-size: 20px;
            font-weight: 750;
            margin-bottom: 0 !important;
            margin-top: 0;
            margin-right: 35px !important;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-md-block sidebar">
                <div class="position-sticky pt-3">
                    <div class="sidebar-brand mb-2">
                        <img src="/uploads/images/braces.png" alt="BRACES logo" class="site-logo-sm">
                        <div class="sidebar-brand-text">
                            <div class="sidebar-brand-title">BRACES</div>
                            <div class="sidebar-brand-subtitle">Barangay Records, Actions, &amp; Civil E-Services System</div>
                        </div>
                    </div>
                    
                    <!-- User Info Card -->
                    <?php
                    $db = \App\Core\Database::getInstance();
                    $currentUser = $db->fetchOne("SELECT first_name, last_name, role FROM users WHERE id = ?", [$_SESSION['user_id']]);
                    ?>
                    <div class="px-3 mb-3">
                        <div class="card border-primary">
                            <div class="card-body p-2">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-person-circle text-primary me-2" style="font-size: 2rem;"></i>
                                    <div>
                                        <p class="mb-0 fw-bold small"><?= htmlspecialchars($currentUser['first_name'] . ' ' . $currentUser['last_name']) ?></p>
                                        <p class="mb-0 text-muted" style="font-size: 0.75rem;">
                                            <span class="badge bg-<?= $currentUser['role'] === 'admin' ? 'danger' : 'secondary' ?>"><?= ucfirst($currentUser['role']) ?></span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link <?= ($_SERVER['REQUEST_URI'] == '/' || strpos($_SERVER['REQUEST_URI'], '/dashboard') !== false) ? 'active' : '' ?>" href="/">
                                <i class="bi bi-house-door"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/persons') !== false ? 'active' : '' ?>" href="/persons">
                                <i class="bi bi-people"></i> Persons
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/documents') !== false ? 'active' : '' ?>" href="/documents">
                                <i class="bi bi-file-earmark-text"></i> Documents
                            </a>
                        </li>
                        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/templates') !== false ? 'active' : '' ?>" href="/templates">
                                <i class="bi bi-file-earmark-code"></i> Templates
                            </a>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/appointments') !== false ? 'active' : '' ?>" href="/appointments">
                                <i class="bi bi-calendar-event"></i> Appointments
                            </a>
                        </li>
                        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                        <li class="nav-item">
                            <?php
                            // Get pending applications count
                            $db = \App\Core\Database::getInstance();
                            $pendingCount = $db->fetchOne("SELECT COUNT(*) as count FROM users WHERE approval_status = 'pending'")['count'] ?? 0;
                            ?>
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/users') !== false ? 'active' : '' ?>" href="/users">
                                <i class="bi bi-people-fill"></i> Users
                                <?php if ($pendingCount > 0): ?>
                                    <span class="badge bg-warning text-dark"><?= $pendingCount ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/settings') !== false ? 'active' : '' ?>" href="/settings">
                                <i class="bi bi-gear"></i> Settings
                            </a>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/logout">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-10 ms-sm-auto main-content">
                <!-- Toast Container -->
                <div class="toast-container" id="toastContainer"></div>

