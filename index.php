<?php
// index.php
require_once 'data.php';

initBankData();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $user = getUserByUsername($username);

    if ($user && $user['password'] === $password) {
        $_SESSION['logged_in_user'] = $user;

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid User ID or password.";
    }
}

if (isUserLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NewBank</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray login-page">
    <div class="login-container">
        <div class="login-card">
            <div class="logo-area">
                <div class="logo-icon">🏦</div>
                <h2>NewBank</h2>
                <p>Secure Online Banking</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">User ID</label>
                    <input type="text" id="username" name="username" placeholder="Enter your User ID" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
                <div class="form-options">
                    <label class="checkbox-container">
                        <input type="checkbox" name="remember">
                        <span class="checkmark"></span>
                        Remember my User ID
                    </label>
                    <a href="#" class="forgot-link">Forgot password?</a>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Sign In Securely</button>
            </form>

            <div class="security-notice">
                <p>🔒 256-bit Secure Connection. We will never ask for your password via email or phone.</p>
            </div>
        </div>
    </div>
</body>
</html>