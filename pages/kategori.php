<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

include '../includes/config.php';

$id_pengguna = $_SESSION['id_pengguna'];

$query_kategori = "SELECT * FROM kategori WHERE id_pengguna = '$id_pengguna' ORDER BY jenis DESC, nama_kategori ASC";
$result_kategori = mysqli_query($conn, $query_kategori);

$page_title = "Kategori";
$current_page = "kategori";

$palette_default = [
    'Makanan' => '#EE8B97',
    'Transportasi' => '#A9D1DF',
    'Gaji' => '#C5E37A',
    'Lain-lain' => '#F7EAA2',
    'Hiburan' => '#B2A9DF'
];

include '../includes/header.php';
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold m-0" style="color: #000000; font-size: 26px;">Kategori</h3>
            <small class="text-muted" style="font-size: 14px;">Kelola label transaksi kamu</small>
        </div>
        <a href="tambah_kategori.php" class="btn btn-tambah shadow-sm" style="border: 1.5px solid #B5D464; background-color: #C8E777; color: #000000; font-weight: 600; border-radius: 12px; padding: 10px 20px;">+ Tambah</a>
    </div>

    <div class="card p-4 shadow-sm" style="background: #FFFFFF; border: 1px solid #ECEAE7; border-radius: 24px;">
        <div class="row row-cols-1 row-cols-md-2 g-3">

            <?php if (mysqli_num_rows($result_kategori) == 0): ?>
                <div class="col-12 text-center text-muted py-5" style="font-size: 14px;">
                    Belum ada data kategori yang tersedia.
                </div>
            <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($result_kategori)): ?>
                    <?php
                    $nama_kat = isset($row['nama_kategori']) ? $row['nama_kategori'] : '';
                    $warna_db = isset($row['warna']) ? $row['warna'] : '';

                    if (empty($warna_db) || strpos($warna_db, '#') !== 0) {
                        $warna_fix = isset($palette_default[$nama_kat]) ? $palette_default[$nama_kat] : '#ECEAE7';
                    } else {
                        $warna_fix = $warna_db;
                    }
                    ?>
                    <div class="col">
                        <div class="d-flex align-items-center justify-content-between p-3 shadow-sm card-item-kategori">
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 42px; height: 42px; background-color: <?= $warna_fix; ?>; border-radius: 50%; border: 1px solid rgba(0,0,0,0.05); flex-shrink: 0;"></div>
                                <div>
                                    <h6 class="fw-bold m-0" style="color: #000000; font-size: 15px;"><?= htmlspecialchars($nama_kat); ?></h6>
                                    <small class="text-muted" style="font-size: 13px; font-weight: 500;"><?= $row['jenis']; ?></small>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="edit_kategori.php?id=<?= $row['id_kategori']; ?>" class="btn-box-action shadow-sm">
                                    <img src="../assets/edit.svg" alt="Edit" style="width: 14px; height: 14px; object-fit: contain;">
                                </a>
                                <a href="hapus.php?type=kategori&id=<?= $row['id_kategori']; ?>" class="btn-box-action shadow-sm btn-box-delete" onclick="return confirm('Apakah kamu yakin ingin menghapus kategori ini?')">
                                    <img src="../assets/sampah.svg" alt="Hapus" style="width: 14px; height: 14px; object-fit: contain;">
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>

        </div>
    </div>
</div>

<style>
    .card-item-kategori {
        background-color: #ffffff;
        border: 1px solid #ECEAE7;
        border-radius: 16px;
        min-height: 80px;
    }

    .btn-box-action {
        background-color: #FFFFFF;
        border: 1px solid #ECEAE7;
        border-radius: 8px;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        text-decoration: none;
    }

    .btn-box-action:hover {
        background-color: #FFFFFF;
        border-color: #000000;
    }

    .btn-box-delete:hover {
        border-color: #E24444;
    }
</style>

<?php
include '../includes/footer.php';
?>