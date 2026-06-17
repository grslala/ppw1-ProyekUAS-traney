<?php
session_start();
include 'includes/config.php';

if (isset($_SESSION['login'])) {
    header("Location: pages/dashboard.php");
    exit;
}

if (isset($_POST['login'])) {
    // Menyesuaikan input ke kolom email database
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Query dicocokkan dengan kolom email sesuai image_f93283.png
    $result = mysqli_query($conn, "SELECT * FROM pengguna WHERE email = '$email' AND password = '$password'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // Bikin session login
        $_SESSION['login'] = true;
        $_SESSION['id_pengguna'] = $row['id_pengguna'];
        $_SESSION['nama_pengguna'] = $row['nama'];

        header("Location: pages/dashboard.php");
        exit;
    }
    $error = "Email atau password kamu salah!";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Aplikasi - traney</title>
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
            background-color: #FFA9CB;
            color: #8D2E2E;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            padding: 12px;
            width: 100%;
            margin-top: 15px;
        }

        .btn-auth:hover {
            background-color: #FF94BF;
        }

        .auth-link {
            color: #495226;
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
            <div class="text-muted small">Selamat datang kembali! Silakan masuk</div>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger py-2" style="font-size: 14px; border-radius: 10px;"><?= $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold text-dark">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold text-dark">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" name="login" class="btn-auth shadow-sm">Masuk</button>
        </form>

        <div class="text-center mt-4">
            <span class="small text-muted">Belum punya akun? <a href="register.php" class="auth-link">Daftar sekarang</a></span>
        </div>
    </div>

</body>

</html>
