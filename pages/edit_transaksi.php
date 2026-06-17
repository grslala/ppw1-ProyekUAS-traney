<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

include '../includes/config.php';

$id_pengguna = $_SESSION['id_pengguna'];
$error = '';

if (!isset($_GET['id'])) {
    header("Location: transaksi.php");
    exit;
}

$id_transaksi = mysqli_real_escape_string($conn, $_GET['id']);

$query_select = "SELECT t.*, k.jenis 
                 FROM transaksi t 
                 JOIN kategori k ON t.id_kategori = k.id_kategori 
                 WHERE t.id_transaksi = '$id_transaksi' AND t.id_pengguna = '$id_pengguna'";
$res_select = mysqli_query($conn, $query_select);

if (mysqli_num_rows($res_select) == 0) {
    header("Location: transaksi.php");
    exit;
}

$data_transaksi = mysqli_fetch_assoc($res_select);
$jenis_aktif = $data_transaksi['jenis'];
$tanggal_formatted = date('Y-m-d', strtotime($data_transaksi['tanggal_transaksi']));

if (isset($_POST['submit'])) {
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal_transaksi']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $id_kategori = mysqli_real_escape_string($conn, $_POST['id_kategori']);
    $id_sumber = mysqli_real_escape_string($conn, $_POST['id_sumber']);
    $nominal = mysqli_real_escape_string($conn, $_POST['nominal']);

    $query_update = "UPDATE transaksi SET 
                        id_kategori = '$id_kategori', 
                        id_sumber = '$id_sumber', 
                        nominal = '$nominal', 
                        deskripsi = '$deskripsi', 
                        tanggal_transaksi = '$tanggal' 
                     WHERE id_transaksi = '$id_transaksi' AND id_pengguna = '$id_pengguna'";

    if (mysqli_query($conn, $query_update)) {
        header("Location: transaksi.php");
        exit;
    } else {
        $error = "Gagal memperbarui transaksi, coba cek lagi!";
    }
}

$query_kategori = "SELECT * FROM kategori WHERE id_pengguna = '$id_pengguna'";
$res_kategori = mysqli_query($conn, $query_kategori);

$query_sumber = "SELECT * FROM sumber_dana WHERE id_pengguna = '$id_pengguna'";
$res_sumber = mysqli_query($conn, $query_sumber);

$page_title = "Edit Transaksi";
$current_page = "transaksi";

include '../includes/header.php';
?>

<div class="container-fluid p-0" style="max-width: 720px; margin: 0 auto;">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="transaksi.php" class="btn bg-white shadow-sm d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border: 1px solid #ECEAE7; border-radius: 12px; color: #000000;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 18px; height: 18px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
        </a>
        <div>
            <h4 class="fw-bold m-0" style="color: #000000; font-size: 20px;">Ubah transaksi</h4>
            <small class="text-muted" style="font-size: 14px;">Isi detail transaksi di bawah</small>
        </div>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger py-2 mb-4" style="font-size: 14px; border-radius: 10px;"><?= $error; ?></div>
    <?php endif; ?>

    <div class="card p-4 shadow-sm mb-5" style="background: #FFFFFF; border: 1px solid #ECEAE7; border-radius: 24px;">
        <form action="" method="POST" id="formTransaksi">

            <div id="js-error-transaksi" class="alert alert-danger py-2 d-none" style="font-size: 13px; border-radius: 10px;"></div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-muted mb-2">Jenis transaksi</label>
                <div class="row g-2">
                    <div class="col-6">
                        <input type="radio" class="btn-check" name="jenis_transaksi" id="jenis_pengeluaran" value="Pengeluaran" <?= $jenis_aktif == 'Pengeluaran' ? 'checked' : ''; ?>>
                        <label class="btn btn-outline-custom w-100 py-2.5 d-flex align-items-center justify-content-center gap-2" for="jenis_pengeluaran">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 7.5 3m0 0L12 7.5M7.5 3v13.5m13.5 0L16.5 21m0 0L12 16.5m4.5 4.5V7.5" />
                            </svg>
                            Pengeluaran
                        </label>
                    </div>
                    <div class="col-6">
                        <input type="radio" class="btn-check" name="jenis_transaksi" id="jenis_pemasukan" value="Pemasukan" <?= $jenis_aktif == 'Pemasukan' ? 'checked' : ''; ?>>
                        <label class="btn btn-outline-custom w-100 py-2.5 d-flex align-items-center justify-content-center gap-2" for="jenis_pemasukan">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 7.5 3m0 0L12 7.5M7.5 3v13.5m13.5 0L16.5 21m0 0L12 16.5m4.5 4.5V7.5" />
                            </svg>
                            Pemasukan
                        </label>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-dark">Nominal <span style="color: #8D2E2E;">*</span></label>
                <div class="input-group">
                    <span class="input-group-text px-3 bg-white text-muted" style="border-right: none; border-radius: 12px 0 0 12px; border-color: #ECEAE7;">Rp</span>
                    <input type="number" name="nominal" id="nominal" class="form-control" style="border-left: none; border-radius: 0 12px 12px 0;" value="<?= $data_transaksi['nominal']; ?>" placeholder="0" required>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-6">
                    <label class="form-label small fw-bold text-dark">Kategori <span style="color: #8D2E2E;">*</span></label>
                    <select name="id_kategori" id="select_kategori" class="form-select select-custom" required>
                        <option value="" disabled>Pilih kategori</option>
                        <?php while ($kat = mysqli_fetch_assoc($res_kategori)): ?>
                            <option value="<?= $kat['id_kategori']; ?>" data-jenis="<?= $kat['jenis']; ?>"><?= $kat['nama_kategori']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-6">
                    <label class="form-label small fw-bold text-dark">Dompet <span style="color: #8D2E2E;">*</span></label>
                    <select name="id_sumber" class="form-select select-custom" required>
                        <option value="" disabled>Pilih dompet</option>
                        <?php while ($sum = mysqli_fetch_assoc($res_sumber)): ?>
                            <option value="<?= $sum['id_sumber']; ?>" <?= $data_transaksi['id_sumber'] == $sum['id_sumber'] ? 'selected' : ''; ?>><?= $sum['nama_sumber']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-6">
                    <label class="form-label small fw-bold text-dark">Tanggal <span style="color: #8D2E2E;">*</span></label>
                    <input type="date" name="tanggal_transaksi" class="form-control" value="<?= $tanggal_formatted; ?>" required>
                </div>
                <div class="col-6">
                    <label class="form-label small fw-bold text-dark">Deskripsi</label>
                    <input type="text" name="deskripsi" id="deskripsi" class="form-control" value="<?= htmlspecialchars($data_transaksi['deskripsi']); ?>" placeholder="Contoh: makan siang" required>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top" style="border-color: #ECEAE7 !important;">
                <a href="transaksi.php" class="btn btn-batal px-4 py-2">Batal</a>
                <button type="submit" name="submit" class="btn btn-simpan px-4 py-2 d-flex align-items-center gap-2 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" style="width: 16px; height: 16px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                    Simpan transaksi
                </button>
            </div>

        </form>
    </div>
