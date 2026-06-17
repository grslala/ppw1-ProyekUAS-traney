<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

$page_title = "Pengaturan";
$current_page = "pengaturan";

include '../includes/header.php';
?>

<div class="container-fluid p-0 d-flex flex-column justify-content-center align-items-center text-center" style="min-height: 70vh;">
    <!-- Bagian teks di tengah -->
    <h3 class="fw-bold mb-1" style="color: #000000;">PENGATURAN BELUM TERSEDIA</h3>
    <p style="font-size: 16px; color: #000000;">silahkan kembali ke halaman lain</p>
</div>

<?php
include '../includes/footer.php';
?>