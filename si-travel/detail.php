<?php
// ============================================================
//  detail.php — Detail Paket & Form Pemesanan
// ============================================================
session_start();
require_once 'config.php';
if (empty($_SESSION['id_user']) ) {
    header('Location: login.php');
    exit;
}

$id_paket = (int)($_GET['id'] ?? 0);
if ($id_paket <= 0) {
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM paket_wisata WHERE id_paket = ?");
$stmt->bind_param('i', $id_paket);
$stmt->execute();
$paket = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$paket) {
    header('Location: index.php');
    exit;
}

// Hitung fasilitas dari field (pisah koma)
$fasilitas_list = array_map('trim', explode(',', $paket['fasilitas']));

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap     = trim($_POST['nama_lengkap'] ?? '');
    $no_telp          = trim($_POST['no_telp'] ?? '');
    $no_ktp           = trim($_POST['no_ktp'] ?? '');
    $no_paspor        = trim($_POST['no_paspor'] ?? '');
    $tgl_berangkat    = $_POST['tgl_berangkat'] ?? '';
    $tgl_kembali      = $_POST['tgl_kembali'] ?? '';
    $jumlah_dewasa    = (int)($_POST['jumlah_dewasa'] ?? 1);

    // Validasi minimal (HTML5 required juga membantu)
    if ($nama_lengkap && $no_telp && $no_ktp && $no_paspor && $tgl_berangkat && $tgl_kembali && $jumlah_dewasa >= 1) {
        // Generate kode referensi unik
        do {
            $kode_ref = generateKodeRef();
            $cek = $conn->query("SELECT id_pesanan FROM pesanan WHERE kode_referensi = '$kode_ref'");
        } while ($cek->num_rows > 0);

        $id_user = $_SESSION['id_user'];

        // Simpan ke tabel pesanan
        $stmt = $conn->prepare(
            "INSERT INTO pesanan (kode_referensi, id_user, id_paket, tanggal_berangkat, tanggal_kembali, jumlah_dewasa, status_pesanan)
             VALUES (?, ?, ?, ?, ?, ?, 'pending')"
        );
        $stmt->bind_param('siissi', $kode_ref, $id_user, $id_paket, $tgl_berangkat, $tgl_kembali, $jumlah_dewasa);

        if ($stmt->execute()) {
            $id_pesanan = $conn->insert_id;
            $stmt->close();

            // Simpan ke tabel detail_penumpang
            $stmt2 = $conn->prepare(
                "INSERT INTO detail_penumpang (id_pesanan, nama_lengkap, no_telp, no_ktp, no_paspor)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt2->bind_param('issss', $id_pesanan, $nama_lengkap, $no_telp, $no_ktp, $no_paspor);
            $stmt2->execute();
            $stmt2->close();

            // Redirect ke halaman checkout (My Orders)
            header('Location: myorders.php?pesanan=' . $id_pesanan);
            exit;
        } else {
            $error = 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.';
            $stmt->close();
        }
    } else {
        $error = 'Semua field wajib diisi dengan benar.';
    }
}

