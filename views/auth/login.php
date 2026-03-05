<?php
$page_title = 'Login - SABAY Organization';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Page Loader Styles - Following your exact structure */
        .page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.98);
            backdrop-filter: blur(10px);
            z-index: 9999;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            transition: opacity 0.6s ease, visibility 0.6s ease;
        }

        .page-loader.fade-out {
            opacity: 0;
            visibility: hidden;
        }

        .loader-logo {
            width: 120px;
            height: 120px;
            margin-bottom: 30px;
            animation: pulse 1.5s ease-in-out infinite;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            padding: 15px;
            border: 3px solid rgba(204, 0, 0, 0.3);
            box-shadow: 0 0 30px rgba(204, 0, 0, 0.2);
        }

        .loader-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }

        .loader-spinner {
            width: 60px;
            height: 60px;
            border: 5px solid rgba(204, 0, 0, 0.2);
            border-radius: 50%;
            border-top-color: #cc0000;
            border-right-color: #ff4444;
            border-bottom-color: #ff6b6b;
            animation: spin 1s cubic-bezier(0.68, -0.55, 0.265, 1.55) infinite;
            margin-bottom: 20px;
        }

        .loader-text {
            color: #fff;
            font-size: 24px;
            font-weight: 600;
            letter-spacing: 3px;
            margin-bottom: 10px;
            text-transform: uppercase;
            background: linear-gradient(45deg, #fff, #ffd700);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 20px rgba(204, 0, 0, 0.5);
        }

        .loader-subtext {
            color: #aaa;
            font-size: 14px;
            letter-spacing: 2px;
            margin-bottom: 30px;
            animation: fadeInOut 2s ease-in-out infinite;
        }

        .loader-progress {
            width: 300px;
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(204, 0, 0, 0.2);
        }

        .loader-progress-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #cc0000, #ff4444, #ff6b6b, #cc0000);
            background-size: 200% 100%;
            border-radius: 10px;
            animation: progress 2s ease-in-out forwards, shimmer 2s linear infinite;
        }

        body {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('<?php echo BASE_URL; ?>assets/images/sarat.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            animation: fadeInUp 0.8s ease-out;
        }

        .login-card {
            background: rgba(15, 15, 15, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ff6b6b, #cc0000, #ff6b6b);
            background-size: 200% 100%;
            animation: shimmer 3s infinite linear;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo-wrapper {
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            border: 2px solid rgba(255, 255, 255, 0.1);
            padding: 8px;
            transition: all 0.3s ease;
        }

        .logo-wrapper:hover {
            transform: scale(1.05);
            border-color: rgba(204, 0, 0, 0.5);
        }

        .logo-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }

        .login-card h3 {
            font-weight: 700;
            margin-bottom: 0.5rem;
            background: linear-gradient(45deg, #fff, #ffd700);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-align: center;
            font-size: 1.8rem;
        }

        .subtitle {
            color: #bbb;
            text-align: center;
            margin-bottom: 2rem;
            font-size: 0.9rem;
        }

        .form-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.08);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: white;
            padding: 12px 20px 12px 45px;
            font-size: 1rem;
            transition: all 0.3s ease;
            height: 50px;
            width: 100%;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: #cc0000;
            box-shadow: 0 0 0 3px rgba(204, 0, 0, 0.2);
            color: white;
            outline: none;
        }

        .form-control::placeholder {
            color: #888;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
            font-size: 1.2rem;
            transition: color 0.3s ease;
        }

        .form-control:focus + .input-icon {
            color: #cc0000;
        }

        .btn-login {
            background: linear-gradient(135deg, #cc0000, #ff4444);
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: 600;
            font-size: 1rem;
            padding: 12px;
            height: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(204, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
            width: 100%;
            cursor: pointer;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(204, 0, 0, 0.4);
            background: linear-gradient(135deg, #ff4444, #cc0000);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .alert {
            border-radius: 12px;
            border: none;
            padding: 12px 15px;
            margin-bottom: 1.5rem;
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.2);
            color: #ff6b6b;
            border-left: 4px solid #dc3545;
        }

        .text-danger {
            color: #ff6b6b !important;
            font-size: 0.85rem;
            margin-top: 5px;
            display: block;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes pulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.1); opacity: 0.8; }
            100% { transform: scale(1); opacity: 1; }
        }

        @keyframes fadeInOut {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }

        @keyframes progress {
            0% { width: 0%; }
            20% { width: 20%; }
            40% { width: 40%; }
            60% { width: 60%; }
            80% { width: 80%; }
            100% { width: 100%; }
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 2rem 1.5rem;
            }
            .logo-wrapper {
                width: 80px;
                height: 80px;
            }
            .login-card h3 {
                font-size: 1.6rem;
            }
            .loader-text {
                font-size: 20px;
            }
            .loader-subtext {
                font-size: 12px;
            }
            .loader-progress {
                width: 250px;
            }
        }

        .btn-loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .btn-loading::before {
            content: '';
            box-sizing: border-box;
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin-top: -10px;
            margin-left: -10px;
            border-radius: 50%;
            border: 2px solid transparent;
            border-top-color: white;
            animation: spin 1s linear infinite;
        }
    </style>
