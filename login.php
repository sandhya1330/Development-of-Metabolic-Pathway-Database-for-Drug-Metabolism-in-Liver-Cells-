<?php
session_start();
require_once "includes/db.php"; // $pdo defined here

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    try {
        $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user) {
            if (password_verify($password, $user["password"])) {
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["username"] = $user["username"];
                header("Location: index.php");
                exit();
            } else {
                $error = "❌ Invalid password.";
            }
        } else {
            $error = "❌ No account found with that username.";
        }
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>LiverMetDB - Login</title>
    <style>
        body {
            margin: 0; padding: 0;
            font-family: "Segoe UI", sans-serif;
            background: linear-gradient(to right, #e6f0fa, #f2faf2);
            display: flex; justify-content: center; align-items: center;
            height: 100vh;
        }
        .login-container {
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
            width: 100%; max-width: 420px;
            text-align: center;
        }
        h2 { margin-bottom: 25px; color: #2c3e50; }
        input[type="text"], input[type="password"] {
            width: 100%; padding: 12px; margin-bottom: 18px;
            border: 1px solid #ccc; border-radius: 6px;
            font-size: 14px;
        }
        button {
            background-color: #388e3c; color: white;
            padding: 12px; border: none; border-radius: 6px;
            width: 100%; font-size: 16px; cursor: pointer;
        }
        button:hover { background-color: #2e7d32; }
        .register-link { margin-top: 15px; font-size: 14px; }
        .register-link a { color: #1a73e8; text-decoration: none; }
        .register-link a:hover { text-decoration: underline; }
        .error { color: red; font-size: 14px; margin-bottom: 10px; }
        .success { color: green; font-size: 14px; margin-bottom: 10px; }
    </style>
</head>
<body>
<div class="login-container">
    <h2>Login to LiverMetDB</h2>

    <?php if (isset($_GET['logout'])): ?>
        <div class="success">✅ You have successfully logged out.</div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form action="login.php" method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <div class="register-link">
        Don’t have an account? <a href="signup.php">Register</a>
    </div>
</div>
</body>
</html>
