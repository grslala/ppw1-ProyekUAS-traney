<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

include '../includes/config.php';

$id_pengguna = $_SESSION['id_pengguna'];

if (isset($_GET['type']) && isset($_GET['id'])) {
    $type = $_GET['type'];
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    if ($type === 'kategori') {
        $query_delete = "DELETE FROM kategori WHERE id_kategori = '$id'";
        mysqli_query($conn, $query_delete);
        header("Location: kategori.php");
        exit;
    } elseif ($type === 'transaksi') {
        $query_delete = "DELETE FROM transaksi WHERE id_transaksi = '$id' AND id_pengguna = '$id_pengguna'";
        mysqli_query($conn, $query_delete);
        header("Location: transaksi.php");
        exit;
    } elseif ($type === 'dompet') {
        $query_delete = "DELETE FROM sumber_dana WHERE id_sumber = '$id' AND id_pengguna = '$id_pengguna'";
        mysqli_query($conn, $query_delete);
        header("Location: dompet.php");
        exit;
    }
}

header("Location: dashboard.php");
exit;