</div>

<style>
    .form-control,
    .form-select {
        border-radius: 12px;
        padding: 11px 16px;
        border: 1px solid #ECEAE7;
        font-size: 14px;
        color: #000000;
        background-color: #FFFFFF;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #FFA9CB;
        box-shadow: none;
        background-color: #FFFFFF;
    }

    .form-control::placeholder {
        color: #A0A0A0;
    }

    .btn-outline-custom {
        border: 1px solid #ECEAE7;
        background-color: #FFFFFF;
        color: #4A4A4A;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.2s;
    }

    .btn-outline-custom:hover {
        background-color: #FCF7F4;
        color: #000000;
        border-color: #ECEAE7;
    }

    .btn-check:checked+label[for="jenis_pengeluaran"] {
        background-color: #FFFFFF;
        color: #8D2E2E;
        border: 1.5px solid #8D2E2E !important;
    }

    .btn-check:checked+label[for="jenis_pemasukan"] {
        background-color: #FFFFFF;
        color: #495226;
        border: 1.5px solid #495226 !important;
    }

    .btn-batal {
        background-color: #FFFFFF;
        border: 1px solid #000000;
        border-radius: 10px;
        color: #000000;
        font-weight: 600;
        font-size: 14px;
    }

    .btn-batal:hover {
        background-color: #FCF7F4;
        color: #000000;
    }

    .btn-simpan {
        background-color: #FFFFFF;
        border: 1px solid #000000;
        border-radius: 10px;
        color: #000000;
        font-weight: 600;
        font-size: 14px;
    }

    .btn-simpan:hover {
        background-color: #000000;
        color: #FFFFFF;
    }
</style>

<script>
    const radPengeluaran = document.getElementById('jenis_pengeluaran');
    const radPemasukan = document.getElementById('jenis_pemasukan');
    const selectKategori = document.getElementById('select_kategori');
    const kategOptions = Array.from(selectKategori.options);
    let isInitialLoad = true;

    function filterKategori() {
        const jenisTerpilih = radPengeluaran.checked ? 'Pengeluaran' : 'Pemasukan';

        selectKategori.innerHTML = '';

        kategOptions.forEach(opt => {
            if (opt.value === '' || opt.getAttribute('data-jenis') === jenisTerpilih) {
                selectKategori.appendChild(opt);
            }
        });

        if (isInitialLoad) {
            selectKategori.value = "<?= $data_transaksi['id_kategori']; ?>";
            isInitialLoad = false;
        } else {
            selectKategori.value = '';
        }
    }

    radPengeluaran.addEventListener('change', filterKategori);
    radPemasukan.addEventListener('change', filterKategori);

    document.addEventListener('DOMContentLoaded', filterKategori);
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById("formTransaksi");
        const deskripsiInput = document.getElementById("deskripsi");
        const nominalInput = document.getElementById("nominal");
        const errorDiv = document.getElementById("js-error-transaksi");

        form.addEventListener("submit", function(event) {
            let errors = [];

            if (deskripsiInput.value.trim().length < 3) {
                errors.push("Deskripsi transaksi minimal 3 karakter!");
            }

            const nominalValue = parseFloat(nominalInput.value);
            if (isNaN(nominalValue) || nominalValue <= 0) {
                errors.push("Nominal transaksi tidak boleh Rp 0 atau minus!");
            }

            if (errors.length > 0) {
                event.preventDefault();
                errorDiv.innerHTML = errors.join("<br>");
                errorDiv.classList.remove("d-none");
                deskripsiInput.style.borderColor = deskripsiInput.value.trim().length < 3 ? "#8D2E2E" : "#ECEAE7";
                nominalInput.style.borderColor = (isNaN(nominalValue) || nominalValue <= 0) ? "#8D2E2E" : "#ECEAE7";
                errorDiv.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });

        deskripsiInput.addEventListener("input", function() {
            if (deskripsiInput.value.trim().length >= 3) {
                deskripsiInput.style.borderColor = "#ECEAE7";
                errorDiv.classList.add("d-none");
            }
        });

        nominalInput.addEventListener("input", function() {
            if (parseFloat(nominalInput.value) > 0) {
                nominalInput.style.borderColor = "#ECEAE7";
                errorDiv.classList.add("d-none");
            }
        });
    });
</script>

<?php
include '../includes/footer.php';
?>