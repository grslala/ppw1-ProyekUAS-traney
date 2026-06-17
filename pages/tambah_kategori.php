<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

include '../includes/config.php';

$id_pengguna = $_SESSION['id_pengguna'];
$error = '';

if (isset($_POST['submit'])) {
    $nama_kategori = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis']);
    $warna = mysqli_real_escape_string($conn, $_POST['warna']);

    $query_insert = "INSERT INTO kategori (id_pengguna, nama_kategori, jenis, warna) VALUES ('$id_pengguna', '$nama_kategori', '$jenis', '$warna')";

    if (mysqli_query($conn, $query_insert)) {
        header("Location: kategori.php");
        exit;
    } else {
        $error = "Gagal menambahkan kategori, silakan coba lagi!";
    }
}

$page_title = "Tambah Kategori";
$current_page = "kategori";

include '../includes/header.php';
?>

<div class="container-fluid p-0" style="max-width: 720px; margin: 0 auto;">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="kategori.php" class="btn bg-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border: 1px solid #ECEAE7; border-radius: 12px; color: #000000; box-shadow: none !important;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 18px; height: 18px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
        </a>
        <div>
            <h4 class="fw-bold m-0" style="color: #000000; font-size: 20px;">Tambah kategori baru</h4>
        </div>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger py-2 mb-4" style="font-size: 14px; border-radius: 10px;"><?= $error; ?></div>
    <?php endif; ?>

    <div class="card p-4 mb-5" style="background: #FFFFFF; border: 1px solid #ECEAE7; border-radius: 24px; box-shadow: none !important;">
        <form action="" method="POST" id="formKategori">
            <div id="js-error-msg" class="alert alert-danger py-2 d-none" style="font-size: 13px; border-radius: 10px;"></div>

            <div class="row g-3 mb-4">
                <div class="col-7">
                    <label class="form-label small fw-bold text-dark">Nama kategori <span style="color: #8D2E2E;">*</span></label>
                    <!-- 3. Tambahkan id="nama_kategori" di input ini -->
                    <input type="text" name="nama_kategori" id="nama_kategori" class="form-control" placeholder="Contoh: Makanan" required>
                </div>

                <div class="col-5">
                    <label class="form-label small fw-bold text-dark">Jenis</label>
                    <select name="jenis" class="form-select text-dark" style="box-shadow: none !important;" required>
                        <option value="Pengeluaran">Pengeluaran</option>
                        <option value="Pemasukan">Pemasukan</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-dark d-block mb-3">Warna label</label>
                <div class="d-flex gap-3 align-items-center">

                    <input type="radio" class="btn-check" name="warna" id="color_pink" value="#FFA9CB" checked>
                    <label class="color-circle" for="color_pink" style="background-color: #FFA9CB;"></label>

                    <input type="radio" class="btn-check" name="warna" id="color_blue" value="#B5DCEB">
                    <label class="color-circle" for="color_blue" style="background-color: #B5DCEB;"></label>

                    <input type="radio" class="btn-check" name="warna" id="color_green" value="#C8E777">
                    <label class="color-circle" for="color_green" style="background-color: #C8E777;"></label>

                    <input type="radio" class="btn-check" name="warna" id="color_purple" value="#D2B3D6">
                    <label class="color-circle" for="color_purple" style="background-color: #D2B3D6;"></label>

                    <input type="radio" class="btn-check" name="warna" id="color_yellow" value="#FAEDA6">
                    <label class="color-circle" for="color_yellow" style="background-color: #FAEDA6;"></label>

                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top" style="border-color: #ECEAE7 !important;">
                <a href="kategori.php" class="btn btn-batal px-4 py-2">Batal</a>
                <button type="submit" name="submit" class="btn btn-simpan px-4 py-2 d-flex align-items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" style="width: 14px; height: 14px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                    Simpan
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
        transition: all 0.2s;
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

    .color-circle {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 3px solid transparent;
    }

    .color-circle:hover {
        transform: scale(1.08);
    }

    .btn-check:checked+.color-circle {
        border-color: #FFFFFF;
        box-shadow: 0 0 0 2px #000000;
        transform: scale(1.1);
    }

    .btn-batal {
        background-color: #FFFFFF;
        border: 1px solid #ECEAE7;
        border-radius: 12px;
        color: #000000;
        font-weight: 600;
        font-size: 14px;
        box-shadow: none !important;
    }

    .btn-batal:hover {
        background-color: #FCF7F4;
    }

    .btn-simpan {
        background-color: #FFFFFF;
        border: 1px solid #ECEAE7;
        border-radius: 12px;
        color: #000000;
        font-weight: 600;
        font-size: 14px;
        box-shadow: none !important;
    }

    .btn-simpan:hover {
        background-color: #FCF7F4;
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById("formKategori");
        const namaInput = document.getElementById("nama_kategori");
        const errorDiv = document.getElementById("js-error-msg");

        form.addEventListener("submit", function(event) {
            let errors = [];
            if (namaInput.value.trim() === "") {
                errors.push("Nama kategori tidak boleh hanya berisi spasi kosong!");
            }
            if (namaInput.value.trim().length < 3) {
                errors.push("Nama kategori minimal 3 karakter!");
            }

            if (errors.length > 0) {
                event.preventDefault();
                errorDiv.innerText = errors.join(" | ");
                errorDiv.classList.remove("d-none");
                namaInput.style.borderColor = "#8D2E2E";
                errorDiv.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });

        namaInput.addEventListener("input", function() {
            if (namaInput.value.trim().length >= 3) {
                errorDiv.classList.add("d-none");
                namaInput.style.borderColor = "#ECEAE7";
            }
        });
    });
</script>

<?php
include '../includes/footer.php';
?>