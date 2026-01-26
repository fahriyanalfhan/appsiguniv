<?php
    require 'conn.php';

    // --- LOGIC SEARCH & DATA ---
    $query_text = "SELECT * FROM tb_univ";

    // Cek apakah ada pencarian
    if(isset($_GET['cari']) && $_GET['cari'] != ''){
        $cari = $_GET['cari'];
        // Filter berdasarkan Nama atau Alamat
        $query_text .= " WHERE nama LIKE '%$cari%' OR alamat LIKE '%$cari%'";
    }

    $result = mysqli_query($conn, $query_text);
    
    // Hitung data untuk widget stats
    $total_univ = mysqli_num_rows($result);

    $data = [];
    while($dan = mysqli_fetch_assoc($result)){
        $data[] = $dan;
    }
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Dashboard Peta - SIG Kampus</title>
        <link rel="icon" type="image/png" href="assets/logo2.png">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
        
        <link href="css/styles.css" rel="stylesheet" />

        <style>
            :root {
                --primary-purple: #3A33A3;
                --bg-light: #F3F4F8;
                --text-dark: #2C2E3E;
                --card-shadow: 0 10px 30px 0 rgba(29, 28, 28, 0.05);
            }

            body { font-family: 'Poppins', sans-serif; background-color: var(--bg-light); color: var(--text-dark); overflow-x: hidden; }

            /* --- SIDEBAR STYLE (Konsisten dengan data.php) --- */
            #sidebar-wrapper {
                background-color: var(--primary-purple) !important;
                border-right: none !important;
                min-height: 100vh;
                box-shadow: 4px 0 15px rgba(0,0,0,0.1);
            }
            .sidebar-heading {
                color: #fff; font-weight: 700; font-size: 1.4rem; padding: 2rem 1.5rem; text-align: center;
                border-bottom: 1px solid rgba(255,255,255,0.1);
            }
            .list-group-item {
                background-color: transparent !important; color: rgba(255,255,255,0.7) !important; border: none;
                padding: 1rem 1.5rem; margin: 0.3rem 1rem; border-radius: 10px; transition: all 0.3s ease; font-weight: 500;
            }
            .list-group-item:hover, .list-group-item.active-menu {
                background-color: rgba(255,255,255,0.2) !important; color: #fff !important;
                transform: translateX(5px); font-weight: 600;
            }
            .list-group-item i { margin-right: 12px; width: 20px; text-align: center; }

            /* --- NAVBAR & SEARCH --- */
            .navbar { background-color: var(--bg-light) !important; padding: 1.5rem 2rem; }
            
            .search-box {
                background: #fff; border-radius: 50px; padding: 8px 20px; display: flex; align-items: center;
                box-shadow: 0 2px 10px rgba(0,0,0,0.05); width: 100%; border: 1px solid #eee;
            }
            .search-box input { border: none; outline: none; margin-left: 10px; color: #555; width: 100%; background: transparent; }

            /* --- MAP CARD --- */
            .main-card {
                background: #fff; border-radius: 20px; padding: 0; 
                box-shadow: var(--card-shadow); border: none; margin-top: 1rem;
                height: 75vh; position: relative; overflow: hidden;
            }
            #map { height: 100%; width: 100%; border-radius: 20px; z-index: 1; }

            /* Floating Widget */
            .floating-stats {
                position: absolute; top: 20px; right: 20px; z-index: 999;
                background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px);
                padding: 15px 25px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.15);
                display: flex; align-items: center; gap: 15px; animation: slideIn 0.5s ease-out;
            }
            .stats-icon {
                width: 45px; height: 45px; background: linear-gradient(45deg, #3A33A3, #6f42c1);
                color: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;
            }
            @keyframes slideIn { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }

            /* Marker Animation */
            .custom-pin {
                background-color: #3A33A3; border: 3px solid #fff; border-radius: 50%; color: #fff;
                box-shadow: 0 4px 10px rgba(0,0,0,0.3); display: flex !important; align-items: center; justify-content: center;
            }
            .pulse-animation { animation: pulse-ring 2s infinite; }
            @keyframes pulse-ring {
                0% { box-shadow: 0 0 0 0 rgba(58, 51, 163, 0.7); }
                70% { box-shadow: 0 0 0 15px rgba(58, 51, 163, 0); }
                100% { box-shadow: 0 0 0 0 rgba(58, 51, 163, 0); }
            }
        </style>
    </head>
    <body>
        <div class="d-flex" id="wrapper">
            <div id="sidebar-wrapper">
                <div class="sidebar-heading"><img src="assets/logo2.png" width="50px" height="50px"></img> SIG UNIV</div>
                <div class="list-group list-group-flush mt-3">
                    <a class="list-group-item list-group-item-action active-menu" href="index.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                    <a class="list-group-item list-group-item-action" href="data.php"><i class="fa-solid fa-database"></i> Data Universitas</a>
                    <a class="list-group-item list-group-item-action" href="#"><i class="fa-solid fa-layer-group"></i> Kategori</a>
                    <a class="list-group-item list-group-item-action" href="panduan.php"><i class="fa-solid fa-book-open"></i> Panduan</a>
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

                            <form action="" method="GET" class="d-flex" style="min-width: 250px;">
                                <div class="search-box">
                                    <i class="fa-solid fa-magnifying-glass text-muted"></i>
                                    <input type="text" name="cari" placeholder="Cari lokasi kampus..." 
                                           value="<?php if(isset($_GET['cari'])){ echo htmlspecialchars($_GET['cari']); } ?>" 
                                           autocomplete="off">
                                </div>
                            </form>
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
                    <div class="d-flex justify-content-between align-items-center my-3">
                        <div>
                            <h2 class="fw-bold mb-0">Peta Sebaran</h2>
                            <p class="text-muted small mb-0">
                                <?php if(isset($_GET['cari']) && $_GET['cari'] != ''): ?>
                                    Menampilkan hasil pencarian: "<b><?= htmlspecialchars($_GET['cari']) ?></b>"
                                    <a href="index.php" class="text-primary ms-2">(Reset)</a>
                                <?php else: ?>
                                    Visualisasi lokasi universitas terdaftar
                                <?php endif; ?>
                            </p>
                        </div>
                        <button class="btn btn-primary rounded-pill btn-sm" onclick="getLocation()"><i class="fa-solid fa-location-crosshairs me-2"></i>Lokasi Saya</button>
                    </div>
                    
                    <?php if(empty($data)): ?>
                        <div class="alert alert-warning border-0 shadow-sm rounded-pill mb-3 px-4">
                            <i class="fa-solid fa-circle-exclamation me-2"></i> Lokasi tidak ditemukan. Silakan cari kata kunci lain.
                        </div>
                    <?php endif; ?>

                    <div class="main-card">
                        <div class="floating-stats">
                            <div class="stats-icon"><i class="fa-solid fa-building-columns"></i></div>
                            <div>
                                <h5 class="fw-bold mb-0" style="color: var(--primary-purple);"><?= $total_univ ?> Kampus</h5>
                                <span class="text-muted small">Ditemukan</span>
                            </div>
                        </div>

                        <div id="map"></div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
        <script src="js/scripts.js"></script>
        <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
        
        <script>
            // Init Peta
            var map = L.map('map', { zoomControl: false }).setView([-2.5489, 118.0149], 5); 
            L.control.zoom({ position: 'bottomright' }).addTo(map);

            // Tile Layer (Voyager)
            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; OpenStreetMap &copy; CARTO',
                maxZoom: 20
            }).addTo(map);

            // Load Data PHP
            let data = <?php echo json_encode($data); ?>;
            var markers = [];

            data.map(function(dan){
                var customIcon = L.divIcon({
                    className: 'custom-div-icon', 
                    html: "<div class='custom-pin pulse-animation'><i class='fa-solid fa-graduation-cap'></i></div>",
                    iconSize: [40, 40],
                    iconAnchor: [20, 40],
                    popupAnchor: [0, -45]
                });

                var marker = L.marker([dan.latitude, dan.longtitude], {
                    icon: customIcon
                }).addTo(map).bindPopup(`
                    <div style="font-family: 'Poppins', sans-serif; padding:5px; min-width: 180px;">
                        <h6 style="color: var(--primary-purple); font-weight: 700; margin-bottom: 5px;">${dan.nama}</h6>
                        <p style="font-size: 0.85rem; color:#666; margin-bottom: 8px;">${dan.alamat}</p>
                        <a href="${dan.website}" target="_blank" class="btn btn-sm btn-outline-primary w-100" style="border-radius:50px;">
                            Lihat Website <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                `);
                markers.push(marker);
            });

            // Auto Zoom ke Hasil Pencarian
            if (markers.length > 0) {
                var group = new L.featureGroup(markers);
                map.fitBounds(group.getBounds().pad(0.1));
            } else {
                // Jika tidak ada data (misal pencarian salah), set view default
                map.setView([-6.200000, 106.816666], 10); 
            }

            function getLocation(){
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function(position){
                        var lat = position.coords.latitude;
                        var long = position.coords.longitude;
                        var userIcon = L.divIcon({
                            html: "<div class='custom-pin' style='background-color:#dc3545;'><i class='fa-solid fa-user'></i></div>",
                            iconSize: [40, 40], iconAnchor: [20, 40], popupAnchor: [0, -45]
                        });
                        L.marker([lat, long], {icon: userIcon}).addTo(map).bindPopup("<b>Lokasi Anda</b>").openPopup();
                        map.flyTo([lat, long], 13);
                    });
                }
            }
        </script>
    </body>
</html>