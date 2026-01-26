<?php
    require 'conn.php';

    // Variabel untuk menampung script alert
    $alert_script = "";

    // --- LOGIC: TAMBAH DATA (CREATE) ---
    if(isset($_POST['simpan_data'])){
        $nama       = $_POST['nama'];
        $alamat     = $_POST['alamat'];
        $website    = $_POST['website'];
        $latitude   = $_POST['latitude'];
        $longtitude = $_POST['longtitude'];

        $query = "INSERT INTO tb_univ VALUES(NULL, '$nama', '$alamat', '$website', '$latitude', '$longtitude')";
        mysqli_query($conn, $query);

        if(mysqli_affected_rows($conn) > 0){
            $alert_script = "
            <script>
                Swal.fire({ title: 'Berhasil!', text: 'Data berhasil ditambahkan.', icon: 'success', confirmButtonColor: '#3A33A3' })
                .then(() => { window.location = 'data.php'; });
            </script>";
        } else {
            $alert_script = "<script>Swal.fire({ title: 'Gagal!', text: 'Gagal menyimpan data.', icon: 'error', confirmButtonColor: '#3A33A3' });</script>";
        }
    }

    // --- LOGIC: UPDATE DATA (UPDATE) ---
    if(isset($_POST['update_data'])){
        $id         = $_POST['id'];
        $nama       = $_POST['nama'];
        $alamat     = $_POST['alamat'];
        $website    = $_POST['website'];
        $latitude   = $_POST['latitude'];
        $longtitude = $_POST['longtitude'];

        $query = "UPDATE tb_univ SET nama='$nama', alamat='$alamat', website='$website', latitude='$latitude', longtitude='$longtitude' WHERE id=$id";
        mysqli_query($conn, $query);

        if(mysqli_affected_rows($conn) > 0){
            $alert_script = "
            <script>
                Swal.fire({ title: 'Berhasil!', text: 'Data berhasil diperbarui.', icon: 'success', confirmButtonColor: '#3A33A3' })
                .then(() => { window.location = 'data.php'; });
            </script>";
        }
    }

    // --- LOGIC: HAPUS DATA (DELETE) ---
    if(isset($_GET['method']) && $_GET['method'] == 'delete'){
        $id = $_GET['id'];
        mysqli_query($conn, "DELETE FROM tb_univ WHERE id=" . $id);
        echo "<script>window.location='data.php';</script>";
    }

    // --- AMBIL DATA & SEARCH LOGIC & SORTING ---
    
    // 1. Siapkan Query Dasar
    $query_text = "SELECT * FROM tb_univ";

    // 2. Cek apakah ada pencarian
    if(isset($_GET['cari'])){
        $cari = $_GET['cari'];
        // Filter berdasarkan Nama, Alamat, atau Website
        $query_text .= " WHERE nama LIKE '%$cari%' OR alamat LIKE '%$cari%' OR website LIKE '%$cari%'";
    }

    // 3. Atur Sorting (ID 1 diatas = ASC)
    $query_text .= " ORDER BY id ASC";

    // 4. Eksekusi Query
    $result = mysqli_query($conn, $query_text);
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
    <title>Data Universitas - SIG Dashboard</title>
    
    <link rel="icon" type="image/png" href="assets/logo2.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="css/styles.css" rel="stylesheet" />

    <style>
        :root { --primary-purple: #3A33A3; --bg-light: #F3F4F8; --text-dark: #2C2E3E; --card-shadow: 0 10px 30px 0 rgba(29, 28, 28, 0.05); }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-light); color: var(--text-dark); overflow-x: hidden; }
        
        #sidebar-wrapper { background-color: var(--primary-purple) !important; border-right: none !important; min-height: 100vh; box-shadow: 4px 0 15px rgba(0,0,0,0.1); }
        .sidebar-heading { background-color: transparent !important; color: #fff; font-weight: 700; font-size: 1.5rem; padding: 2rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.1) !important; text-align: center; }
        .list-group-item { background-color: transparent !important; color: rgba(255,255,255,0.7); border: none; padding: 1rem 1.5rem; margin: 0.2rem 1rem; border-radius: 12px; transition: all 0.3s ease; font-weight: 500; }
        .list-group-item:hover, .list-group-item.active-menu { background-color: rgba(255,255,255,0.15) !important; color: #fff !important; transform: translateX(5px); }
        .list-group-item i { margin-right: 10px; width: 20px; text-align: center; }

        .navbar { background-color: var(--bg-light) !important; padding: 1.5rem 2rem; border-bottom: none !important; }
        
        /* Style Search Baru */
        .search-box { background: #fff; border-radius: 50px; padding: 8px 20px; display: flex; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); width: 100%; }
        .search-box input { border: none; outline: none; margin-left: 10px; color: #555; width: 100%; background: transparent; }

        .main-card { background: #fff; border-radius: 20px; padding: 2rem; box-shadow: var(--card-shadow); border: none; margin-top: 1rem; }
        .btn-custom-add { background: linear-gradient(45deg, #3A33A3, #6f42c1); border: none; color: white; padding: 10px 25px; border-radius: 50px; box-shadow: 0 4px 15px rgba(58, 51, 163, 0.3); transition: transform 0.2s; font-weight: 500; }
        .btn-custom-add:hover { transform: translateY(-2px); color: white; }

        .btn-action { border-radius: 8px; padding: 6px 12px; font-size: 0.8rem; border: none; }
        .btn-del { background-color: #ffe5e5; color: #ff4d4d; }
        .btn-del:hover { background-color: #ff4d4d; color: white; }
        .btn-edit { background-color: #e5f0ff; color: #007bff; }
        .btn-edit:hover { background-color: #007bff; color: white; }

        .modal-content { border-radius: 20px; border: none; }
        .modal-header { border-bottom: none; padding: 1.5rem 2rem 0.5rem; }
        .modal-body { padding: 1rem 2rem 2rem; }
        .modal-title { font-weight: 700; color: var(--primary-purple); }
        .form-control { border-radius: 10px; padding: 0.7rem 1rem; background-color: #f8f9fa; border: 1px solid #e9ecef; }
        .form-control:focus { background-color: #fff; box-shadow: 0 0 0 4px rgba(58, 51, 163, 0.1); border-color: var(--primary-purple); }
        .btn-save { background-color: var(--primary-purple); color: #fff; border-radius: 10px; padding: 10px 30px; border: none; width: 100%; font-weight: 600; }
        .btn-save:hover { background-color: #2c2682; color: #fff; }
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">
            <div id="sidebar-wrapper">
                <div class="sidebar-heading"><img src="assets/logo2.png" width="50px" height="50px"></img> SIG UNIV</div>
                <div class="list-group list-group-flush mt-3">
                    <a class="list-group-item list-group-item-action" href="index.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                    <a class="list-group-item list-group-item-action active-menu" href="data.php"><i class="fa-solid fa-database"></i> Data Universitas</a>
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
            <nav class="navbar navbar-expand-lg navbar-light">
                <div class="container-fluid">
                    <button class="btn btn-link text-dark p-0 me-3" id="sidebarToggle">
                                <i class="fa-solid fa-bars fa-2x"></i>
                            </button>
                    
                    <form action="" method="GET" class="d-none d-md-flex ms-3" style="width: 300px;">
                        <div class="search-box">
                            <i class="fa-solid fa-magnifying-glass text-muted"></i>
                            <input type="text" name="cari" placeholder="Cari nama, alamat..." value="<?php if(isset($_GET['cari'])){ echo $_GET['cari']; } ?>" autocomplete="off">
                        </div>
                    </form>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mt-2 mt-lg-0 align-items-center">
                            <li class="nav-item"><a class="nav-link" href="#"><i class="fa-regular fa-bell fa-lg"></i></a></li>
                            <li class="nav-item dropdown ms-3">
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
                <div class="d-flex justify-content-between align-items-center my-4">
                    <div>
                        <h2 class="fw-bold mb-0" style="color: var(--text-dark);">Kelola Data</h2>
                        <p class="text-muted small mb-0">Atur lokasi dan informasi universitas</p>
                    </div>
                    <button type="button" class="btn btn-custom-add" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="fa-solid fa-plus me-2"></i> Tambah Baru</button>
                </div>

                <?php if(isset($_GET['cari']) && empty($data)): ?>
                    <div class="alert alert-warning" role="alert">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i> Data "<b><?= $_GET['cari'] ?></b>" tidak ditemukan. <a href="data.php" class="alert-link">Reset Pencarian</a>.
                    </div>
                <?php endif; ?>

                <div class="main-card">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr style="border-bottom: 2px solid #f0f0f0;">
                                    <th class="text-secondary small text-uppercase">ID</th>
                                    <th class="text-secondary small text-uppercase">Nama Universitas</th>
                                    <th class="text-secondary small text-uppercase">Alamat</th>
                                    <th class="text-secondary small text-uppercase">Website</th>
                                    <th class="text-secondary small text-uppercase">Koordinat</th>
                                    <th class="text-center text-secondary small text-uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($data)): ?>
                                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data.</td></tr>
                                <?php else: ?>
                                    <?php foreach($data as $univ) : ?>
                                    <tr>
                                        <td class="text-muted fw-bold">#<?= $univ['id'] ?></td>
                                        <td class="fw-bold text-dark"><?= $univ['nama'] ?></td>
                                        <td class="small text-muted"><?= substr($univ['alamat'], 0, 40) ?>...</td>
                                        <td><a href="<?= $univ['website'] ?>" target="_blank" class="text-decoration-none small">Link <i class="fa-solid fa-external-link-alt"></i></a></td>
                                        <td class="small"><span class="badge bg-light text-dark border"><?= $univ['latitude'] ?>, <?= $univ['longtitude'] ?></span></td>
                                        <td class="text-center">
                                            <button class="btn btn-action btn-edit me-1" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalEdit"
                                                data-id="<?= $univ['id'] ?>"
                                                data-nama="<?= $univ['nama'] ?>"
                                                data-alamat="<?= $univ['alamat'] ?>"
                                                data-website="<?= $univ['website'] ?>"
                                                data-latitude="<?= $univ['latitude'] ?>"
                                                data-longtitude="<?= $univ['longtitude'] ?>">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                            
                                            <button onclick="alertHapus(<?= $univ['id'] ?>)" class="btn btn-action btn-del">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title"><i class="fa-solid fa-circle-plus me-2"></i>Tambah Universitas</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <form action="" method="POST">
                        <div class="mb-3"><label class="form-label small fw-bold text-muted">Nama Universitas</label><input type="text" name="nama" class="form-control" placeholder="Contoh: Universitas XYZ" required></div>
                        <div class="mb-3"><label class="form-label small fw-bold text-muted">Alamat</label><textarea name="alamat" class="form-control" rows="3" placeholder="Jl. Abc No..." required></textarea></div>
                        <div class="mb-3"><label class="form-label small fw-bold text-muted">Website</label><input type="text" name="website" class="form-control" placeholder="https://"></div>
                        <div class="row">
                            <div class="col-6 mb-3"><label class="form-label small fw-bold text-muted">Latitude</label><input type="text" name="latitude" class="form-control" placeholder="-6.xxxx" required></div>
                            <div class="col-6 mb-3"><label class="form-label small fw-bold text-muted">Longitude</label><input type="text" name="longtitude" class="form-control" placeholder="106.xxx" required></div>
                        </div>
                        <button type="submit" name="simpan_data" class="btn btn-save mt-3">Simpan Data</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title"><i class="fa-solid fa-pen-to-square me-2"></i>Update Data</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <form action="" method="POST">
                        <input type="hidden" name="id" id="edit_id">
                        <div class="mb-3"><label class="form-label small fw-bold text-muted">Nama Universitas</label><input type="text" name="nama" id="edit_nama" class="form-control" required></div>
                        <div class="mb-3"><label class="form-label small fw-bold text-muted">Alamat</label><textarea name="alamat" id="edit_alamat" class="form-control" rows="3" required></textarea></div>
                        <div class="mb-3"><label class="form-label small fw-bold text-muted">Website</label><input type="text" name="website" id="edit_website" class="form-control"></div>
                        <div class="row">
                            <div class="col-6 mb-3"><label class="form-label small fw-bold text-muted">Latitude</label><input type="text" name="latitude" id="edit_latitude" class="form-control" required></div>
                            <div class="col-6 mb-3"><label class="form-label small fw-bold text-muted">Longitude</label><input type="text" name="longtitude" id="edit_longtitude" class="form-control" required></div>
                        </div>
                        <button type="submit" name="update_data" class="btn btn-save mt-3">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>
    
    <?php echo $alert_script; ?>

    <script>
        var modalEdit = document.getElementById('modalEdit');
        modalEdit.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            document.getElementById('edit_id').value = button.getAttribute('data-id');
            document.getElementById('edit_nama').value = button.getAttribute('data-nama');
            document.getElementById('edit_alamat').value = button.getAttribute('data-alamat');
            document.getElementById('edit_website').value = button.getAttribute('data-website');
            document.getElementById('edit_latitude').value = button.getAttribute('data-latitude');
            document.getElementById('edit_longtitude').value = button.getAttribute('data-longtitude');
        });

        function alertHapus(id) {
            Swal.fire({
                title: 'Apakah anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3A33A3',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = "?id=" + id + "&method=delete";
                }
            })
        }
    </script>
</body>
</html>