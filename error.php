<?php
// error.php
$error = $_GET['err'] ?? 'An unknown error occurred';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Error -  LOCAL TRIPS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(45deg, #1E90FF, #FF6B6B);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }
        .error-container {
            background: rgba(10, 25, 47, 0.9);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .btn {
            background: linear-gradient(45deg, #1E90FF, #FF6B6B);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1>Error</h1>
        <p><?php echo htmlspecialchars($error); ?></p>
        <a href="login.php" class="btn">Back to Login</a>
    </div>
</body>
</html>