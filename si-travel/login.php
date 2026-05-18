<?php
// ============================================================
//  login.php — Halaman Login
// ============================================================
session_start();
require_once 'config.php';
 
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Tangkap input
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 2. Cecking di database 
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    // 3. Cek apakah ada baris yang ditemukan
    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        $_SESSION['id_user']  = $user['id_user'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['status']   = "login";
        
        header('Location: index.php');
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SI-Travel</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-wrapper">

    <!-- Navbar minimal -->
    <nav class="login-navbar">
        <span class="nav-logo">SI-Travel</span> 
    </nav>

    <!-- Login Card -->
    <main class="login-main">
        <div class="login-card">
            <div class="login-body">
                <h1 class="login-title">Login</h1>
                <p class="login-sub">Sign in to plan your next adventure.</p>

                <?php if ($error !== ''): ?>
                    <div class="alert alert-error">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="login.php">
                    <!-- Username -->
                    <div class="form-group">
                        <label class="form-label" for="username">Username</label>
                        <div class="input-wrap has-icon">
                            <span class="input-icon">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </span>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                class="form-control"
                                placeholder="Username"
                                value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                                required
                                autocomplete="username"
                            >
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <div class="form-label-row">
                            <label class="form-label" for="password">Password</label>
                            <a href="reset_pw.php" class="forgot-link">Forgot password?</a>
                        </div>
                        <div class="input-wrap has-icon has-icon-right">
                            <span class="input-icon">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            </span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                placeholder="••••••••"
                                required
                                autocomplete="current-password"
                            >
                        </div>
                    </div>                  

                    <!-- Submit -->
                    <button type="submit" class="btn btn-orange btn-lg">Login</button>
                </form>

            <div class="login-footer-card">
                Don't have an account? <a href="register.php">Sign up here</a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
    <div class="footer-inner">
            <span class="footer-logo">SI-Travel</span>
            <p class="footer-copy mt-1">© 2026 SI-Travel Adventures.</p>
    </div>
</footer>

</body>
</html>
