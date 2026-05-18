<?php
// ============================================================
//  sukses.php — Halaman Payment Successful
// ============================================================
session_start();
require_once 'config.php';
if (empty($_SESSION['id_user']) ) {
    header('Location: login.php');
    exit;
}

$id_user = $_SESSION['id_user'];
$id_pesanan = (int)($_GET['pesanan'] ?? 0);

// Ambil data pesanan + pembayaran
$stmt = $conn->prepare(
    "SELECT p.kode_referensi, p.tanggal_berangkat, p.tanggal_kembali,
            pw.nama_paket, pw.lokasi,
            pb.total_tagihan, pb.metode_pembayaran, pb.status_pembayaran
     FROM pesanan p
     JOIN paket_wisata pw ON p.id_paket = pw.id_paket
     LEFT JOIN pembayaran pb ON pb.id_pesanan = p.id_pesanan
     WHERE p.id_pesanan = ? AND p.id_user = ?"
);
$stmt->bind_param('ii', $id_pesanan, $id_user);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Kalau tidak ketemu, redirect ke index
if (!$data) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful — SI-Travel</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Prevent back-to-page abuse via browser back */
        body { background: linear-gradient(160deg, #edf2fb 0%, #e2eafc 100%); }
    </style>
</head>
<body>

<!-- Minimal Navbar -->
<nav class="navbar">
    <div class="nav-inner">
        <span class="nav-logo">SI-Travel</span>
        <div class="nav-right" style="margin-left:auto">
            <a href="logout.php" class="btn btn-primary btn-sm">
                <?= htmlspecialchars($_SESSION['username']) ?> &nbsp;↩
            </a>
        </div>
    </div>
</nav>

<!-- ====== SUCCESS CARD ====== -->
<div class="sukses-wrapper" style="background:transparent; padding-top:60px">
    <div class="sukses-card">
        <div class="sukses-top-bar"></div>

        <div class="sukses-body">
            <!-- Check Icon -->
            <div class="sukses-icon">
                <svg width="36" height="36" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>

            <h2>Payment Successful!</h2>
            <p>
                Your booking is confirmed. We've sent the details and
                your itinerary to your email.
            </p>

            <!-- Order Reference Box -->
            <div class="sukses-ref">
                <div>
                    <div class="ref-label">Order Reference</div>
                    <div class="ref-val">#<?= htmlspecialchars($data['kode_referensi']) ?></div>
                </div>
                <div>
                    <div class="amt-label">Amount</div>
                    <div class="amt-val"><?= formatHarga($data['total_tagihan']) ?></div>
                </div>
            </div>

            <!-- Extra details -->
            <div style="background:var(--bg); border-radius:var(--radius-sm); padding:14px 16px; margin-bottom:28px; text-align:left">
                <div style="display:flex; justify-content:space-between; font-size:.85rem; padding:4px 0; color:var(--text-body)">
                    <span>Paket</span>
                    <strong><?= htmlspecialchars($data['nama_paket']) ?></strong>
                </div>
                <div style="display:flex; justify-content:space-between; font-size:.85rem; padding:4px 0; color:var(--text-body)">
                    <span>Lokasi</span>
                    <strong><?= htmlspecialchars($data['lokasi']) ?></strong>
                </div>
                <div style="display:flex; justify-content:space-between; font-size:.85rem; padding:4px 0; color:var(--text-body)">
                    <span>Berangkat</span>
                    <strong><?= date('d M Y', strtotime($data['tanggal_berangkat'])) ?></strong>
                </div>
                <div style="display:flex; justify-content:space-between; font-size:.85rem; padding:4px 0; color:var(--text-body)">
                    <span>Kembali</span>
                    <strong><?= date('d M Y', strtotime($data['tanggal_kembali'])) ?></strong>
                </div>
                <div style="display:flex; justify-content:space-between; font-size:.85rem; padding:4px 0; color:var(--text-body)">
                    <span>Metode</span>
                    <strong><?= htmlspecialchars($data['metode_pembayaran']) ?></strong>
                </div>
            </div>

            <!-- Actions -->
            <div class="sukses-actions">
                <a href="index.php" class="btn btn-orange btn-lg">
                    <svg width="18" height="18" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    Back to Home
                </a>
                <a href="myorders.php" class="btn btn-outline btn-lg">
                    View Booking Details
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
