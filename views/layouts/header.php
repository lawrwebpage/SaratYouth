<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'SABAY Organization'; ?></title>
    
    <!-- Bootstrap + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    
    <!-- Alertify -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/default.min.css"/>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Pass BASE_URL to JavaScript -->
    <script>
        var BASE_URL = '<?php echo BASE_URL; ?>';
    </script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            overflow: hidden; /* prevent page scroll – only content area scrolls */
        }

        body {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('<?php echo BASE_URL; ?>assets/images/sarat.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-color);
            position: relative;
        }

        /* Theme variables (same as before) */
        :root {
            --primary-color: #cc0000;
            --primary-gradient: linear-gradient(135deg, #cc0000, #ff4444);
            --secondary-color: #ffc107;
            --bg-color: rgba(7, 7, 7, 0.9);
            --text-color: #fff;
            --card-bg: rgba(255, 255, 255, 0.12);
            --border-color: #cc0000;
        }

        .light-mode {
            --primary-color: #dc3545;
            --primary-gradient: linear-gradient(135deg, #dc3545, #e74c3c);
            --secondary-color: #fd7e14;
            --bg-color: rgba(248, 249, 250, 0.95);
            --text-color: #212529;
            --card-bg: rgba(0, 0, 0, 0.05);
            --border-color: #dc3545;
        }

        /* Fixed Header */
        .app-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 70px;
            background: var(--bg-color);
            backdrop-filter: blur(10px);
            border-bottom: 3px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 1030;
            color: var(--text-color);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            transition: all 0.5s ease;
        }

        /* Left side of header: logo + Facebook link */
        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .fb-link {
            display: flex;
            align-items: center;
            gap: 5px;
            color: var(--text-color);
            text-decoration: none;
            font-size: 0.95rem;
            transition: color 0.3s;
        }
        .fb-link:hover {
            color: var(--secondary-color);
        }
        .fb-link i {
            font-size: 1.3rem;
        }

        /* Hamburger button (hidden on desktop) */
        .hamburger {
            display: none;
            background: none;
            border: none;
            color: var(--text-color);
            font-size: 1.8rem;
            cursor: pointer;
            margin-right: 10px;
        }

        /* Fixed Sidebar */
        .app-sidebar {
            position: fixed;
            top: 70px; /* below header */
            left: 0;
            width: 280px;
            bottom: 0;
            background: var(--bg-color);
            backdrop-filter: blur(10px);
            border-right: 3px solid var(--border-color);
            padding: 20px;
            overflow-y: auto; /* sidebar scrolls if content overflows */
            z-index: 1020;
            color: var(--text-color);
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
        }

        /* Main Content Area – scrollable */
        .app-main {
            position: fixed;
            top: 70px;
            left: 280px;
            right: 0;
            bottom: 0;
            overflow-y: auto;
            padding: 20px;
            background: var(--bg-color);
            backdrop-filter: blur(10px);
            color: var(--text-color);
            transition: all 0.5s ease;
        }

        /* Sidebar navigation */
        .nav-link {
            color: var(--text-color);
            padding: 12px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
            margin-bottom: 5px;
            display: block;
            text-decoration: none;
        }

        .nav-link:hover {
            color: var(--secondary-color);
            background: rgba(204, 0, 0, 0.2);
            transform: translateX(5px);
        }

        .nav-link.active {
            background: var(--primary-gradient);
            color: #fff;
        }

        .sidebar h5 {
            color: var(--secondary-color);
            font-weight: 700;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .btn-danger {
            background: var(--primary-gradient);
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(204, 0, 0, 0.4);
        }

        .modal, .modal * {
            pointer-events: auto !important;
        }
        .modal-backdrop {
            pointer-events: none !important;
        }
        /* Give modal a high z-index */
        .modal {
            z-index: 1060 !important;
        }
        .modal-backdrop {
            z-index: 1050 !important;
        }

        /* Mobile styles */
        @media (max-width: 768px) {
            .hamburger {
                display: block;  /* show hamburger on mobile */
            }
            .app-sidebar {
                transform: translateX(-100%); /* hidden by default */
                box-shadow: none;
            }
            .app-sidebar.show {
                transform: translateX(0); /* shown when toggled */
                box-shadow: 4px 0 15px rgba(0, 0, 0, 0.3);
            }
            .app-main {
                left: 0; /* main content takes full width */
            }
            .fb-link span {
                display: none; /* hide text on mobile, keep icon */
            }
            .fb-link i {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Fixed Header -->
    <div class="app-header">
        <!-- Left side: hamburger + logo + Facebook link -->
        <div class="header-left">
            <button class="hamburger" id="hamburgerBtn">
                <i class="bi bi-list"></i>
            </button>
            <img src="<?php echo BASE_URL; ?>assets/images/syo.png" alt="Logo" height="45">
            <a href="https://www.facebook.com/profile.php?id=100083243295333" target="_blank" class="fb-link">
                <i class="bi bi-facebook"></i>
                <span>Visit us on Facebook</span>
            </a>
        </div>

        <!-- Right side: welcome message and logout -->
        <div class="d-flex align-items-center gap-3">
            <div>
                <i class="bi bi-person-circle me-2"></i>
                Welcome, <span class="text-warning"><?php echo $_SESSION['full_name'] ?? 'Guest'; ?></span>
            </div>
            <?php if (isset($_SESSION['user_id'])): ?>
                <button id="logoutBtn" class="btn btn-sm btn-danger">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Fixed Sidebar -->
    <div class="app-sidebar" id="sidebar">
        <h5 class="mb-3"><i class="bi bi-compass me-2"></i>Navigation</h5>
        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a class="nav-link" href="<?php echo BASE_URL; ?>index.php?controller=post&action=index">
                    <i class="bi bi-house me-2"></i> Home
                </a>
            </li>
            <hr>
            <li class="nav-item mb-2">
                <a class="nav-link" href="<?php echo BASE_URL; ?>index.php?controller=user&action=profile">
                    <i class="bi bi-person-circle me-2"></i> Profile
                </a>
            </li>
            <hr>
            <li class="nav-item mb-2">
                <a class="nav-link" href="<?php echo BASE_URL; ?>index.php?controller=user&action=officials">
                    <i class="bi bi-people-fill me-2"></i> Officials
                </a>
            </li>
            <hr>
            <li class="nav-item mb-2">
                <a class="nav-link" href="<?php echo BASE_URL; ?>index.php?controller=user&action=events">
                    <i class="bi bi-calendar-event me-2"></i> Events
                </a>
            </li>
            <hr>
            <li class="nav-item mb-2">
                <a class="nav-link" href="<?php echo BASE_URL; ?>index.php?controller=chart&action=index">
                    <i class="bi bi-bar-chart-line me-2"></i> Statistics
                </a>
            </li>
            <hr>
            
            <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'officer'])): ?>
            <li class="nav-item mb-2">
                <a class="nav-link text-warning fw-bold" href="<?php echo BASE_URL; ?>index.php?controller=issue&action=analytics">
                    <i class="bi bi-graph-up me-2"></i> Issue Analytics
                </a>
            </li>
            <hr>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <li class="nav-item mb-2">
                <a class="nav-link text-warning fw-bold" href="<?php echo BASE_URL; ?>index.php?controller=admin&action=dashboard">
                    <i class="bi bi-shield-lock-fill me-2"></i> Admin Dashboard
                </a>
            </li>
            <?php endif; ?>
            
            <!-- Theme Toggle -->
            <li class="nav-item mb-2">
                <button id="themeToggle" class="nav-link" style="background: none; border: none; width: 100%; text-align: left;">
                    <i class="bi bi-moon-fill"></i>
                    <span class="theme-text">Dark Mode</span>
                </button>
            </li>
        </ul>
    </div>

    <!-- Scrollable Main Content -->
    <div class="app-main">