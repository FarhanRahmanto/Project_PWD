<?php
// ============================================================
//  gallery.php — Halaman Galeri "Captured Moments"
// ============================================================
session_start();
require_once 'config.php';
if (empty($_SESSION['id_user']) ) {
    header('Location: login.php');
    exit;
}

// 10 gambar statis dari folder assets/img/gallery/
// Beri nama file: g1.jpg, g2.jpg, ... g10.jpg
$gallery_items = [
    ['file' => 'g1.jpg',  'alt' => 'Hikers on a mountain peak at sunset'],
    ['file' => 'g2.jpg',  'alt' => 'Running on a tropical beach'],
    ['file' => 'g3.jpg',  'alt' => 'Romantic European alleyway at night'],
    ['file' => 'g4.jpg',  'alt' => 'Friends exploring a night market in China'],
    ['file' => 'g5.jpg',  'alt' => 'Mountain lake with kayaker'],
    ['file' => 'g6.jpg',  'alt' => 'Cycling through a vineyard path'],
    ['file' => 'g7.jpg',  'alt' => 'Red canyon rock formations'],
    ['file' => 'g8.jpg',  'alt' => 'Solo traveler on a misty mountain walkway'],
    ['file' => 'g9.jpg',  'alt' => 'Scuba diving in coral reefs'],
    ['file' => 'g10.jpg', 'alt' => 'Glamping tent with mountain sunset view'],
];

// Placeholder colors untuk fallback image
$placeholder_colors = [
    '#1a3fa8','#0d9488','#f97316','#7c3aed',
    '#0369a1','#065f46','#92400e','#4338ca',
    '#1e3a5f','#b45309'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery — SI-Travel</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ====== NAVBAR ====== -->
<nav class="navbar">
    <div class="nav-inner">
        <span class="nav-logo">SI-Travel</span>
        <ul class="nav-links">
            <li><a href="index.php">Vacation</a></li>
            <li><a href="gallery.php" class="active">Gallery</a></li>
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
<main>
    <div class="container">

        <!-- Header -->
        <div class="gallery-header">
            <h1>Captured Moments</h1>
            <p>
                Explore the path forward through the eyes of our travelers.
                High-energy adventures, serene landscapes, and unforgettable memories.
            </p>
        </div>

        <!-- Masonry Grid -->
        <div class="masonry">
            <?php foreach ($gallery_items as $i => $item): ?>
            <div class="masonry-item">
                <img
                    src="assets/img/gallery/<?= htmlspecialchars($item['file']) ?>"
                    alt="<?= htmlspecialchars($item['alt']) ?>"
                    loading="lazy"
                    onerror="this.src='https://placehold.co/600x<?= 300 + ($i % 3) * 80 ?>/<?= ltrim($placeholder_colors[$i], '#') ?>/ffffff?text=<?= urlencode($item['alt']) ?>'"
                >
            </div>
            <?php endforeach; ?>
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
