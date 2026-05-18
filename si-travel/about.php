<?php
// ============================================================
//  about.php — Halaman About Us
// ============================================================
session_start();
require_once 'config.php';
if (empty($_SESSION['id_user']) ) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About — SI-Travel</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ====== NAVBAR ====== -->
<nav class="navbar">
    <div class="nav-inner">
        <span class="nav-logo">SI-Travel</span>
        <ul class="nav-links">
            <li><a href="index.php">Vacation</a></li>
            <li><a href="gallery.php">Gallery</a></li>
            <li><a href="about.php" class="active">About</a></li>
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

        <!-- ===== HERO ===== -->
        <div class="about-hero">
            <div class="about-hero-text">
                <span class="chip">Our Story</span>
                <h1>Explore the<br>path forward.</h1>
                <p>
                    We believe that travel is more than just visiting a place; it's about the
                    transformation that happens along the way. Founded on the principle of
                    seamless adventure, SI-Travel provides premium, reliable experiences for
                    the modern explorer.
                </p>
                <a href="index.php" class="btn btn-orange">Join Our Journey</a>
            </div>
            <div class="about-hero-img">
                <img
                    src="assets/img/covers/about_hero.jpg"
                    alt="Road leading through mountains"
                    onerror="this.src='https://placehold.co/600x360/1a3fa8/ffffff?text=Explore+the+Path+Forward'"
                >
            </div>
        </div>

        <!-- ===== STATS ===== -->
        <div class="about-stats">
            <!-- Stat 1: Destinations -->

            <!-- Stat 2: Engineering Wanderlust (highlighted) -->
            <div class="stat-card highlighted" style="grid-column: span 2;">
                <div class="stat-title">Engineering SI-Travel</div>
                <p class="stat-desc">
                    Our team of travel experts and technologists work harmoniously to remove
                    the friction from exploration. We engineer itineraries that balance the thrill
                    of discovery with the comfort of a meticulously planned journey, ensuring
                    every detail is perfectly aligned with your desires.
                </p>
            </div>

            <!-- Stat 3: Happy Explorers -->
            <div class="stat-card">
                <div class="stat-icon">
                    <svg width="32" height="32" fill="none" stroke="var(--orange)" stroke-width="1.5" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="stat-number">50k+</div>
                <div class="stat-label">Happy Explorers</div>
            </div>
        </div>

    </div><!-- /container -->

    <!-- ===== MISSION SECTION (full-width) ===== -->
    <section style="background: var(--blue-dark); padding: 80px 24px; text-align:center; margin-top: 0;">
        <div style="max-width: 780px; margin: 0 auto;">
            <div style="margin-bottom:24px">
                <svg width="40" height="40" fill="none" stroke="rgba(255,255,255,.5)" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
            </div>
            <blockquote style="font-size:1.55rem; font-weight:700; color:#fff; line-height:1.5; margin-bottom:24px">
                "To inspire and equip the modern traveler with seamless, unforgettable
                journeys that connect them deeply to the world's diverse cultures and landscapes."
            </blockquote>
            <div style="width:48px; height:3px; background:var(--orange); margin: 0 auto; border-radius:2px;"></div>
        </div>
    </section>

    <!-- ===== PARTNERS ===== -->
    <div class="container">
        <div class="partners-section">
            <p class="partners-label">Trusted by Industry Leaders</p>
            <div class="partners-row">
                <div class="partner-item">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07C9.36 17.4 7.24 15.28 5.58 12.87A19.73 19.73 0 0 1 2.52 4.25 2 2 0 0 1 4.51 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    AeroGlobal
                </div>
                <div class="partner-item">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                    StayLuxe
                </div>
                <div class="partner-item">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="m3 9 9 4 9-4"/></svg>
                    ExpressRail
                </div>
                <div class="partner-item">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    SecureTrip
                </div>
            </div>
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
