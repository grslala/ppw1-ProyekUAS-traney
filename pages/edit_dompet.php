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
    header("Location: dompet.php");
    exit;
}

$id_sumber = mysqli_real_escape_string($conn, $_GET['id']);

$query_select = "SELECT * FROM sumber_dana WHERE id_sumber = '$id_sumber' AND id_pengguna = '$id_pengguna'";
$res_select = mysqli_query($conn, $query_select);

if (mysqli_num_rows($res_select) == 0) {
    header("Location: dompet.php");
    exit;
}

$data_dompet = mysqli_fetch_assoc($res_select);

if (isset($_POST['submit'])) {
    $nama_sumber = mysqli_real_escape_string($conn, $_POST['nama_sumber']);
    $saldo_saat_ini = mysqli_real_escape_string($conn, $_POST['saldo_saat_ini']);

    $query_update = "UPDATE sumber_dana SET 
                        nama_sumber = '$nama_sumber', 
                        saldo_saat_ini = '$saldo_saat_ini' 
                     WHERE id_sumber = '$id_sumber' AND id_pengguna = '$id_pengguna'";

    if (mysqli_query($conn, $query_update)) {
        header("Location: dompet.php");
        exit;
    } else {
        $error = "Gagal memperbarui dompet, silakan coba lagi!";
    }
}

$page_title = "Edit Dompet";
$current_page = "dompet";

include '../includes/header.php';
?>

<div class="container-fluid p-0" style="max-width: 720px; margin: 0 auto;">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="dompet.php" class="btn bg-white shadow-sm d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border: 1px solid #ECEAE7; border-radius: 12px; color: #000000; box-shadow: none !important;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 18px; height: 18px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
        </a>
        <div>
            <h4 class="fw-bold m-0" style="color: #000000; font-size: 20px;">Ubah dompet</h4>
            <small class="text-muted" style="font-size: 14px;">Ubah rincian akun atau rekening di bawah</small>
        </div>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger py-2 mb-4" style="font-size: 14px; border-radius: 10px;"><?= $error; ?></div>
    <?php endif; ?>

    <div class="card p-4 shadow-sm mb-5" style="background: #FFFFFF; border: 1px solid #ECEAE7; border-radius: 24px;">
        <form action="" method="POST" id="formDompet">

            <div id="js-error-dompet" class="alert alert-danger py-2 d-none" style="font-size: 13px; border-radius: 10px;"></div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-dark">Nama Dompet / Rekening <span style="color: #8D2E2E;">*</span></label>
                <input type="text" name="nama_sumber" id="nama_sumber" class="form-control" value="<?= htmlspecialchars($data_dompet['nama_sumber']); ?>" placeholder="Contoh: BCA, GoPay, Uang Tunai" required>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-dark">Saldo <span style="color: #8D2E2E;">*</span></label>
                <div class="input-group">
                    <span class="input-group-text px-3 bg-white text-muted" style="border-right: none; border-color: #ECEAE7; transition: all 0.2s; font-size: 14px;">Rp</span>
                    <input type="number" name="saldo_saat_ini" id="saldo_awal" class="form-control" style="border-left: none; border-color: #ECEAE7; transition: all 0.2s; box-shadow: none !important;" value="<?= $data_dompet['saldo_saat_ini']; ?>" placeholder="0" required>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top" style="border-color: #ECEAE7 !important;">
                <a href="dompet.php" class="btn btn-batal px-4 py-2">Batal</a>
                <button type="submit" name="submit" class="btn btn-simpan px-4 py-2 d-flex align-items-center gap-2 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" style="width: 16px; height: 16px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                    Simpan perubahan
                </button>
            </div>

        </form>
    </div>
</div>

<style>
    .form-control {
        border-radius: 12px;
        padding: 11px 16px;
        border: 1px solid #ECEAE7;
        font-size: 14px;
        color: #000000;
        background-color: #FFFFFF;
        transition: all 0.2s;
    }

    .form-control:focus {
        border-color: #FFA9CB;
        box-shadow: none;
        background-color: #FFFFFF;
    }

    .form-control::placeholder {
        color: #A0A0A0;
    }

    .form-control:hover {
        border-color: #FFA9CB;
    }

    .input-group:hover .input-group-text,
    .input-group:hover .form-control {
        border-color: #FFA9CB;
    }

    .input-group:focus-within .input-group-text,
    .input-group:focus-within .form-control {
        border-color: #FFA9CB !important;
    }

    .btn-batal {
        background-color: #FFFFFF;
        border: 1px solid #000000;
        border-radius: 10px;
        color: #000000;
        font-weight: 600;
        font-size: 14px;
        box-shadow: none !important;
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
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById("formDompet");
        const namaInput = document.getElementById("nama_sumber");
        const saldoInput = document.getElementById("saldo_awal");
        const errorDiv = document.getElementById("js-error-dompet");

        form.addEventListener("submit", function(event) {
            let errors = [];

            if (namaInput.value.trim().length < 2) {
                errors.push("Nama dompet minimal 2 karakter!");
            }

            const saldoValue = parseFloat(saldoInput.value);
            if (isNaN(saldoValue) || saldoValue < 0) {
                errors.push("Saldo tidak boleh bernilai minus!");
            }

            if (errors.length > 0) {
                event.preventDefault();
                errorDiv.innerHTML = errors.join("<br>");
                errorDiv.classList.remove("d-none");
                namaInput.style.borderColor = namaInput.value.trim().length < 2 ? "#8D2E2E" : "#ECEAE7";
                saldoInput.style.borderColor = (isNaN(saldoValue) || saldoValue < 0) ? "#8D2E2E" : "#ECEAE7";
                errorDiv.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });

        namaInput.addEventListener("input", function() {
            if (namaInput.value.trim().length >= 2) {
                namaInput.style.borderColor = "#ECEAE7";
                errorDiv.classList.add("d-none");
            }
        });

        saldoInput.addEventListener("input", function() {
            if (parseFloat(saldoInput.value) >= 0) {
                saldoInput.style.borderColor = "#ECEAE7";
                errorDiv.classList.add("d-none");
            }
        });
    });
</script>

<?php
include '../includes/footer.php';
?>