// Tanggal minimum = hari ini
$today = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($paket['nama_paket']) ?> — SI-Travel</title>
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
<main>
    <div class="container">

        <!-- Breadcrumb -->
        <div class="page-header">
            <p class="text-sm text-muted">
                <a href="index.php" class="text-blue">Vacation</a> &rsaquo;
                <?= htmlspecialchars($paket['nama_paket']) ?>
            </p>
        </div>

        <!-- Error Alert -->
        <?php if ($error !== ''): ?>
        <div class="container" style="padding-top:12px">
            <div class="alert alert-error">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
                <?= htmlspecialchars($error) ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- 2-Column Layout -->
        <div class="detail-layout">

            <!-- ===== KIRI: Info Paket ===== -->
            <div>
                <div class="detail-card">
                    <!-- Cover Image -->
                    <div class="detail-cover">
                        <img
                            src="assets/img/covers/<?= htmlspecialchars($paket['gambar_cover']) ?>"
                            alt="<?= htmlspecialchars($paket['nama_paket']) ?>"
                            onerror="this.src='https://placehold.co/800x320/1a3fa8/ffffff?text=<?= urlencode($paket['nama_paket']) ?>'"
                        >
                        <span class="badge-bestseller">Best Seller</span>
                    </div>

                    <!-- Info -->
                    <div class="detail-info">
                        <h2><?= htmlspecialchars($paket['nama_paket']) ?></h2>
                        <div class="detail-loc">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <?= htmlspecialchars($paket['lokasi']) ?>
                            <span style="margin-left:10px; display:flex; align-items:center; gap:4px;">
                                <svg width="13" height="13" fill="#f59e0b" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <strong><?= number_format($paket['rating'], 1) ?></strong>
                            </span>
                        </div>

                        <p class="detail-desc"><?= htmlspecialchars($paket['deskripsi']) ?></p>

                        <div class="detail-facilities">
                            <h4>Fasilitas Termasuk</h4>
                            <div class="facility-list">
                                <?php foreach ($fasilitas_list as $f): ?>
                                    <span class="facility-tag"><?= htmlspecialchars($f) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===== KANAN: Form Pemesanan ===== -->
            <div>
                <div class="booking-form-card">
                    <h3>
                        Booking — <?= formatHarga($paket['harga_awal']) ?> /orang
                    </h3>

                    <form method="POST" action="detail.php?id=<?= $id_paket ?>">

                        <!-- Tanggal -->
                        <div class="dates-row">
                            <div class="form-group">
                                <label class="form-label" for="tgl_berangkat">Tanggal Berangkat</label>
                                <input
                                    type="date"
                                    id="tgl_berangkat"
                                    name="tgl_berangkat"
                                    class="form-control"
                                    min="<?= $today ?>"
                                    value="<?= htmlspecialchars($_POST['tgl_berangkat'] ?? '') ?>"
                                    required
                                >
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="tgl_kembali">Tanggal Kembali</label>
                                <input
                                    type="date"
                                    id="tgl_kembali"
                                    name="tgl_kembali"
                                    class="form-control"
                                    min="<?= $today ?>"
                                    value="<?= htmlspecialchars($_POST['tgl_kembali'] ?? '') ?>"
                                    required
                                >
                            </div>
                        </div>

                        <!-- Jumlah Dewasa -->
                        <div class="form-group">
                            <label class="form-label" for="jumlah_dewasa">Jumlah Dewasa</label>
                            <input
                                type="number"
                                id="jumlah_dewasa"
                                name="jumlah_dewasa"
                                class="form-control"
                                min="1"
                                max="10"
                                value="<?= htmlspecialchars($_POST['jumlah_dewasa'] ?? '1') ?>"
                                required
                            >
                        </div>

                        <hr style="border:none; border-top:1px solid var(--border); margin: 4px 0 20px;">
                        <p class="form-label" style="margin-bottom:16px; font-size:.95rem; color:var(--text-dark);">Data Penumpang Utama</p>

                        <!-- Nama Lengkap -->
                        <div class="form-group">
                            <label class="form-label" for="nama_lengkap">Nama Lengkap (sesuai Paspor/KTP)</label>
                            <input
                                type="text"
                                id="nama_lengkap"
                                name="nama_lengkap"
                                class="form-control"
                                placeholder="John Doe"
                                value="<?= htmlspecialchars($_POST['nama_lengkap'] ?? '') ?>"
                                required
                            >
                        </div>

                        <!-- No. Telepon -->
                        <div class="form-group">
                            <label class="form-label" for="no_telp">No. Telepon</label>
                            <input
                                type="tel"
                                id="no_telp"
                                name="no_telp"
                                class="form-control"
                                placeholder="+62 812 3456 7890"
                                value="<?= htmlspecialchars($_POST['no_telp'] ?? '') ?>"
                                required
                            >
                        </div>

                        <!-- No. KTP -->
                        <div class="form-group">
                            <label class="form-label" for="no_ktp">No. KTP</label>
                            <input
                                type="text"
                                id="no_ktp"
                                name="no_ktp"
                                class="form-control"
                                placeholder="3201XXXXXXXXXXXX"
                                maxlength="16"
                                value="<?= htmlspecialchars($_POST['no_ktp'] ?? '') ?>"
                                required
                            >
                        </div>

                        <!-- No. Paspor -->
                        <div class="form-group">
                            <label class="form-label" for="no_paspor">No. Paspor</label>
                            <input
                                type="text"
                                id="no_paspor"
                                name="no_paspor"
                                class="form-control"
                                placeholder="A1234567"
                                value="<?= htmlspecialchars($_POST['no_paspor'] ?? '') ?>"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-orange btn-lg">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            Book Now
                        </button>

                        <p class="text-sm text-muted text-center mt-2">
                            Dengan melanjutkan, kamu menyetujui syarat &amp; ketentuan kami.
                        </p>
                    </form>
                </div>
            </div>

        </div><!-- /detail-layout -->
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
