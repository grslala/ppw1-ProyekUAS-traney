<?php
include 'includes/config.php';
session_start();

if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    // Menyesuaikan variabel ke email sesuai skema ERD
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Cek apakah email sudah pernah terdaftar di tabel pengguna
    $cek_email = mysqli_query($conn, "SELECT * FROM pengguna WHERE email = '$email'");
    if (mysqli_num_rows($cek_email) > 0) {
        $error = "Email sudah terdaftar, silakan gunakan email lain!";
    } else {
        // Query insert disesuaikan struktur (nama, email, password)
        $query = "INSERT INTO pengguna (nama, email, password) VALUES ('$nama', '$email', '$password')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Pendaftaran sukses! Silakan login.'); window.location='login.php';</script>";
        } else {
            $error = "Gagal mendaftar, coba cek struktur database kamu.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - traney</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FCF7F4;
            color: #4A4A4A;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .auth-card {
            background: #FFFFFF;
            border: 1px solid #ECEAE7;
            border-radius: 24px;
            padding: 40px;
            width: 90%;
            max-width: 400px;
            margin: 0 auto;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        }

        .btn-back-home {
            position: absolute;
            top: 24px;
            left: 24px;
            width: 44px;
            height: 44px;
            background-color: #FFF7F5;
            /* Warna pink super tipis mirip di gambar */
            border: 2px solid #000000;
            border-radius: 14px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #000000;
            text-decoration: none;
            transition: all 0.2s ease;
            z-index: 100;
        }

        .btn-back-home svg {
            width: 20px;
            height: 20px;
            margin-right: 2px;
            /* Geser dikit biar panahnya lebih ke tengah */
        }

        .btn-back-home:hover {
            transform: scale(1.05);
            background-color: #FCEAE7;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px;
            border: 1px solid #ECEAE7;
        }

        .form-control:focus {
            border-color: #FFA9CB;
            box-shadow: none;
        }

        .btn-auth {
            background-color: #C8E777;
            color: #495226;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            padding: 12px;
            width: 100%;
            margin-top: 15px;
        }

        .btn-auth:hover {
            background-color: #B9D966;
        }

        .auth-link {
            color: #DC457D;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <a href="index.php" class="btn-back-home">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
        </svg>
    </a>

    <div class="auth-card">
        <div class="text-center mb-4">
            <img src="assets/LogoTraney.png" alt="traney logo" class="mb-2" style="height: 45px; width: auto;">
            <div class="text-muted small">Kelola keuanganmu dengan lebih cerdas</div>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger py-2" style="font-size: 14px; border-radius: 10px;"><?= $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold text-dark">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold text-dark">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold text-dark">Password</label>
                <input type="password" name="password" class="form-control" placeholder="buat password" required>
            </div>
            <button type="submit" name="register" class="btn-auth shadow-sm">Mulai Gratis</button>
        </form>

        <div class="text-center mt-4">
            <span class="small text-muted">Sudah punya akun? <a href="login.php" class="auth-link">Masuk disini</a></span>
        </div>
    </div>

</body>

</html>