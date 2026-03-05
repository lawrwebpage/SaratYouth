<?php
$page_title = 'Set Password - SABAY Organization';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('<?php echo BASE_URL; ?>assets/images/sarat.jpg');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .password-card {
            background: rgba(15, 15, 15, 0.95);
            border-radius: 15px;
            padding: 2rem;
            width: 100%;
            max-width: 400px;
            border: 1px solid #cc0000;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid #444;
            color: white;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #cc0000;
            color: white;
            box-shadow: none;
        }
        .btn-danger {
            background: linear-gradient(135deg, #cc0000, #ff4444);
            border: none;
        }
        .btn-danger:hover {
            background: linear-gradient(135deg, #ff4444, #cc0000);
        }
        .text-danger {
            color: #ff6b6b !important;
        }
    </style>
</head>
<body>
    <div class="password-card">
        <div class="text-center mb-4">
            <img src="<?php echo BASE_URL; ?>assets/images/syo.png" alt="Logo" height="80" class="mb-3">
            <h3 class="text-white">Set Your Password</h3>
            <p class="text-light">Create a secure password for your account</p>
        </div>

        <?php if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
            <div class="alert alert-danger">
                <?php foreach ($_SESSION['errors'] as $error): ?>
                    <p class="mb-1"><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
            <?php unset($_SESSION['errors']); ?>
        <?php endif; ?>

        <form method="POST" action="<?php echo BASE_URL; ?>index.php?controller=auth&action=setPassword">
            <div class="mb-3">
                <label class="form-label text-white">New Password</label>
                <input type="password" name="password" class="form-control text-white" 
                       placeholder="Enter new password (min. 6 characters)" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label text-white">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" 
                       placeholder="Confirm new password" required>
            </div>

            <button type="submit" class="btn btn-danger w-100">Set Password & Activate Account</button>
        </form>
    </div>
</body>
</html>