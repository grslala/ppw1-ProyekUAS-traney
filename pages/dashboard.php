<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

include '../includes/config.php';

$page_title = "Dashboard";
$current_page = "dashboard";
$id_pengguna = $_SESSION['id_pengguna'];

$periode = isset($_GET['periode']) ? $_GET['periode'] : date('Y-m');
$parts = explode('-', $periode);
$tahun_pilihan = $parts[0];
$bulan_pilihan = (int)$parts[1];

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

$query_chart = "SELECT k.nama_kategori, k.warna, SUM(t.nominal) AS total_nominal
                FROM transaksi t
                JOIN kategori k ON t.id_kategori = k.id_kategori
                WHERE t.id_pengguna = '$id_pengguna' 
                AND k.jenis = 'Pengeluaran'
                AND MONTH(t.tanggal_transaksi) = '$bulan_pilihan' 
                AND YEAR(t.tanggal_transaksi) = '$tahun_pilihan'
                GROUP BY k.id_kategori";
$res_chart = mysqli_query($conn, $query_chart);

$chart_labels = [];
$chart_data = [];
$chart_colors = [];
$list_kategori_box = [];

$palette_default = [
    'Makanan' => '#FFA9CB',
    'Transportasi' => '#B5DCEB',
    'Lain-lain' => '#FAEDA6',
    'Hiburan' => '#D2B3D6',
    'Gaji' => '#C8E777',
    'Uang Bulanan' => '#C8E777'
];

while ($row_c = mysqli_fetch_assoc($res_chart)) {
    $nama_kat = $row_c['nama_kategori'];
    $chart_labels[] = $nama_kat;
    $chart_data[] = (int)$row_c['total_nominal'];

    $bg_c = isset($row_c['warna']) ? $row_c['warna'] : '';
    if (empty($bg_c) || strpos($bg_c, '#') !== 0) {
        $bg_c = isset($palette_default[$nama_kat]) ? $palette_default[$nama_kat] : '#ECEAE7';
    }

    $chart_colors[] = $bg_c;

    $list_kategori_box[] = [
        'nama' => $nama_kat,
        'nominal' => $row_c['total_nominal'],
        'bg' => $bg_c
    ];
}

$query_transaksi = "SELECT t.*, k.nama_kategori, k.jenis, k.warna, s.nama_sumber 
                    FROM transaksi t 
                    JOIN kategori k ON t.id_kategori = k.id_kategori 
                    JOIN sumber_dana s ON t.id_sumber = s.id_sumber 
                    WHERE t.id_pengguna = '$id_pengguna'
                    AND MONTH(t.tanggal_transaksi) = '$bulan_pilihan' 
                    AND YEAR(t.tanggal_transaksi) = '$tahun_pilihan'
                    ORDER BY t.tanggal_transaksi DESC LIMIT 4";
$result_transaksi = mysqli_query($conn, $query_transaksi);

$list_bulan = [
    1 => 'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember'
];
$text_periode = $list_bulan[(int)$bulan_pilihan] . ' ' . $tahun_pilihan;

