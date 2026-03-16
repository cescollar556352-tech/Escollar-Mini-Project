<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (isLoggedIn()) { header('Location: dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username && $password) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_id']   = $user['id'];
            $_SESSION['admin_name'] = $user['full_name'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    } else {
        $error = 'Please enter both username and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login – Real Estate Management</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: linear-gradient(135deg,#1a3c5e,#2d6a9f); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { background: #fff; padding: 44px 40px; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.2); width: 380px; }
        .logo { text-align: center; margin-bottom: 28px; }
        .logo h1 { font-size: 24px; color: #1a3c5e; font-weight: 800; }
        .logo h1 span { color: #c9a84c; }
        .logo p { font-size: 13px; color: #888; margin-top: 4px; }
        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px; }
        input { width: 100%; padding: 11px 14px; border: 1.5px solid #dde2ea; border-radius: 8px; font-size: 14px; transition: border 0.2s; }
        input:focus { outline: none; border-color: #1a3c5e; }
        button { width: 100%; padding: 12px; background: #c9a84c; color: #fff; border: none; border-radius: 8px; font-size: 15px; font-weight: 700; cursor: pointer; transition: background 0.2s; }
        button:hover { background: #b8913e; }
        .error { background: #f8d7da; color: #721c24; padding: 10px 14px; border-radius: 6px; font-size: 13px; margin-bottom: 16px; }
        .hint { text-align: center; font-size: 12px; color: #aaa; margin-top: 18px; }
        .back { text-align: center; margin-top: 14px; }
        .back a { color: #1a3c5e; font-size: 13px; }
    </style>
</head>
<body>
<div class="card">
    <div class="logo">
        <h1>Real Estate Management</h1>
        <p>Admin Panel – Sign In</p>
    </div>

    <?php if ($error): ?>
        <div class="error"> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required autofocus placeholder="admin" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required placeholder="••••••••">
        </div>
        <button type="submit">Sign In</button>
    </form>
    <div class="hint">Default: admin / admin123</div>
    <div class="back"><a href="../index.php">← Back to Website</a></div>
</div>
</body>
</html>
