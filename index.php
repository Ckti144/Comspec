<?php
require __DIR__ . '/src/auth.php';

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    logout();
}

// Handle login submission
$loginError = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!login($username, $password)) {
        $loginError = 'Invalid username or password.';
    } else {
        header('Location: index.php');
        exit;
    }
}

// Simple router to switch between dashboard and specs pages
$page = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Computer Stock Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="app-body">
    <?php if (!isLoggedIn()): ?>
        <div class="auth-shell">
            <div class="auth-card">
                <h1 class="auth-title">Sign in to SpecMonitor</h1>
                <p class="auth-subtitle">Use the admin account to access the inventory dashboard.</p>
                <?php if ($loginError): ?>
                    <div class="auth-alert auth-alert-error">
                        <?php echo htmlspecialchars($loginError); ?>
                    </div>
                <?php endif; ?>
                <form method="post" class="auth-form">
                    <input type="hidden" name="action" value="login">
                    <label class="auth-field">
                        <span>Username</span>
                        <input type="text" name="username" required placeholder="admin">
                    </label>
                    <label class="auth-field">
                        <span>Password</span>
                        <input type="password" name="password" required placeholder="Admin@123">
                    </label>
                    <button type="submit" class="btn btn-primary auth-submit">Sign in</button>
                    <p class="auth-hint">
                        Default login: <strong>admin</strong> / <strong>Admin@123</strong>
                    </p>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="app-shell">
            <aside class="sidebar">
                <div class="logo">
                    <span class="logo-accent">▮</span>
                    <span>SpecMonitor</span>
                </div>
                <nav class="nav">
                    <a href="?page=dashboard" class="nav-link <?php echo $page === 'dashboard' ? 'active' : ''; ?>">
                        <span class="nav-dot"></span>
                        Dashboard
                    </a>
                    <a href="?page=specs" class="nav-link <?php echo $page === 'specs' ? 'active' : ''; ?>">
                        <span class="nav-dot"></span>
                        Specifications
                    </a>
                    <a href="?action=logout" class="nav-link">
                        <span class="nav-dot"></span>
                        Logout
                    </a>
                </nav>
            </aside>
            <main class="main">
                <?php
                require __DIR__ . '/src/data.php';
                if ($page === 'specs') {
                    include __DIR__ . '/src/specs.php';
                } else {
                    include __DIR__ . '/src/dashboard.php';
                }
                ?>
            </main>
        </div>
    <?php endif; ?>
</body>
</html>


