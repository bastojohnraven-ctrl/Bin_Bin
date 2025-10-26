<?php
session_start();

// If already logged in, redirect to admin dashboard
if (isset($_SESSION['admin_logged_in'])) {
    header('Location: admin.php');
    exit();
}

// Example admin credentials (replace with DB validation later)
$admin_username = 'admin';
$admin_password = 'BinBin123';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin.php');
        exit();
    } else {
        $error = 'Invalid username or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
                body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: #050505;
            font-family: 'Poppins', sans-serif;
            overflow: hidden;
        }

        /* Animated cyber grid */
        body::before {
            content: "";
            position: absolute;
            width: 200%;
            height: 200%;
            background: repeating-linear-gradient(
                90deg, rgba(0,255,255,0.07) 0px, rgba(0,255,255,0.07) 2px, transparent 2px, transparent 40px
            ),
            repeating-linear-gradient(
                0deg, rgba(0,255,255,0.05) 0px, rgba(0,255,255,0.05) 2px, transparent 2px, transparent 40px
            );
            animation: gridMove 15s linear infinite;
            z-index: -1;
        }
        @keyframes gridMove { from { transform: translateY(0); } to { transform: translateY(-50px); } }

        .login-box {
            position: relative;
            background: rgba(0,0,0,0.7);
            padding: 45px;
            border-radius: 18px;
            box-shadow: 0 0 25px rgba(0,255,255,0.4);
            width: 400px;
            text-align: center;
            color: #00ffee;
            border: 2px solid rgba(0,255,255,0.3);
            backdrop-filter: blur(20px);
            animation: fadeIn 1s ease-out;
        }
        .login-box h2 { margin-bottom: 25px; font-size: 2.2rem; text-shadow: 0 0 12px #00ffff; }

        input {
            width: 95%;
            padding: 14px;
            margin: 12px 0;
            border: none;
            border-radius: 8px;
            outline: none;
            font-size: 1rem;
            background: rgba(0,255,255,0.12);
            color: #dfffff;
            transition: 0.25s;
        }
        input:focus {
            background: rgba(0,255,255,0.25);
            box-shadow: 0 0 12px #00f7ff;
            transform: scale(1.03);
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 10px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1rem;
            letter-spacing: 1px;
            background: linear-gradient(45deg, #00eaff, #0077ff);
            color: #fff;
            transition: 0.25s;
        }
        button:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 0 18px #00bfff;
            filter: brightness(1.2);
        }

        .error { color: #ff6b6b; margin-bottom: 10px; font-weight: bold; text-shadow: 0 0 7px red; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <form method="POST" class="login-box">
        <h2>Admin Login</h2>
        <?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</body>
</html>
