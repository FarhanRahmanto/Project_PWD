<?php
// ============================================================
//  index.php — Beranda / Vacation Page
// ============================================================
session_start();
require_once 'config.php';
if (empty($_SESSION['id_user']) ) {
    header('Location: login.php');
    exit;
}

// Ambil semua paket wisata
$pakets = $conn->query("SELECT * FROM paket_wisata ORDER BY id_paket ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vacation — SI-Travel</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ====== NAVBAR ====== -->
<nav class="navbar">
    <div class="nav-inner">
        <span class="nav-logo">SI-Travel</span>

        <ul class="nav-links">
            <li><a href="index.php" class="active">Vacation</a></li>
            <li><a href="gallery.php">Gallery</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="myorders.php">My Orders</a></li>
        </ul>

        <div class="nav-right">
            <a href="logout.php" class="btn btn-primary btn-sm">
                Logout ↩
            </a>
        </div>
    </div>
</nav>

<!-- ====== MAIN ====== -->
<div class="page-body">
<main class="section">
    <div class="container">

        <!-- Promo Banner -->
        <div class="promo-banner">
            <div class="promo-icon">
                <svg width="22" height="22" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/><path d="M12 6v6l4 2"/></svg>
            </div>
            <div class="promo-text">
                <strong>Summer Early Bird Sale</strong>
                <span>Book now and save up to 20% on selected premium bundles.</span>
            </div>
            <a href="#packages" class="btn btn-orange btn-sm">Book Now</a>
        </div>

        <!-- Heading -->
        <div class="section-heading" id="packages">
            <h2>Trending Bundles</h2>
            <p>Curated experiences for the modern explorer.</p>
        </div>

        <!-- Package Grid -->
        <div class="packages-grid">
            <?php while ($p = $pakets->fetch_assoc()): ?>
            <div class="pkg-card">
                <div class="pkg-thumb">
                    <img
                        src="assets/img/covers/<?= htmlspecialchars($p['gambar_cover']) ?>"
                        alt="<?= htmlspecialchars($p['nama_paket']) ?>"
                        onerror="this.src='https://placehold.co/400x240/1a3fa8/ffffff?text=<?= urlencode($p['nama_paket']) ?>'"
                    >
                    <div class="pkg-rating">
                        <svg width="12" height="12" fill="#f59e0b" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        <?= number_format($p['rating'], 1) ?>
                    </div>
                </div>

                <div class="pkg-body">
                    <div class="pkg-name"><?= htmlspecialchars($p['nama_paket']) ?></div>
                    <div class="pkg-loc">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <?= htmlspecialchars($p['lokasi']) ?>
                    </div>
                    <div class="pkg-footer">
                        
                        <a href="detail.php?id=<?= $p['id_paket'] ?>" class="btn btn-primary btn-sm">View Details</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

    </div>
</main>
</div>

<!-- ====== FOOTER ====== -->
<footer class="footer">
    <div class="footer-inner">
            <span class="footer-logo">SI-Travel</span>
            <p class="footer-copy mt-1">© 2026 SI-Travel Adventures.</p>
    </div>
</footer>

</body>
</html>
