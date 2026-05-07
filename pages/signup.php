<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    $f = trim($_POST['full_name'] ?? '');

    if (empty($u) || empty($p) || empty($f)) {
        $message = "All fields are required.";
        $message_type = "error";
    } else {
        // Check if username already exists
        $check = $conn->prepare("SELECT id FROM admin_users WHERE username = ?");
        $check->bind_param("s", $u);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $message = "Username already taken.";
            $message_type = "error";
        } else {
            // Hash the password for security
            $hashed_password = password_hash($p, PASSWORD_DEFAULT);
            
            $stmt = $conn->prepare("INSERT INTO admin_users (username, password, full_name) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $u, $hashed_password, $f);
            
            if ($stmt->execute()) {
                $message = "Account created! You can now login.";
                $message_type = "success";
            } else {
                $message = "Registration failed. Try again.";
                $message_type = "error";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>RDS | Admin Registration</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Matching your login.php style */
        * { box-sizing: border-box; font-family: 'Montserrat', sans-serif; }
        body {
            margin: 0; height: 100vh; width: 100%; display: flex; align-items: center; justify-content: center;
            background: url("../pages/loginimage.png") no-repeat center center fixed;
            background-size: cover;
        }
        .login-box {
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 25px;
            padding: 40px; width: 400px; text-align: center; color: #fff;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        }
        .input-field { position: relative; margin-bottom: 15px; }
        .input-field i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: rgba(255,255,255,0.7); }
        .input-field input {
            width: 100%; padding: 12px 12px 12px 45px; background: rgba(255,255,255,0.15);
            border: 1px solid transparent; border-radius: 12px; color: #fff; outline: none;
        }
        .input-field input:focus { border: 1px solid rgba(255,255,255,0.5); background: rgba(255,255,255,0.25); }
        .submit-btn {
            width: 100%; padding: 12px; border-radius: 12px; border: none; background: #fff;
            color: #333; font-weight: 700; cursor: pointer; transition: 0.4s; margin-top: 10px;
        }
        .submit-btn:hover { background: #3498db; color: #fff; transform: translateY(-2px); }
        .msg { padding: 10px; border-radius: 8px; font-size: 0.8rem; margin-bottom: 15px; }
        .msg-error { background: rgba(255, 0, 0, 0.3); border: 1px solid red; }
        .msg-success { background: rgba(0, 255, 0, 0.2); border: 1px solid green; }
        a { color: #fff; text-decoration: none; font-size: 0.8rem; display: block; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h3>Create Admin Account</h3>
        <br>
        <?php if ($message): ?>
            <div class="msg msg-<?= $message_type ?>"><?= $message ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="input-field">
                <i class="fas fa-id-card"></i>
                <input type="text" name="full_name" placeholder="Full Name" required>
            </div>
            <div class="input-field">
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <div class="input-field">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" class="submit-btn">Register</button>
        </form>
        <a href="login.php">Already have an account? Login here</a>
    </div>
</body>
</html>