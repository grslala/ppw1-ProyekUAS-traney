<?php
function isActive($pageName, $currentPage) {
    return ($pageName === $currentPage) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title; ?> - traney</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php if($current_page == 'dashboard'): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <?php endif; ?>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #FCF7F4; 
            color: #4A4A4A; 
            overflow-x: hidden;
        }

        .topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 70px;
            background-color: #FFFFFF;
            border-bottom: 1px solid #ECEAE7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px 0 24px;
            z-index: 1030;
        }
        .topbar-left { display: flex; align-items: center; gap: 20px; }
        .topbar-brand { height: 35px; width: auto; }
        .topbar-divider { width: 1px; height: 30px; background-color: #ECEAE7; }
        .topbar-title { font-size: 20px; font-weight: 700; color: #000000; margin: 0; }
        .btn-logout { background: none; border: none; padding: 5px; }
        .btn-logout img { height: 24px; width: auto; }

        @media (min-width: 768px) {
            .sidebar { 
                position: fixed; 
                top: 70px; 
                left: 0; 
                width: 260px; 
                height: calc(100vh - 70px); 
                background: #FFFFFF; 
                border-right: 1px solid #ECEAE7; 
                z-index: 1020;
                padding-top: 30px;
            }
            .main-content { 
                margin-top: 70px;
                margin-left: 260px; 
                padding: 40px;
                min-height: calc(100vh - 70px);
            }
        }
        @media (max-width: 767.98px) {
            .main-content { margin-top: 70px; padding: 20px 15px 90px 15px; }
        }

        .sidebar-menu-title { color: #000000; font-size: 12px; font-weight: 700; padding: 0 24px; margin-bottom: 15px; letter-spacing: 0.5px; }
        .nav-link-custom { color: #4A4A4A; padding: 12px 24px; border-radius: 0px 24px 24px 0px; text-decoration: none; display: flex; align-items: center; font-weight: 600; margin-right: 20px; margin-bottom: 6px; gap: 15px; transition: all 0.2s; }
        .nav-link-custom img { width: 20px; height: 20px; }
        .nav-link-custom:hover { background-color: #FCF7F4; color: #000000; }
        .nav-link-custom.active { background-color: #FFA9CB; color: #000000; font-weight: 700; }
        
        .sidebar-footer { margin-top: auto; padding-bottom: 30px; }

        .btn-tambah { background-color: #C8E777; color: #495226; font-weight: 700; border: 1.5px solid #B5D464; border-radius: 10px; padding: 10px 20px; }
        .btn-tambah:hover { background-color: #B9D966; color: #495226; }
        .box-summary { background: #FFFFFF; border: 1px solid #E0E0E0; border-radius: 16px; padding: 18px 20px; }
        .card-custom { border: 1px solid #E0E0E0; border-radius: 16px; padding: 20px; margin-bottom: 14px; }
        
        .text-pemasukan { color: #495226; font-weight: 700; }
        .text-pengeluaran { color: #8D2E2E; font-weight: 700; }
        .badge-makanan { background-color: #FFA9CB; color: #8D2E2E; font-weight: 700; }
        .badge-transport { background-color: #B5DCEB; color: #1A4A6B; font-weight: 700; }
        .badge-lain { background-color: #FAEDA6; color: #615216; font-weight: 700; }
        .badge-bulanan { background-color: #C8E777; color: #495226; font-weight: 700; }

        .bottom-nav { background: #FFFFFF; box-shadow: 0 -2px 10px rgba(0,0,0,0.03); z-index: 1040; }
        .bottom-nav .nav-link { color: #4A4A4A; font-size: 11px; display: flex; flex-direction: column; align-items: center; gap: 4px; }
        .bottom-nav .nav-link img { width: 20px; height: 20px; }
        .bottom-nav .active { color: #FFA9CB !important; font-weight: 700; }
    </style>
</head>
<body>

    <header class="topbar">
        <div class="topbar-left">
            <img src="../assets/LogoTraney.png" alt="traney logo" class="topbar-brand">
            <div class="topbar-divider"></div>
            <h1 class="topbar-title"><?= $page_title; ?></h1>
        </div>
        <a href="../logout.php" class="btn-logout" title="Keluar Aplikasi">
            <img src="../assets/log-out.svg" alt="Logout">
        </a>
    </header>

    <div class="sidebar d-none d-md-flex flex-column">
        <p class="sidebar-menu-title">MENU</p>
        <nav class="nav flex-column flex-grow-1">
            <a href="dashboard.php" class="nav-link-custom <?= isActive('dashboard', $current_page); ?>">
                <img src="../assets/dashboard.svg" alt="Dashboard"> Dashboard
            </a>
            <a href="transaksi.php" class="nav-link-custom <?= isActive('transaksi', $current_page); ?>">
                <img src="../assets/Transaksi.svg" alt="Transaksi"> Transaksi
            </a>
            <a href="dompet.php" class="nav-link-custom <?= isActive('dompet', $current_page); ?>">
                <img src="../assets/dompet.svg" alt="Dompet"> Dompet
            </a>
            <a href="kategori.php" class="nav-link-custom <?= isActive('kategori', $current_page); ?>">
                <img src="../assets/Kategori.svg" alt="Kategori"> Kategori
            </a>
        
            <div class="sidebar-footer w-100">
                <a href="setting.php" class="nav-link-custom <?= isActive('setting', $current_page); ?>">
                    <img src="../assets/setting.svg" alt="Pengaturan"> Pengaturan
                </a>
            </div>
        </nav>
    </div>

    <div class="main-content">