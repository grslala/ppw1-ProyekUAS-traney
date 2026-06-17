<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>traney - Kelola Keuanganmu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap');
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FCF7F4;
            color: #4A4A4A;
            margin: 0;
        }

        .landing-nav {
            background-color: #FFFFFF;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 10%;
            border-bottom: 1px solid #ECEAE7;
            position: relative;
            z-index: 100;
        }
        .nav-logo { height: 35px; width: auto; }
        
        .btn-nav-custom {
            border: 1px solid #000000;
            border-radius: 10px;
            padding: 8px 20px;
            color: #000000;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s;
            background-color: #FFFFFF;
            position: relative;
            z-index: 110;
        }
        .btn-nav-custom:hover {
            background-color: #000000;
            color: #FFFFFF;
        }

        .hero-section {
            background-color: #C8E777;
            padding: 80px 10%;
            position: relative;
            z-index: 1;
        }
        .hero-title {
            font-size: 48px;
            font-weight: 700;
            color: #DC457D;
            max-width: 600px;
            line-height: 1.2;
            margin-bottom: 20px;
        }
        .hero-desc {
            font-size: 18px;
            color: #DC457D;
            opacity: 0.9;
            max-width: 500px;
            margin-bottom: 35px;
            line-height: 1.5;
        }
        .btn-mulai {
            background-color: #FFA9CB;
            color: #000000;
            font-weight: 700;
            padding: 12px 28px;
            border-radius: 12px;
            border: 1px solid #000000;
            text-decoration: none;
            display: inline-block;
        }
        .btn-mulai:hover { 
            background-color: #FF94BF; 
        }

        .features-container {
            padding: 50px 10% 80px 10%;
        }
        .feature-card {
            background: #FFFFFF;
            border: 1px solid #ECEAE7;
            border-radius: 16px;
            padding: 30px;
            height: 100%;
            box-shadow: 0 4px 15px rgba(0,0,0,0.01);
        }
        .icon-box {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        .icon-box img { width: 22px; height: 22px; }
        .feature-title { font-size: 18px; font-weight: 700; color: #000000; margin-bottom: 10px; }
        .feature-desc { font-size: 14px; color: #4A4A4A; margin: 0; line-height: 1.5; }

        .scroll-arrow {
            position: absolute;
            bottom: -25px;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 50px;
            background: #FFFFFF;
            border: 1px solid #ECEAE7;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            z-index: 10;
        }
        .scroll-arrow svg { width: 20px; height: 20px; color: #000000; }
    </style>
</head>
<body>

    <nav class="landing-nav">
        <img src="assets/LogoTraney.png" alt="traney logo" class="nav-logo">
        <div class="d-flex gap-2">
            <a href="login.php" class="btn-nav-custom">Masuk</a>
            <a href="register.php" class="btn-nav-custom">Daftar</a>
        </div>
    </nav>

    <section class="hero-section">
        <h1 class="hero-title">Kelola keuanganmu dengan lebih cerdas</h1>
        <p class="hero-desc">catat pengeluaran, pantau anggaran, dan rencanakan keuangan harianmu dalam satu tempat</p>
        <a href="register.php" class="btn-mulai shadow-sm">Mulai Gratis</a>
        
        <div class="scroll-arrow">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
            </svg>
        </div>
    </section>

    <section class="features-container">
        <div class="row g-4 mt-2">
            
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon-box" style="background-color: #FFA9CB;">
                        <img src="assets/Transaksi.svg" alt="Transaksi">
                    </div>
                    <h3 class="feature-title">Catat transaksi</h3>
                    <p class="feature-desc">Pemasukan & pengeluaran tercatat rapi dan terorganisir</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon-box" style="background-color: #B5DCEB;">
                        <img src="assets/dompet.svg" alt="Dompet">
                    </div>
                    <h3 class="feature-title">Kelola dompet</h3>
                    <p class="feature-desc">Pantau saldo beberapa rekening sekaligus</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon-box" style="background-color: #FAEDA6;">
                        <img src="assets/anggaran.svg" alt="Anggaran">
                    </div>
                    <h3 class="feature-title">Atur anggaran</h3>
                    <p class="feature-desc">Set target bulanan per kategori agar tidak jebol</p>
                </div>
            </div>

        </div>
    </section>

</body>
</html>