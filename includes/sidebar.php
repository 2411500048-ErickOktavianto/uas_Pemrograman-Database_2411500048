<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <div class="sb-sidenav-menu-heading">Core</div>
                <a class="nav-link <?php echo ($page == "dashboard")? 'active' : '';  ?>" href="/">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                    Dashboard
                </a>
                <div class="sb-sidenav-menu-heading">Manajemen</div>
                <!-- menu buku start -->
                <a class="nav-link <?php echo ($page == "daftar_baju" || $page == "tambah_baju" || $page == "ubah_baju")? "active" : "collapsed"?>" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                    <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                    Data Baju
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse <?php echo ($page == "daftar_baju" || $page == "tambah_baju" || $page == "ubah_baju")? "show" : ""?>" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?php echo ($page == "daftar_baju")? 'active' : '';  ?>" href="index.php?hal=daftar_baju">Daftar Baju</a>
                        <a class="nav-link <?php echo ($page == "tambah_baju")? 'active' : '';  ?>" href="index.php?hal=tambah_baju">Tambah Baju</a>
                    </nav>
                </div>
                <!-- menu buku end -->
                
                <!-- menu kategori start -->
                <a class="nav-link <?php echo ($page == "daftar_kBaju" || $page == "tambah_kBaju.php" || $page == "ubah_kBaju")? "active" : "collapsed"?>" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePages" aria-expanded="false" aria-controls="collapsePages">
                    <div class="sb-nav-link-icon"><i class="fas fa-folder-open"></i></div>
                    Kategori Baju
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse <?php echo ($page == "daftar_kBaju" || $page == "tambah_kBaju" || $page == "ubah_kBaju")? "show" : ""?>" id="collapsePages" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?php echo ($page == "daftar_kBaju")? 'active' : '';  ?>" href="index.php?hal=daftar_kBaju">Daftar Kategori Baju</a>
                        <a class="nav-link <?php echo ($page == "tambah_kBaju")? 'active' : '';  ?>" href="index.php?hal=tambah_kBaju">Tambah Kategori  Baju</a>
                    </nav>
                </div>
                <!-- menu kategori end -->

                <!-- Anggota  -->
                <a class="nav-link <?php echo ($page == "daftar_anggota" || $page == "tambah_anggota" || $page == "ubah_password")? "active" : "collapsed"?>" href="#" data-bs-toggle="collapse" data-bs-target="#colapsAnggota" aria-expanded="false" aria-controls="colapsAnggota">
                    <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                    Anggota
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse <?php echo ($page == "daftar_anggota" || $page == "tambah_anggota" || $page == "ubah_password")? "show" : ""?>" id="colapsAnggota" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?php echo ($page == "daftar_anggota")? 'active' : '';  ?>" href="index.php?hal=daftar_anggota">Daftar Anggota</a>
                        <a class="nav-link <?php echo ($page == "tambah_anggota")? 'active' : '';  ?>" href="index.php?hal=tambah_anggota">Tambah Anggota</a>
                    </nav>
                </div>

                <!-- End OF Anggota -->

                <div class="sb-sidenav-menu-heading">Transaksi</div>
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#colapsPeminjaman" aria-expanded="false" aria-controls="colapsPeminjaman">
                    <div class="sb-nav-link-icon"><i class="fas fa-tasks"></i></div>
                    Peminjaman
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="colapsPeminjaman" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="layout-static.html">Daftar Peminjaman</a>
                        <a class="nav-link" href="layout-sidenav-light.html">Tambah Peminjaman</a>
                    </nav>
                </div>
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#colapsPengembalian" aria-expanded="false" aria-controls="colapsPengembalian">
                    <div class="sb-nav-link-icon"><i class="fas fa-industry"></i></div>
                    Pengembalian
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="colapsPengembalian" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="layout-static.html">Konfirmasi</a>
                    </nav>
                </div>
                <a class="nav-link" href="logout.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-sign-out"></i></div>
                    Logout
                </a>
            </div>
        </div>
        <div class="sb-sidenav-footer">
            <div class="small">Logged in as:
                <?php echo $_SESSION['admin_nama_lengkap'] ?>
            </div>
            
        </div>
    </nav>
</div>
