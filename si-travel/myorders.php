<?php
// ============================================================
//  myorders.php — My Orders / Checkout
// ============================================================
session_start();
require_once 'config.php';
if (empty($_SESSION['id_user']) ) {
    header('Location: login.php');
    exit;
}

$id_user = $_SESSION['id_user'];

// Jika ada ?pesanan= dari proses booking, tampilkan pesanan itu
// Jika tidak, tampilkan pesanan terakhir user yang masih pending
$id_pesanan = (int)($_GET['pesanan'] ?? 0);

if ($id_pesanan > 0) {
    // Pastikan pesanan ini milik user yang login
    $stmt = $conn->prepare(
        "SELECT p.*, pw.nama_paket, pw.lokasi, pw.harga_awal, pw.gambar_cover,
                dp.nama_lengkap, dp.no_telp, dp.no_ktp, dp.no_paspor
         FROM pesanan p
         JOIN paket_wisata pw ON p.id_paket = pw.id_paket
         LEFT JOIN detail_penumpang dp ON dp.id_pesanan = p.id_pesanan
         WHERE p.id_pesanan = ? AND p.id_user = ?"
    );
    $stmt->bind_param('ii', $id_pesanan, $id_user);
    $stmt->execute();
    $pesanan = $stmt->get_result()->fetch_assoc();
    $stmt->close();
} else {
    // Tampilkan pesanan pending terakhir milik user
    $stmt = $conn->prepare(
        "SELECT p.*, pw.nama_paket, pw.lokasi, pw.harga_awal, pw.gambar_cover,
                dp.nama_lengkap, dp.no_telp, dp.no_ktp, dp.no_paspor
         FROM pesanan p
         JOIN paket_wisata pw ON p.id_paket = pw.id_paket
         LEFT JOIN detail_penumpang dp ON dp.id_pesanan = p.id_pesanan
         WHERE p.id_user = ? AND p.status_pesanan = 'pending'
         ORDER BY p.id_pesanan DESC
         LIMIT 1"
    );
    $stmt->bind_param('i', $id_user);
    $stmt->execute();
    $pesanan = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// --- Hitung harga ---
$harga_per_orang = $pesanan ? (float)$pesanan['harga_awal'] : 0;
$jumlah_dewasa   = $pesanan ? (int)$pesanan['jumlah_dewasa'] : 1;
$subtotal        = $harga_per_orang * $jumlah_dewasa;
$pajak           = $subtotal * 0.05;  // 5% pajak
$diskon          = $subtotal * 0.03;  // 3% early bird
$total           = $subtotal + $pajak - $diskon;

$error = '';

// --- Proses pembayaran ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pesanan) {
    $metode = $_POST['metode_pembayaran'] ?? '';
    $valid_metode = ['QRIS', 'Mobile Banking'];

    if (!in_array($metode, $valid_metode)) {
        $error = 'Pilih metode pembayaran terlebih dahulu.';
    } else {
        // Cek sudah ada pembayaran untuk pesanan ini?
        $cek = $conn->query("SELECT id_pembayaran FROM pembayaran WHERE id_pesanan = " . $pesanan['id_pesanan']);
        if ($cek->num_rows > 0) {
            $error = 'Pesanan ini sudah pernah dibayar.';
        } else {
            // Simpan ke tabel pembayaran
            $stmt = $conn->prepare(
                "INSERT INTO pembayaran (id_pesanan, metode_pembayaran, total_tagihan, status_pembayaran)
                 VALUES (?, ?, ?, 'paid')"
            );
            $stmt->bind_param('isd', $pesanan['id_pesanan'], $metode, $total);

            if ($stmt->execute()) {
                $stmt->close();

                // Update status pesanan menjadi confirmed
                $conn->query("UPDATE pesanan SET status_pesanan = 'confirmed' WHERE id_pesanan = " . $pesanan['id_pesanan']);

                // Redirect ke halaman sukses
                header('Location: sukses.php?pesanan=' . $pesanan['id_pesanan']);
                exit;
            } else {
                $error = 'Gagal menyimpan pembayaran. Silakan coba lagi.';
                $stmt->close();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders — SI-Travel</title>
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
            <li><a href="about.php">About</a></li>
            <li><a href="myorders.php" class="active">My Orders</a></li>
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
        <div class="page-header">
            <h1>Secure Checkout</h1>
            <p>Review your adventure details and complete your booking.</p>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error" style="margin-top:16px">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!$pesanan): ?>
            <!-- Tidak ada pesanan -->
            <div style="text-align:center; padding: 80px 20px;">
                <svg width="64" height="64" fill="none" stroke="var(--text-muted)" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 16px"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2"/></svg>
                <h3 style="font-size:1.2rem; font-weight:700; color:var(--text-dark); margin-bottom:8px">Belum Ada Pesanan</h3>
                <p style="color:var(--text-muted); margin-bottom:24px">Kamu belum memiliki pesanan yang menunggu pembayaran.</p>
                <a href="index.php" class="btn btn-orange">Lihat Paket Wisata</a>
            </div>

        <?php else: ?>

        <div class="checkout-layout">

            <!-- ===== KIRI: Ringkasan Pesanan ===== -->
            <div>
                <!-- Package Summary -->
                <div class="checkout-card" style="margin-bottom:20px">
                    <div class="checkout-pkg">
                        <img
                            src="assets/img/covers/<?= htmlspecialchars($pesanan['gambar_cover']) ?>"
                            alt="<?= htmlspecialchars($pesanan['nama_paket']) ?>"
                            onerror="this.src='https://placehold.co/220x180/1a3fa8/ffffff?text=<?= urlencode($pesanan['nama_paket']) ?>'"
                        >
                        <div class="checkout-pkg-info">
                            <span class="badge-bestseller" style="position:relative; top:auto; left:auto; display:inline-block; margin-bottom:8px">Best Seller</span>
                            <h3><?= htmlspecialchars($pesanan['nama_paket']) ?></h3>
                            <div class="pkg-loc" style="margin-bottom:0">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <?= htmlspecialchars($pesanan['lokasi']) ?>
                            </div>

                            <div class="checkout-dates">
                                <div class="date-box">
                                    <div class="label">Departure</div>
                                    <div class="val"><?= date('M d, Y', strtotime($pesanan['tanggal_berangkat'])) ?></div>
                                </div>
                                <div class="date-box">
                                    <div class="label">Return</div>
                                    <div class="val"><?= date('M d, Y', strtotime($pesanan['tanggal_kembali'])) ?></div>
                                </div>
                            </div>

                            <div style="display:flex; align-items:center; gap:6px; margin-top:12px; font-size:.88rem; color:var(--text-muted)">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                <?= $jumlah_dewasa ?> Adult<?= $jumlah_dewasa > 1 ? 's' : '' ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Traveler Info -->
                <div class="checkout-card">
                    <div class="checkout-traveler">
                        <h3>Data Penumpang Utama</h3>
                        <div class="traveler-row">
                            <span>Nama Lengkap</span>
                            <span><?= htmlspecialchars($pesanan['nama_lengkap'] ?? '-') ?></span>
                        </div>
                        <div class="traveler-row">
                            <span>No. Telepon</span>
                            <span><?= htmlspecialchars($pesanan['no_telp'] ?? '-') ?></span>
                        </div>
                        <div class="traveler-row">
                            <span>No. KTP</span>
                            <span><?= htmlspecialchars($pesanan['no_ktp'] ?? '-') ?></span>
                        </div>
                        <div class="traveler-row">
                            <span>No. Paspor</span>
                            <span><?= htmlspecialchars($pesanan['no_paspor'] ?? '-') ?></span>
                        </div>
                        <p class="text-sm text-muted mt-2">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="vertical-align:middle;margin-right:4px"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
                            Kode Pesanan: <strong><?= htmlspecialchars($pesanan['kode_referensi']) ?></strong>
                        </p>
                    </div>
                </div>
            </div>

            <!-- ===== KANAN: Payment Panel ===== -->
            <div>
                <form method="POST" action="myorders.php?pesanan=<?= $pesanan['id_pesanan'] ?>">

                    <div class="payment-panel">

                        <!-- Payment Method -->
                        <h3>Payment Method</h3>

                        <label class="payment-option">
                            <input type="radio" name="metode_pembayaran" value="QRIS" required
                                <?= (($_POST['metode_pembayaran'] ?? '') === 'QRIS') ? 'checked' : '' ?>>
                            <div class="payment-option-label">
                                <div>
                                    <div class="pm-name">QRIS</div>
                                    <div class="pm-sub">Pay instantly with your mobile banking app</div>
                                </div>
                                <div class="pm-icon">
                                    <svg width="22" height="22" fill="none" stroke="var(--blue)" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h.01M14 17h3M17 14v3M20 17h.01M20 14h.01"/></svg>
                                </div>
                            </div>
                        </label>

                        <label class="payment-option">
                            <input type="radio" name="metode_pembayaran" value="Mobile Banking"
                                <?= (($_POST['metode_pembayaran'] ?? '') === 'Mobile Banking') ? 'checked' : '' ?>>
                            <div class="payment-option-label">
                                <div>
                                    <div class="pm-name">Mobile Banking (Virtual Account)</div>
                                    <div class="pm-sub">BCA, Mandiri, BNI, BRI</div>
                                </div>
                                <div class="pm-icon">
                                    <svg width="22" height="22" fill="none" stroke="var(--blue)" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18M7 15h.01M11 15h2"/></svg>
                                </div>
                            </div>
                        </label>

                        <!-- Price Details -->
                        <div class="price-details">
                            <h3>Price Details</h3>

                            <div class="price-row">
                                <span>Package (x<?= $jumlah_dewasa ?> Adult<?= $jumlah_dewasa > 1 ? 's' : '' ?>)</span>
                                <span><?= formatHarga($subtotal) ?></span>
                            </div>
                            <div class="price-row">
                                <span>Taxes &amp; Fees (5%)</span>
                                <span><?= formatHarga($pajak) ?></span>
                            </div>
                            <div class="price-row discount">
                                <span>Early Bird Discount (3%)</span>
                                <span>-<?= formatHarga($diskon) ?></span>
                            </div>
                            <div class="price-row total">
                                <span>Total</span>
                                <span><?= formatHarga($total) ?></span>
                            </div>
                        </div>

                        <!-- Pay Button -->
                        <button type="submit" class="pay-btn">
                            <svg width="18" height="18" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            Pay Now Securely
                        </button>
                        <p class="pay-note">By clicking 'Pay Now', you agree to our Terms of Service.</p>

                    </div>

                </form>
            </div>

        </div><!-- /checkout-layout -->
        <?php endif; ?>

    </div><!-- /container -->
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
