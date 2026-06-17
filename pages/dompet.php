<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

include '../includes/config.php';

$id_pengguna = $_SESSION['id_pengguna'];

$query_total = "SELECT SUM(saldo_saat_ini) AS total_saldo FROM sumber_dana WHERE id_pengguna = '$id_pengguna'";
$res_total = mysqli_query($conn, $query_total);
$data_total = mysqli_fetch_assoc($res_total);
$total_saldo = $data_total['total_saldo'] ? $data_total['total_saldo'] : 0;

$query_dompet = "SELECT * FROM sumber_dana WHERE id_pengguna = '$id_pengguna'";
$result_dompet = mysqli_query($conn, $query_dompet);

$page_title = "Dompet";
$current_page = "dompet";

include '../includes/header.php';
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold m-0" style="color: #000000; font-size: 26px;">Kelola Dompet</h3>
            <small class="text-muted" style="font-size: 14px;">Pantau dan atur seluruh saldo akun keuanganmu</small>
        </div>
        <a href="tambah_dompet.php" class="btn btn-tambah shadow-sm" style="border: 1.5px solid #B5D464; background-color: #C8E777; color: #000000; font-weight: 600; border-radius: 12px; padding: 10px 20px;">+ Tambah</a>
    </div>

    <div class="row mb-4">
        <div class="col-md-5">
            <div class="card p-4 shadow-sm" style="background: #FFFFFF; border: 1px solid #ECEAE7; border-radius: 20px;">
                <small class="text-muted d-block mb-1 fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Total Saldo Tersedia</small>
                <h2 class="m-0 fw-bold" style="color: #000000; font-size: 32px;">Rp <?= number_format($total_saldo, 0, ',', '.'); ?></h2>
            </div>
        </div>
    </div>

    <h5 class="fw-bold mb-3" style="color: #000000;">Daftar Dompet</h5>

    <div class="row g-3">
        <?php if (mysqli_num_rows($result_dompet) == 0): ?>
            <div class="col-12">
                <div class="text-center p-5 text-muted bg-white rounded-4 border" style="font-size: 14px;">Belum ada dompet yang terdaftar. Silakan tambah baru!</div>
            </div>
        <?php else: ?>
            <?php
            $bg_palettes = ['#B5DCEB', '#C8E777', '#FAEDA6', '#FFA9CB'];
            $text_palettes = ['#1A4A6B', '#495226', '#615216', '#8D2E2E'];
            $index = 0;

            while ($row = mysqli_fetch_assoc($result_dompet)):
                $bg_color = $bg_palettes[$index % 4];
                $text_color = $text_palettes[$index % 4];
                $index++;
            ?>
                <div class="col-md-4">
                    <div class="card-dompet shadow-sm position-relative p-4" style="background-color: <?= $bg_color; ?>; border: none; border-radius: 20px; min-height: 140px; transition: all 0.2s;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge rounded-pill bg-white px-3 py-1.5 fw-bold shadow-sm" style="color: <?= $text_color; ?>; font-size: 12px;"><?= htmlspecialchars($row['nama_sumber']); ?></span>
                            <div class="d-flex gap-2">
                                <a href="edit_dompet.php?id=<?= $row['id_sumber']; ?>" class="btn-dompet-action shadow-sm">
                                    <img src="../assets/edit.svg" alt="Edit" style="width: 12px; height: 12px; object-fit: contain;">
                                </a>
                                <a href="hapus.php?type=dompet&id=<?= $row['id_sumber']; ?>" class="btn-dompet-action shadow-sm" onclick="return confirm('Apakah kamu yakin ingin menghapus dompet ini?')">
                                    <img src="../assets/sampah.svg" alt="Hapus" style="width: 12px; height: 12px; object-fit: contain;">
                                </a>
                            </div>
                        </div>
                        <small class="d-block mb-1" style="color: <?= $text_color; ?>; opacity: 0.7; font-size: 13px; font-weight: 500;">Saldo</small>
                        <h4 class="fw-bold m-0" style="color: <?= $text_color; ?>; font-size: 22px;">Rp <?= number_format($row['saldo_saat_ini'], 0, ',', '.'); ?></h4>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>

<style>
    .btn-dompet-action {
        width: 28px;
        height: 28px;
        background-color: #FFFFFF;
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        text-decoration: none;
    }

    .btn-dompet-action:hover {
        transform: scale(1.1);
        border-color: #000000;
    }

    .card-dompet:hover {
        transform: translateY(-2px);
    }
</style>

<?php
include '../includes/footer.php';
?>