include '../includes/header.php';
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold m-0" style="color: #000000; font-size: 26px;">Dashboard</h3>
            <form method="GET" action="" class="mt-1 position-relative d-inline-flex align-items-center gap-1" style="cursor: pointer;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 14px; height: 14px; color: #7F7F7F;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
                <span style="font-size: 14px; font-weight: 600; color: #7F7F7F;"><?= $text_periode; ?></span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" style="width: 11px; height: 11px; color: #7F7F7F; margin-left: 2px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
                <input type="month" name="periode" value="<?= $periode; ?>" onchange="this.form.submit()" onclick="this.showPicker()" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;">
            </form>
        </div>
        <a href="tambah_transaksi.php" class="btn btn-tambah shadow-sm" style="border: 1.5px solid #B5D464; background-color: #C8E777; color: #000000; font-weight: 600; border-radius: 12px; padding: 10px 20px;">+ Tambah</a>
    </div>

    <div class="row">
        <div class="col-lg-5 mb-4">
            <div class="card p-4 mb-4" style="background: #FFFFFF; border: 1px solid #ECEAE7; border-radius: 16px;">
                <h6 class="fw-bold mb-3" style="color: #4A4A4A;">Analisis Pengeluaran</h6>
                <div class="d-flex justify-content-center align-items-center" style="height: 200px;">
                    <?php if (empty($chart_data)): ?>
                        <small class="text-muted">Tidak ada data pengeluaran</small>
                    <?php else: ?>
                        <canvas id="traneyChart" style="max-width: 190px; max-height: 190px;"></canvas>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (empty($list_kategori_box)): ?>
                <div class="text-center p-3 text-muted small bg-white rounded-3 border">Belum ada rincian kategori bulan ini.</div>
            <?php else: ?>
                <?php foreach ($list_kategori_box as $box): ?>
                    <div class="card-custom shadow-sm mb-2" style="background-color: <?= $box['bg']; ?>; border: none; padding: 12px 16px; border-radius: 12px;">
                        <small class="fw-bold" style="color: #000000; opacity: 0.65;"><?= $box['nama']; ?></small>
                        <h4 class="fw-bold m-0" style="color: #000000;">Rp <?= number_format($box['nominal'], 0, ',', '.'); ?></h4>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="col-lg-7 mb-4">
            <div class="row g-3 mb-4">
                <div class="col-6">
                    <div class="box-summary shadow-sm">
                        <small class="text-muted d-block mb-1">Pemasukan bulan ini</small>
                        <h4 class="m-0 text-pemasukan">Rp <?= number_format($total_masuk, 0, ',', '.'); ?></h4>
                    </div>
                </div>
                <div class="col-6">
                    <div class="box-summary shadow-sm">
                        <small class="text-muted d-block mb-1">Pengeluaran bulan ini</small>
                        <h4 class="m-0 text-pengeluaran">Rp <?= number_format($total_keluar, 0, ',', '.'); ?></h4>
                    </div>
                </div>
            </div>

            <div class="card p-4 shadow-sm mb-4" style="background: #FFFFFF; border: 1px solid #ECEAE7; border-radius: 16px;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold m-0" style="color: #000000;">Transaksi Terbaru</h5>
                    <a href="transaksi.php" class="text-decoration-none small fw-bold" style="color: #495226;">Lihat Semua →</a>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle m-0">
                        <thead>
                            <tr>
                                <th>Deskripsi</th>
                                <th>Kategori</th>
                                <th style="text-align: right;">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result_transaksi) == 0): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted small py-4">Tidak ada riwayat transaksi pada bulan ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php
                                while ($row = mysqli_fetch_assoc($result_transaksi)) {
                                    if ($row['jenis'] == 'Pemasukan') {
                                        $color_hex = '#495226';
                                        $sign = '+';
                                    } else {
                                        $color_hex = '#8D2E2E';
                                        $sign = '-';
                                    }

                                    $t_kat = isset($row['nama_kategori']) ? $row['nama_kategori'] : '';
                                    $w_badge = isset($row['warna']) ? $row['warna'] : '';
                                    if (empty($w_badge) || strpos($w_badge, '#') !== 0) {
                                        $w_badge = isset($palette_default[$t_kat]) ? $palette_default[$t_kat] : '#ECEAE7';
                                    }
                                ?>
                                    <tr>
                                        <td>
                                            <p class="m-0 fw-bold" style="color: #000000; font-size: 14px;"><?= $row['deskripsi']; ?></p>
                                            <small class="text-muted" style="font-size: 12px;"><?= date('d M', strtotime($row['tanggal_transaksi'])); ?> • <?= $row['nama_sumber']; ?></small>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill px-3 py-1.5 fw-bold shadow-sm" style="font-size: 11px; background-color: <?= $w_badge; ?>; color: #000000;">
                                                <?= $t_kat; ?>
                                            </span>
                                        </td>
                                        <td class="fw-bold" style="text-align: right; font-size: 15px; color: <?= $color_hex; ?>;">
                                            <?= $sign; ?>Rp <?= number_format($row['nominal'], 0, ',', '.'); ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($chart_data)): ?>
    <script>
        const ctx = document.getElementById('traneyChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($chart_labels); ?>,
                datasets: [{
                    data: <?= json_encode($chart_data); ?>,
                    backgroundColor: <?= json_encode($chart_colors); ?>,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            font: {
                                size: 11,
                                family: 'Plus Jakarta Sans'
                            },
                            color: '#4A4A4A'
                        }
                    }
                },
                cutout: '72%'
            }
        });
    </script>
<?php endif; ?>

<?php
include '../includes/footer.php';
?>