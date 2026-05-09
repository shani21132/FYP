<?php
session_start();
require_once 'connection.php';



$success_message = $_SESSION['success_message'] ?? '';
$error_message = $_SESSION['error_message'] ?? '';
unset($_SESSION['success_message']);
unset($_SESSION['error_message']);

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $admin_email = 'admin@qjtravels.com';
        $admin_password = 'admin123';
        
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        
        if (empty($email) || empty($password)) {
            $error_message = "Please fill in all fields.";
        } else {
            if ($email === $admin_email && $password === $admin_password) {
                $_SESSION['user_id'] = 0;
                $_SESSION['username'] = 'admin';
                $_SESSION['email'] = $admin_email;
                $_SESSION['role'] = 'admin';
                
                header("Location: admin_dashboard.php");
                exit();
            } else {
                $error_message = "Invalid admin credentials.";
            }
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Login - Local Trip Organizer</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        <style>
            :root {
                --ocean-blue: #1E90FF;
                --sunset-coral: #FF6B6B;
                --light-blue: #90e0ef;
                --white: #ffffff;
                --accent-color: #48cae4;
                --navy-blue: #0a192f;
            }
            
            body {
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(-45deg, var(--ocean-blue), var(--sunset-coral), var(--ocean-blue), var(--sunset-coral));
                background-size: 400% 400%;
                animation: gradientBG 15s ease infinite;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0;
                padding: 20px;
                color: var(--white);
            }

            @keyframes gradientBG {
                0% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }

            .login-container {
                width: 100%;
                max-width: 400px;
            }

            .login-card {
                background: rgba(10, 25, 47, 0.95);
                backdrop-filter: blur(10px);
                border-radius: 20px;
                padding: 40px 30px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
                border: 1px solid rgba(255, 255, 255, 0.1);
            }

            .login-header {
                text-align: center;
                margin-bottom: 30px;
            }

            .login-logo {
                font-size: 2.5rem;
                font-weight: 700;
                margin-bottom: 10px;
                background: linear-gradient(45deg, var(--white), var(--light-blue));
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .login-title {
                font-size: 1.5rem;
                font-weight: 600;
                margin-bottom: 10px;
                color: var(--white);
            }

            .form-group {
                margin-bottom: 20px;
            }

            .form-label {
                color: var(--white);
                font-weight: 500;
                margin-bottom: 8px;
            }

            .form-control {
                background: rgba(255, 255, 255, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.2);
                border-radius: 10px;
                color: var(--white);
                padding: 12px 15px;
                transition: all 0.3s ease;
            }

            .form-control:focus {
                background: rgba(255, 255, 255, 0.15);
                border-color: var(--accent-color);
                color: var(--white);
                box-shadow: 0 0 0 0.25rem rgba(72, 202, 228, 0.25);
            }

            .btn-primary {
                background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral));
                color: white;
                border: none;
                padding: 12px 30px;
                border-radius: 50px;
                font-weight: 600;
                transition: all 0.4s ease;
                box-shadow: 0 4px 20px rgba(30, 144, 255, 0.4);
                width: 100%;
            }

            .btn-primary:hover {
                color: white;
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(255, 107, 107, 0.5);
            }

            .alert {
                border-radius: 10px;
                border: none;
                padding: 12px 15px;
            }

            .alert-danger {
                background: rgba(220, 53, 69, 0.2);
                color: #ff6b6b;
                border: 1px solid rgba(220, 53, 69, 0.3);
            }

            .login-footer {
                text-align: center;
                margin-top: 20px;
                color: rgba(255, 255, 255, 0.7);
            }

            .login-footer a {
                color: var(--accent-color);
                text-decoration: none;
                transition: color 0.3s ease;
            }

            .login-footer a:hover {
                color: var(--light-blue);
                text-decoration: underline;
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <div class="login-card">
                <div class="login-header">
                    <div class="login-logo">Local Trip Organizer</div>
                    <h2 class="login-title">Admin Login</h2>
                    <p class="text-white">System Administrator Access</p>
                </div>

                <?php if (!empty($error_message)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="email" class="form-label">Admin Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter admin email" required>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter admin password" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt me-2"></i>Admin Login
                    </button>
                </form>

                <div class="login-footer">
                    <p><a href="login.php">User Login</a> | <a href="index.php">Back to Home</a></p>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
    <?php
    exit();
}