</head>
<body>
    <!-- Page Loader - Following your exact structure -->
    <div class="page-loader" id="pageLoader">
        <div class="loader-logo">
            <img src="<?php echo BASE_URL; ?>assets/images/syo.png" alt="Logo">
        </div>
        <div class="loader-spinner"></div>
        <div class="loader-text">Loading SABAY Organization</div>
        <div class="loader-subtext">Please wait...</div>
        <div class="loader-progress">
            <div class="loader-progress-bar" id="loaderProgress"></div>
        </div>
    </div>

    <div class="login-container">
        <div class="login-card">
            <div class="logo-container">
                <div class="logo-wrapper">
                    <img src="<?php echo BASE_URL; ?>assets/images/syo.png" alt="SABAY Organization Logo" class="logo-img">
                </div>
                <h3>Welcome Back</h3>
                <p class="subtitle">Sign in to your account</p>
            </div>

            <?php if (isset($_SESSION['message']) && $_SESSION['message_type'] === 'error'): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?php echo $_SESSION['message']; ?>
                </div>
                <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['message']) && $_SESSION['message_type'] === 'success'): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?php echo $_SESSION['message']; ?>
                </div>
                <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
            <?php endif; ?>

            <form method="POST" action="<?php echo BASE_URL; ?>index.php?controller=auth&action=login" id="loginForm">
                <div class="form-group">
                    <input type="text" class="form-control" placeholder="Enter your name" name="full_name" value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" required>
                    <i class="bi bi-person input-icon"></i>
                    <?php if (isset($_SESSION['errors']['name'])): ?>
                        <small class="text-danger"><i class="bi bi-x-circle-fill me-1"></i><?php echo $_SESSION['errors']['name']; ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <input type="password" class="form-control" placeholder="Enter your password" name="password" required>
                    <i class="bi bi-lock input-icon"></i>
                    <?php if (isset($_SESSION['errors']['password'])): ?>
                        <small class="text-danger"><i class="bi bi-x-circle-fill me-1"></i><?php echo $_SESSION['errors']['password']; ?></small>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn-login" id="loginBtn">
                    <span>Sign In</span>
                </button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Page Loader - Hide after page load with animation
            $(window).on('load', function() {
                setTimeout(function() {
                    $('#pageLoader').addClass('fade-out');
                    setTimeout(function() {
                        $('#pageLoader').remove();
                    }, 600);
                }, 2500); // 2.5 seconds delay to show the full animation
            });

            // Form submission loading state
            $('#loginForm').submit(function() {
                $('#loginBtn').addClass('btn-loading');
                $('#loginBtn span').text('Signing In...');
            });

            // Fallback in case window.load doesn't fire (cached pages)
            if (document.readyState === 'complete') {
                setTimeout(function() {
                    $('#pageLoader').addClass('fade-out');
                    setTimeout(function() {
                        $('#pageLoader').remove();
                    }, 600);
                }, 2500);
            }

            // Manual progress bar update (optional)
            var progress = 0;
            var interval = setInterval(function() {
                progress += 10;
                if (progress <= 100) {
                    $('#loaderProgress').css('width', progress + '%');
                } else {
                    clearInterval(interval);
                }
            }, 200);
        });
    </script>

    <?php if (isset($_SESSION['errors'])): ?>
        <script>
            <?php foreach ($_SESSION['errors'] as $error): ?>
                console.log('<?php echo addslashes($error); ?>');
            <?php endforeach; ?>
        </script>
        <?php unset($_SESSION['errors']); ?>
    <?php endif; ?>
</body>
</html>