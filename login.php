<?php
session_start();
require_once 'connection.php';

// PHPMailer configuration
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'vendor/autoload.php'; // Path to PHPMailer autoload

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: user_dashboard.php");
    exit();
}

$error_message = '';
$success_message = '';

/* =====================================
   LOGIN LOGIC (only runs when login button clicked)
====================================== */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {

    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($email) || empty($password)) {
        $error_message = "Please fill in all fields.";
    } else {

        $stmt = $conn->prepare("SELECT id, username, email, password_hash, role, status FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Check password hash
           if ($password === $user['password_hash']) {


                if ($user['status'] === 'active') {

                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];

                    header("Location: user_dashboard.php");
                    exit();

                } else {
                    $error_message = "Your account has been blocked. Please contact the administrator.";
                }

            } else {
                $error_message = "Invalid email or password.";
            }

        } else {
            $error_message = "Invalid email or password.";
        }

        $stmt->close();
    }
}


/* =====================================
   FORGOT PASSWORD LOGIC (only runs when reset button clicked)
====================================== */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset'])) {

    $email = $conn->real_escape_string($_POST['email']);

    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");
    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        $token = bin2hex(random_bytes(32));
        $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

        // Save token
        $conn->query("UPDATE users SET reset_token = '$token', token_expiry = '$expiry' WHERE email = '$email'");

        // Create reset link
        $resetLink = "http://" . $_SERVER['HTTP_HOST'] . "/FYP/password-reset.php?token=$token";

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'manzoorz680@gmail.com';
            $mail->Password   = 'nycq jgvb mywl lxvu';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('shaniktk858@gmail.com', ' LOCAL TRIPS');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Password Reset Request -  LOCAL TRIPS';
            $mail->Body    = "Hello,<br><br>Please click below to reset your password:<br><a href='$resetLink'>$resetLink</a><br><br>This link is valid for 1 hour.";
            $mail->AltBody = "Open the link to reset your password: $resetLink";

            $mail->send();
            $success_message = "Password reset instructions have been sent to your email!";

        } catch (Exception $e) {
            $error_message = "Message could not be sent. Error: {$mail->ErrorInfo}";
        }

    } else {
        $error_message = "Email not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> LOCAL TRIPS - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --ocean-blue: #1E90FF;
            --sunset-coral: #FF6B6B;
            --light-blue: #90e0ef;
            --white: #ffffff;
            --light-gray: #f8f9fa;
            --dark-gray: #333333;
            --accent-color: #48cae4;
            --navy-blue: #0a192f;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            color: var(--white);
            min-height: 100vh;
            background: linear-gradient(-45deg, var(--ocean-blue), var(--sunset-coral), var(--ocean-blue), var(--sunset-coral));
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            margin: 0;
            padding: 0;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Floating background shapes */
        body:before, body:after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            filter: blur(50px);
            z-index: -1;
            animation: float 15s infinite ease-in-out;
        }

        body:before {
            top: 20%;
            left: 10%;
            background: rgba(30, 144, 255, 0.2);
        }

        body:after {
            bottom: 20%;
            right: 10%;
            background: rgba(255, 107, 107, 0.2);
            animation-delay: 5s;
        }

        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-20px);
            }
            100% {
                transform: translateY(0px);
            }
        }

        .login-container {
            width: 50%;
            max-width: 500px;
            padding: 20px;
        }

        .login-card {
            background: rgba(10, 25, 47, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.5s ease;
            position: relative;
            overflow: hidden;
        }

        .login-card:before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: rotate(45deg);
            transition: all 0.6s ease;
            opacity: 0;
        }

        .login-card:hover:before {
            opacity: 1;
            animation: shine 1.5s;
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

        .login-subtitle {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
            z-index: 10;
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

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .input-group-text {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: rgba(255, 255, 255, 0.7);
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
            position: relative;
            overflow: hidden;
            z-index: 10;
        }

        .btn-primary:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, var(--sunset-coral), var(--ocean-blue));
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: -1;
        }

        .btn-primary:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.5);
        }

        .btn-primary:hover:before {
            opacity: 1;
        }

        .alert {
            border-radius: 10px;
            border: none;
            padding: 12px 15px;
            position: relative;
            z-index: 10;
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.2);
            color: #ff6b6b;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .login-footer {
            text-align: center;
            margin-top: 20px;
            color: rgba(255, 255, 255, 0.7);
            position: relative;
            z-index: 1000;
        }

        .login-footer a {
            color: var(--accent-color);
            text-decoration: none;
            transition: color 0.3s ease;
            position: relative;
            z-index: 1001;
        }

        .login-footer a:hover {
            color: var(--light-blue);
            text-decoration: underline;
        }

        .login-footer p {
            position: relative;
            z-index: 1000;
        }

        @keyframes shine {
            0% {
                left: -100%;
            }
            20% {
                left: 100%;
            }
            100% {
                left: 100%;
            }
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

        .login-card {
            animation: fadeInUp 0.6s ease;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .login-container {
                width: 90%;
                max-width: 400px;
            }
        }

        @media (max-width: 576px) {
            .login-container {
                width: 95%;
                padding: 10px;
            }
            
            .login-card {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo"> LOCAL TRIPS</div>
                <h2 class="login-title">Welcome Back</h2>
                <p class="login-subtitle">Sign in to your account to continue</p>
            </div>

            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                    </div>
                </div>

                <div class="form-group form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember" style="color: rgba(255, 255, 255, 0.7);">Remember me</label>
                </div>

                <button type="submit" class="btn btn-primary" name="login">
    <i class="fas fa-sign-in-alt me-2"></i>Sign In
</button>

            </form>

            <div class="login-footer">
                <p>Don't have an account? <a href="register.php">Sign up here</a></p>
                <p><a href="#" id="forgot-password-link">Forgot your password?</a></p>
                <p><a href="admin_dashboard.php">Admin Login</a></p>
            </div>

            <!-- Forgot Password Form (Hidden by default) -->
            <div id="forgot-password-form" style="display: none; margin-top: 20px;">
                <h3 class="login-title">Reset Your Password</h3>
                <p class="login-subtitle">Enter your email to receive reset instructions</p>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="forgot-email" class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" class="form-control" id="forgot-email" name="email" placeholder="Enter your email" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" name="reset">
                        <i class="fas fa-paper-plane me-2"></i>Send Reset Link
                    </button>
                    <button type="button" class="btn btn-secondary mt-2" id="back-to-login" style="width: 100%; background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2);">
                        Back to Login
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.form-control');
            
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });
                
                input.addEventListener('blur', function() {
                    if (this.value === '') {
                        this.parentElement.classList.remove('focused');
                    }
                });
            });

            // Forgot password functionality
            const forgotPasswordLink = document.getElementById('forgot-password-link');
            const forgotPasswordForm = document.getElementById('forgot-password-form');
            const backToLoginBtn = document.getElementById('back-to-login');
            const mainForm = document.querySelector('form');
            const loginFooter = document.querySelector('.login-footer');

            forgotPasswordLink.addEventListener('click', function(e) {
                e.preventDefault();
                mainForm.style.display = 'none';
                loginFooter.style.display = 'none';
                forgotPasswordForm.style.display = 'block';
            });

            backToLoginBtn.addEventListener('click', function() {
                mainForm.style.display = 'block';
                loginFooter.style.display = 'block';
                forgotPasswordForm.style.display = 'none';
            });

            // Ensure links are clickable
            const links = document.querySelectorAll('.login-footer a');
            links.forEach(link => {
                link.style.pointerEvents = 'auto';
                link.style.cursor = 'pointer';
                link.style.position = 'relative';
                link.style.zIndex = '1001';
            });
        });
    </script>
</body>
</html>