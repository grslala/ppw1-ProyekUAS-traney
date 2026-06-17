</div>

    <style>
        .bottom-nav .active {
            color: #FFA9CB !important;
            font-weight: 700;
        }
        .bottom-nav .active img {
            filter: invert(79%) sepia(19%) saturate(972%) hue-rotate(299deg) brightness(102%) contrast(101%);
        }
    </style>

    <nav class="navbar fixed-bottom bottom-nav border-top d-md-none p-0">
        <div class="container d-flex justify-content-around">
            <a class="nav-link text-center pt-2 pb-1 <?= ($current_page == 'dashboard') ? 'active' : ''; ?>" href="dashboard.php">
                <img src="../assets/dashboard.svg" alt="Dashboard"><br>Dashboard
            </a>
            <a class="nav-link text-center pt-2 pb-1 <?= ($current_page == 'transaksi') ? 'active' : ''; ?>" href="transaksi.php">
                <img src="../assets/Transaksi.svg" alt="Transaksi"><br>Transaksi
            </a>
            <a class="nav-link text-center pt-2 pb-1 <?= ($current_page == 'dompet') ? 'active' : ''; ?>" href="dompet.php">
                <img src="../assets/dompet.svg" alt="Dompet"><br>Dompet
            </a>
            <a class="nav-link text-center pt-2 pb-1 <?= ($current_page == 'kategori') ? 'active' : ''; ?>" href="kategori.php">
                <img src="../assets/kategori.svg" alt="Kategori"><br>Kategori
            </a>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>