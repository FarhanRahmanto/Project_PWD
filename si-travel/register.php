<?php
    include 'config.php';

    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        
    
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "INSERT INTO users (username, password) 
    VALUES ('$username', '$password')");

    if($query){
    header("Location:login.php?register=success");
    echo "Data Berhasil Disimpan"; 
}  
    else{
    echo "Gagal Menyimpan Data";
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
                <h1 class="register-title">Register</h1>
                <p class="register-sub">Create an account to get started.</p>
            </div>

                <form method="POST" action="register.php">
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
                                placeholder="Username"                                
                                required
                                autocomplete="username"
                            >
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <div class="form-label-row">
                            <label class="form-label" for="password">Buat Password</label>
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
                                placeholder="Masukkan password"
                                required
                                autocomplete="current-password"
                            >
                        </div>
                    </div>                  

                    <!-- Submit -->
                    <button type="submit" class="btn btn-orange btn-lg">Register</button>
                </form>

            <div class="register-footer-card">
                Have an account? <a href="login.php">Sign in here</a>
            </div>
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

