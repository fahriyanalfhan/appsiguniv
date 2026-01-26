<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Panduan Penggunaan - SIG UNIV</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="assets/logo2.png">
    <link href="css/styles.css" rel="stylesheet" />

    <style>
        :root {
            --primary-purple: #3A33A3;
            --secondary-purple: #4e44cf;
            --bg-light: #F3F4F8;
            --text-dark: #2C2E3E;
        }

        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-light); color: var(--text-dark); overflow-x: hidden; }

        /* --- SIDEBAR & NAVBAR (Sama dengan file lain) --- */
        #sidebar-wrapper { background-color: var(--primary-purple) !important; border-right: none !important; min-height: 100vh; box-shadow: 4px 0 15px rgba(0,0,0,0.1); }
        .sidebar-heading { color: #fff; font-weight: 700; font-size: 1.4rem; padding: 2rem 1.5rem; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .list-group-item { background-color: transparent !important; color: rgba(255,255,255,0.7) !important; border: none; padding: 1rem 1.5rem; margin: 0.3rem 1rem; border-radius: 10px; transition: all 0.3s ease; font-weight: 500; }
        .list-group-item:hover, .list-group-item.active-menu { background-color: rgba(255,255,255,0.2) !important; color: #fff !important; transform: translateX(5px); font-weight: 600; }
        .list-group-item i { margin-right: 12px; width: 20px; text-align: center; }

        .navbar { background-color: var(--bg-light) !important; padding: 1.5rem 2rem; }
        .search-box { background: #fff; border-radius: 50px; padding: 8px 20px; display: flex; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); width: 100%; border: 1px solid #eee; }
        .search-box input { border: none; outline: none; margin-left: 10px; color: #555; width: 100%; background: transparent; }

        /* --- TIMELINE STYLE (Desain Khusus Halaman Ini) --- */
        .timeline-section {
            padding: 20px 0;
            position: relative;
        }
        
        /* Garis Vertikal */
        .timeline-section::before {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            left: 20px; /* Posisi garis */
            width: 3px;
            background: #e9ecef;
            border-radius: 5px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 40px;
            padding-left: 60px; /* Jarak konten dari garis */
        }

        /* Lingkaran Angka */
        .timeline-marker {
            position: absolute;
            left: 0;
            top: 0;
            width: 45px;
            height: 45px;
            background: var(--primary-purple);
            color: #fff;
            border-radius: 50%;
            text-align: center;
            line-height: 45px;
            font-weight: bold;
            font-size: 1.2rem;
            box-shadow: 0 4px 10px rgba(58, 51, 163, 0.4);
            z-index: 1;
        }

        /* Card Konten */
        .timeline-content {
            background: #fff;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            border-left: 5px solid var(--primary-purple);
            transition: transform 0.3s ease;
        }
        
        .timeline-content:hover {
            transform: translateY(-5px);
        }

        .timeline-title {
            font-weight: 700;
            color: var(--primary-purple);
            margin-bottom: 10px;
        }

        .alert-tips {
            background-color: #eef2ff;
            border: 1px dashed var(--primary-purple);
            border-radius: 10px;
            color: var(--text-dark);
        }
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">
        <div id="sidebar-wrapper">
            <div class="sidebar-heading"><img src="assets/logo2.png" width="50px" height="50px"></img> SIG UNIV</div>
            <div class="list-group list-group-flush mt-3">
                <a class="list-group-item list-group-item-action" href="index.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                <a class="list-group-item list-group-item-action" href="data.php"><i class="fa-solid fa-database"></i> Data Universitas</a>
                <a class="list-group-item list-group-item-action" href="#"><i class="fa-solid fa-layer-group"></i> Kategori</a>
                <a class="list-group-item list-group-item-action active-menu" href="panduan.php"><i class="fa-solid fa-book-open"></i> Panduan</a>
            </div>
            <div class="sidebar-footer mt-auto p-3 text-center">
                <small class="text-white-50" style="font-size: 0.7rem;">
                &copy; 2022 SIG UNIV<br>
                Created by Fahriyan
                </small>
            </div>
        </div>

        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light border-bottom-0">
                <div class="container-fluid">
                    <div class="d-flex align-items-center">
                        <button class="btn btn-link text-dark p-0 me-3" id="sidebarToggle">
                                <i class="fa-solid fa-bars fa-2x"></i>
                        </button>
                    </div>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mt-2 mt-lg-0 align-items-center">
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;"><i class="fa-solid fa-user"></i></div>
                                    <span class="ms-2 fw-bold small text-dark">Admin</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end border-0 shadow" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="#">Profile</a><div class="dropdown-divider"></div><a class="dropdown-item text-danger" href="#">Logout</a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <div class="container-fluid px-4">
                <div class="my-4 text-center">
                    <h2 class="fw-bold" style="color: var(--text-dark);">Panduan Penggunaan</h2>
                    <p class="text-muted">Langkah mudah menambahkan lokasi kampus ke dalam peta</p>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="timeline-section">
                            
                            <div class="timeline-item">
                                <div class="timeline-marker">1</div>
                                <div class="timeline-content">
                                    <h5 class="timeline-title"><i class="fa-solid fa-database me-2"></i>Buka Menu Data Universitas</h5>
                                    <p class="text-muted mb-0">Pada sidebar di sebelah kiri, pilih menu <b>"Data Universitas"</b>. Halaman ini berisi tabel daftar kampus yang sudah terdaftar di sistem.</p>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <div class="timeline-marker">2</div>
                                <div class="timeline-content">
                                    <h5 class="timeline-title"><i class="fa-solid fa-circle-plus me-2"></i>Klik Tambah Baru</h5>
                                    <p class="text-muted">Klik tombol <b>"Tambah Baru"</b> di pojok kanan atas tabel. Sebuah formulir popup akan muncul.</p>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <div class="timeline-marker">3</div>
                                <div class="timeline-content">
                                    <h5 class="timeline-title"><i class="fa-solid fa-map-pin me-2"></i>Dapatkan Koordinat (Penting!)</h5>
                                    <p class="text-muted">Bagian ini sering membingungkan. Bagaimana cara mendapatkan Latitude & Longitude yang akurat?</p>
                                    
                                    <div class="alert alert-tips p-3 mt-3">
                                        <div class="d-flex">
                                            <div class="me-3"><i class="fa-brands fa-google fa-2x text-primary"></i></div>
                                            <div>
                                                <strong>Trik Google Maps:</strong><br>
                                                1. Buka <a href="https://maps.google.com" target="_blank">Google Maps</a>.<br>
                                                2. Cari lokasi kampus tujuan.<br>
                                                3. <b>Klik Kanan</b> tepat di gedung kampus.<br>
                                                4. Klik angka pertama yang muncul (Itu adalah Latitude & Longitude). Angka otomatis tersalin!
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <div class="timeline-marker">4</div>
                                <div class="timeline-content">
                                    <h5 class="timeline-title"><i class="fa-solid fa-keyboard me-2"></i>Isi Formulir & Simpan</h5>
                                    <p class="text-muted">Paste koordinat tadi ke kolom <b>Latitude</b> dan <b>Longitude</b>. Isi nama kampus dan alamat lengkap, lalu klik <b>Simpan Data</b>.</p>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <div class="timeline-marker"><i class="fa-solid fa-check"></i></div>
                                <div class="timeline-content">
                                    <h5 class="timeline-title">Selesai! Cek Dashboard</h5>
                                    <p class="text-muted mb-0">Data otomatis tersimpan. Kembali ke menu <b>Dashboard</b>, dan pin lokasi kampus baru akan muncul secara otomatis di peta.</p>
                                    <div class="mt-3">
                                        <a href="index.php" class="btn btn-sm btn-primary rounded-pill px-4">Ke Dashboard Sekarang</a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>
</body>
</html>