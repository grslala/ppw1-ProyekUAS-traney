<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

include '../includes/config.php';

$page_title = "Transaksi";
$current_page = "transaksi";

include '../includes/header.php';

$id_pengguna = $_SESSION['id_pengguna'];

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$periode_pilihan = isset($_GET['periode']) ? $_GET['periode'] : date('Y-m');

$list_bulan = [
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
];

$where_clauses = ["t.id_pengguna = '$id_pengguna'"];

if ($search !== '') {
    $where_clauses[] = "(t.deskripsi LIKE '%$search%' OR k.nama_kategori LIKE '%$search%')";
}

if ($periode_pilihan !== '') {
    $parts = explode('-', $periode_pilihan);
    $tahun_pilihan = $parts[0];
    $bulan_pilihan = (int)$parts[1];
    $where_clauses[] = "MONTH(t.tanggal_transaksi) = '$bulan_pilihan' AND YEAR(t.tanggal_transaksi) = '$tahun_pilihan'";
}

$where_str = implode(' AND ', $where_clauses);

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page > 1) ? ($page * $limit) - $limit : 0;

$query_hitung = "SELECT COUNT(*) AS total 
                 FROM transaksi t 
                 JOIN kategori k ON t.id_kategori = k.id_kategori 
                 WHERE $where_str";
$res_hitung = mysqli_query($conn, $query_hitung);
$data_hitung = mysqli_fetch_assoc($res_hitung);
$total_data = $data_hitung['total'];
$total_halaman = ceil($total_data / $limit);

// Query SQL untuk menarik k.warna secara penuh
$query = "SELECT t.*, k.nama_kategori, k.jenis, k.warna, s.nama_sumber 
          FROM transaksi t 
          JOIN kategori k ON t.id_kategori = k.id_kategori 
          JOIN sumber_dana s ON t.id_sumber = s.id_sumber 
          WHERE $where_str 
          ORDER BY t.tanggal_transaksi DESC 
          LIMIT $start, $limit";
$result = mysqli_query($conn, $query);

// Query tambahan untuk menghitung total pemasukan & pengeluaran di card atas secara dinamis
$query_box = "SELECT 
                SUM(CASE WHEN k.jenis = 'Pemasukan' THEN t.nominal ELSE 0 END) AS total_masuk,
                SUM(CASE WHEN k.jenis = 'Pengeluaran' THEN t.nominal ELSE 0 END) AS total_keluar
              FROM transaksi t
              JOIN kategori k ON t.id_kategori = k.id_kategori
              WHERE t.id_pengguna = '$id_pengguna' 
              AND MONTH(t.tanggal_transaksi) = '$bulan_pilihan' 
              AND YEAR(t.tanggal_transaksi) = '$tahun_pilihan'";
$res_box = mysqli_query($conn, $query_box);
$data_box = mysqli_fetch_assoc($res_box);
$total_masuk = $data_box['total_masuk'] ? $data_box['total_masuk'] : 0;
$total_keluar = $data_box['total_keluar'] ? $data_box['total_keluar'] : 0;

$display_start = $total_data == 0 ? 0 : $start + 1;
$display_end = min($start + $limit, $total_data);

$text_periode_transaksi = $list_bulan[(int)$bulan_pilihan] . ' ' . $tahun_pilihan;

