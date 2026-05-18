<?php
    include 'config.php';

    if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $new_password = $_POST['password'];

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");

    if (mysqli_num_rows($cek) > 0) {  
        if (mysqli_query($conn, "UPDATE users SET password='$new_password' WHERE username='$user'")) {
                echo "Password berhasil diubah. Silakan login dengan password baru Anda.";
        header("Location:reset_sukses.php");
    } } else {
        header("Location:reset_gagal.php");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/style2.css">
    
</head>
<body>
    <nav class="register-navbar">
        <span class="nav-logo">SI-Travel</span>
    </nav>    

    <main class="register-main">
        <div class="register-card">
            <div class="register-body">
                <h1 class="register-title">Reset Password</h1>
                <p class="register-sub">Enter your username to reset your password.</p>
            </div>

                <form method="POST" action="reset_pw.php">
                    <!-- Username -->
                    <div class="form-group">
                        <label class="form-label" for="username">Username</label>
                        <div class="input-wrap has-icon has-icon-right">
                            <span class="input-icon">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </span>
                            <input
                                type="text" 
                                id="username" 
                                name="username" 
                                class="form-control" 
                                placeholder="Pastikan Username sudah Terdaftar!"                                
                                required
                                autocomplete="username"
                            >
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <div class="form-label-row">
                            <label class="form-label" for="password">Buat Password Baru</label>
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
                                placeholder="Masukkan password Baru!"
                                required
                                autocomplete="current-password"
                            >
                        </div>
                    </div>                  

                    <!-- Submit -->
                    <button type="submit" class="btn btn-orange btn-lg">Reset Password</button>
                </form>

        </div>
    </main>

    <footer class="footer">
    <div class="footer-inner">
            <span class="footer-logo">SI-Travel</span>
            <p class="footer-copy mt-1">© 2026 SI-Travel Adventures.</p>
    </div>
</footer>


</body>
</html>