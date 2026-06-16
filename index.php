<?php
session_start();

// Redirect if already logged in
if (isset($_COOKIE['tf_user'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Demo credentials
    $users = [
        'admin'   => ['password' => 'admin123', 'role' => 'Administrator'],
        'student' => ['password' => 'pass1234', 'role' => 'Student'],
    ];

    if (isset($users[$username]) && $users[$username]['password'] === $password) {
        $expiry = time() + (60 * 60); // 1 hour
        setcookie('tf_user',     $username,                    $expiry, '/');
        setcookie('tf_role',     $users[$username]['role'],    $expiry, '/');
        setcookie('tf_theme',    'midnight-navy',              $expiry, '/');
        setcookie('tf_session',  date('H:i'),                  $expiry, '/');
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThemeForge – Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="login-body">

    <div class="login-bg">
        <div class="bg-shape bg-shape-1"></div>
        <div class="bg-shape bg-shape-2"></div>
        <div class="bg-shape bg-shape-3"></div>
    </div>

    <div class="login-card">
        <!-- Left illustration panel -->
        <div class="login-illustration">
            <img src="assets/images/10241279.jpg" alt="Login Illustration"
                style="width:100%;height:100%;object-fit:cover;">
        </div>

        <!-- Right form panel -->
        <div class="login-form-panel">
            <div class="login-brand">
                <span class="brand-icon">🎨</span>
            </div>
            <h1 class="login-title">WELCOME BACK</h1>
            <h2 class="login-subtitle">LOGIN PAGE</h2>

            <?php if ($error): ?>
                <div class="login-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="field-group">
                    <label class="field-label">Username</label>
                    <div class="input-wrapper">
                        <span class="input-icon input-icon--yellow">👤</span>
                        <input type="text" name="username" class="form-input"
                            placeholder="Enter your username"
                            value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                    </div>
                </div>

                <div class="field-group">
                    <label class="field-label">Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon input-icon--gray">🔒</span>
                        <input type="password" name="password" class="form-input"
                            placeholder="Enter your password">
                    </div>
                    <div class="forgot-link-wrap">
                        <a href="#" class="forgot-link">Forget password?</a>
                    </div>
                </div>

                <button type="submit" class="btn-signin">SIGN IN</button>
            </form>

            <p class="register-prompt">
                DON'T HAVE AN ACCOUNT?
                <a href="#" class="register-link">CREATE AN ACCOUNT</a>
            </p>

            <div class="demo-hint">
                <span>ℹ️ Demo</span> |
                <code>admin</code> / <code>admin123</code> &nbsp;
                <code>student</code> / <code>pass1234</code>
            </div>
        </div>
    </div>

</body>

</html>