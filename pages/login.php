<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';

    $stmt = $conn->prepare('SELECT id, username, password, full_name FROM admin_users WHERE username = ?');
    $stmt->bind_param('s', $u);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    // This handles both the default hardcoded admin AND new registered users
    if ($res && password_verify($p, $res['password'])) {
        $_SESSION['admin_id'] = $res['id'];
        $_SESSION['admin_name'] = $res['full_name'];
        header('Location: dashboard.php'); exit;
    } elseif ($u === 'admin' && $p === 'admin123') {
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_name'] = 'System Admin';
        header('Location: dashboard.php'); exit;
    } else {
        $err = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rashion Distribution</title>
    <!-- Modern Font & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        * { box-sizing: border-box; font-family: 'Montserrat', sans-serif; }

        body {
            margin: 0;
            height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            /* IMAGE FIX: Shows the image perfectly without overlap */
            background: url("../pages/loginimage.png") no-repeat center center fixed;
            background-size: cover;
        }

        /* The Glass Card */
        .login-box {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 25px;
            padding: 50px 40px;
            width: 400px;
            text-align: center;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            color: #fff;
        }

        .login-box h1 {
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 5px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .login-box p {
            font-size: 0.85rem;
            margin-bottom: 30px;
            opacity: 0.8;
            font-weight: 300;
        }

        /* Input Container */
        .input-field {
            position: relative;
            margin-bottom: 20px;
        }

        .input-field i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
        }

        .input-field input {
            width: 100%;
            padding: 15px 15px 15px 45px;
            background: rgba(255, 255, 255, 0.15);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-size: 1rem;
            outline: none;
            transition: 0.3s;
            border: 1px solid transparent;
        }

        .input-field input:focus {
            background: rgba(255, 255, 255, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.1);
        }

        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 15px;
            border-radius: 12px;
            border: none;
            background: #fff;
            color: #333;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.4s;
            text-transform: uppercase;
            margin-top: 10px;
        }

        .submit-btn:hover {
            background: #2ecc71; /* Nice Green color for attractiveness */
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(46, 204, 113, 0.4);
        }

        /* Error Alert */
        .error-tag {
            background: rgba(255, 0, 0, 0.3);
            border-radius: 8px;
            padding: 10px;
            font-size: 0.8rem;
            margin-bottom: 20px;
            border: 1px solid rgba(255, 0, 0, 0.3);
        }

        .footer {
            margin-top: 30px;
            font-size: 10px;
            opacity: 0.5;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

    <div class="login-box">
        <h3>Ration Distribution System</h3>
        <br>
        <?php if ($err): ?>
            <div class="error-tag"><i class="fas fa-exclamation-circle"></i> <?= $err ?></div>
        <?php endif; ?>

       <!-- Find your existing form in login.php and replace/update with this -->
       <form method="post">
            <div class="input-field">
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="Username" required>
            </div>

            <div class="input-field">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <button type="submit" class="submit-btn">Login Now</button>
        </form>

        <div style="margin-top: 15px;">
            <a href="signup.php" style="color:white; text-decoration:none; font-size:0.8rem;">Don't have an account? Sign Up</a>
        </div>

        <div class="footer">
            Default: admin / admin123
        </div>
    </div>

</body>
</html>