$palette_default = [
    'Makanan' => '#FFA9CB', 
    'Transportasi' => '#B5DCEB', 
    'Lain-lain' => '#FAEDA6', 
    'Hiburan' => '#D2B3D6',
    'Gaji' => '#C8E777',
    'Uang Bulanan' => '#C8E777'
];
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold m-0" style="color: #000000; font-size: 26px;">Transaksi</h3>
            <small class="text-muted" style="font-size: 14px;">Riwayat semua transaksi</small>
        </div>
        <a href="tambah_transaksi.php" class="btn btn-tambah shadow-sm" style="border: 1.5px solid #B5D464; background-color: #C8E777; color: #000000; font-weight: 600; border-radius: 12px; padding: 10px 20px;">+ Tambah</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6">
            <div class="p-4 shadow-sm" style="background: #FFFFFF; border: 1px solid #ECEAE7; border-radius: 16px;">
                <small class="text-muted d-block mb-1" style="font-size: 14px;">Pemasukan</small>
                <h4 class="m-0 fw-bold" style="color: #495226; font-size: 24px;">Rp <?= number_format($total_masuk, 0, ',', '.'); ?></h4>
            </div>
        </div>
        <div class="col-6">
            <div class="p-4 shadow-sm" style="background: #FFFFFF; border: 1px solid #ECEAE7; border-radius: 16px;">
                <small class="text-muted d-block mb-1" style="font-size: 14px;">Pengeluaran</small>
                <h4 class="m-0 fw-bold" style="color: #8D2E2E; font-size: 24px;">Rp <?= number_format($total_keluar, 0, ',', '.'); ?></h4>
            </div>
        </div>
    </div>

    <div class="card p-4 shadow-sm" style="background: #FFFFFF; border: 1px solid #ECEAE7; border-radius: 24px;">
        
        <form method="GET" action="" class="d-flex flex-column flex-md-row gap-3 mb-4 align-items-center">
            <div class="flex-grow-1 w-100">
                <div class="d-flex align-items-center bg-white px-3 shadow-sm" style="border: 1px solid #ECEAE7; border-radius: 16px; height: 46px;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 18px; height: 18px; color: #000000; flex-shrink: 0;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.603 10.602Z" />
                    </svg>
                    <input type="text" name="search" value="<?= htmlspecialchars($search); ?>" placeholder="Cari Transaksi..." style="border: none; background: transparent; outline: none; font-size: 14px; width: 100%; padding-left: 12px; color: #000000;">
                </div>
            </div>
            <div class="w-100" style="max-width: 220px; flex-shrink: 0;">
                <div class="position-relative d-flex align-items-center justify-content-between bg-white px-3 shadow-sm" style="border: 1px solid #ECEAE7; border-radius: 16px; height: 46px; width: 100%; cursor: pointer;">
                    <div class="d-flex align-items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 15px; height: 15px; color: #000000;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                        <span style="font-size: 14px; font-weight: 700; color: #000000;"><?= $text_periode_transaksi; ?></span>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" style="width: 12px; height: 12px; color: #000000;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                    <input type="month" name="periode" value="<?= $periode_pilihan; ?>" onchange="this.form.submit()" onclick="this.showPicker()" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;">
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle m-0" style="border-color: #ECEAE7;">
                <thead>
                    <tr style="color: #000000; font-size: 14px;">
                        <th style="padding: 12px 8px;">Tgl</th>
                        <th style="padding: 12px 8px;">Deskripsi</th>
                        <th style="padding: 12px 8px;">Kategori</th>
                        <th style="padding: 12px 8px;">Dompet</th>
                        <th style="padding: 12px 8px;">Nominal</th>
                        <th style="padding: 12px 8px; text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) == 0): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5" style="font-size: 14px;">Belum ada data transaksi yang sesuai.</td>
                        </tr>
                    <?php else: ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <?php
                            if ($row['jenis'] == 'Pemasukan') {
                                $text_color = '#495226';
                                $sign = '+';
                            } else {
                                $text_color = '#8D2E2E';
                                $sign = '-';
                            }

                            $nama_kat = isset($row['nama_kategori']) ? $row['nama_kategori'] : '';
                            $warna_badge = isset($row['warna']) ? $row['warna'] : '';
                            
                            if (empty($warna_badge) || strpos($warna_badge, '#') !== 0) {
                                $warna_badge = isset($palette_default[$nama_kat]) ? $palette_default[$nama_kat] : '#ECEAE7';
                            }
                        ?>
                        <tr style="font-size: 14px; color: #000000;">
                            <td style="color: #000000; font-weight: 500;"><?= date('d M', strtotime($row['tanggal_transaksi'])); ?></td>
                            <td style="font-weight: 700; color: #000000;"><?= $row['deskripsi']; ?></td>
                            <td>
                                <span class="badge rounded-pill px-3 py-1.5 fw-bold shadow-sm" style="font-size: 11px; background-color: <?= $warna_badge; ?>; color: #000000;">
                                    <?= $nama_kat; ?>
                                </span>
                            </td>
                            <td style="color: #4A4A4A; font-weight: 500;"><?= $row['nama_sumber']; ?></td>
                            <td class="fw-bold" style="color: <?= $text_color; ?>; font-size: 14px;">
                                <?= $sign; ?>Rp <?= number_format($row['nominal'], 0, ',', '.'); ?>
                            </td>
                            <td>
                                <div class="d-flex gap-1 justify-content-end">
                                    <a href="edit_transaksi.php?id=<?= $row['id_transaksi']; ?>" class="btn btn-action shadow-sm">
                                        <img src="../assets/edit.svg" alt="Edit" style="width: 16px; height: 16px; object-fit: contain;">
                                    </a>
                                    <a href="hapus.php?type=transaksi&id=<?= $row['id_transaksi']; ?>" class="btn btn-action shadow-sm" onclick="return confirm('Apakah kamu yakin ingin menghapus transaksi ini?')">
                                        <img src="../assets/sampah.svg" alt="Hapus" style="width: 16px; height: 16px; object-fit: contain;">
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <small class="text-muted" style="font-size: 13px; font-weight: 500;">
                Menampilkan <?= $display_start; ?>-<?= $display_end; ?> transaksi dari <?= $total_data; ?> transaksi
            </small>

            <?php if ($total_halaman > 1): ?>
                <nav>
                    <ul class="pagination gap-1 m-0">
                        <li class="page-item <?= $page <= 1 ? 'disabled' : ''; ?>">
                            <a class="page-link page-link-custom" href="?search=<?= urlencode($search); ?>&periode=<?= $periode_pilihan; ?>&page=<?= $page - 1; ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 14px; height: 14px;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                                </svg>
                            </a>
                        </li>
                        
                        <?php for($i = 1; $i <= $total_halaman; $i++): ?>
                            <li class="page-item <?= $page == $i ? 'active' : ''; ?>">
                                <a class="page-link page-link-custom" href="?search=<?= urlencode($search); ?>&periode=<?= $periode_pilihan; ?>&page=<?= $i; ?>"><?= $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <li class="page-item <?= $page >= $total_halaman ? 'disabled' : ''; ?>">
                            <a class="page-link page-link-custom" href="?search=<?= urlencode($search); ?>&periode=<?= $periode_pilihan; ?>&page=<?= $page + 1; ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 14px; height: 14px;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                </svg>
                            </a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>

    </div>
</div>

<style>
    .btn-action {
        background-color: #FFFFFF;
        border: 1px solid #ECEAE7;
        border-radius: 8px;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        transition: all 0.2s;
    }
    .btn-action:hover {
        background-color: #FCF7F4;
        border-color: #000000;
    }
    .page-link-custom {
        width: 36px;
        height: 36px;
        display: flex !important;
        align-items: center;
        justify-content: center;
        background-color: #FFFFFF !important;
        border: 1px solid #ECEAE7 !important;
        color: #000000 !important;
        border-radius: 8px !important;
        padding: 0 !important;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.2s;
    }
    .page-link-custom:hover {
        background-color: #FCF7F4 !important;
        color: #000000 !important;
        border-color: #FFA9CB !important;
    }
    .page-item.active .page-link-custom {
        background-color: #FFA9CB !important;
        border-color: #FFA9CB !important;
        color: #8D2E2E !important;
    }
    .page-item.disabled .page-link-custom {
        opacity: 0.4;
        cursor: not-allowed;
    }
</style>

<?php 
include '../includes/footer.php'; 
?>