<?php
    require 'conn.php';

    if(isset($_POST['submit'])){
        echo'Data Universitas berhasil ditambahkan';
        $nama = $_POST['nama'];
        $alamat = $_POST['alamat'];
        $website = $_POST['website'];
        $latitude = $_POST['latitude'];
        $longtitude = $_POST['longtitude'];

        $hasil = mysqli_query($conn, "INSERT INTO tb_univ VALUES('','$nama', '$alamat', '$website', '$latitude', '$longtitude') ");
        if(mysqli_affected_rows($conn)>0){
            header('location: data.php');
        }
    
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Tambah Data - SIG Universitas</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
    </head>
    <body>
        <div class="d-flex" id="wrapper">
            <!-- Sidebar-->
            <div class="border-end bg-white" id="sidebar-wrapper">
                <div class="sidebar-heading border-bottom bg-light">SIG - Universitas</div>
                <div class="list-group list-group-flush">
                    <a class="list-group-item list-group-item-action list-group-item-light p-3" href="index.php">Dashboard</a>
                    <a class="list-group-item list-group-item-action list-group-item-light p-3" href="data.php">Data</a>
                </div>
            </div>
            <!-- Page content wrapper-->
            <div id="page-content-wrapper">
                <!-- Top navigation-->
                <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                    <div class="container-fluid">
                        <button class="btn btn-primary" id="sidebarToggle">Menu</button>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav ms-auto mt-2 mt-lg-0">
                                <li class="nav-item active"><a class="nav-link" href="#!">Home</a></li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Dropdown</a>
                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                        <a class="dropdown-item" href="#!">Action</a>
                                        <a class="dropdown-item" href="#!">Another action</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="#!">Something else here</a>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
                <!-- Page content-->
                <div class="container-fluid">
                    <div class="row my-3 mx-2">
                        <h1>Tambah Data</h1>
                    </div>
                    <a href="data.php" class="position-relative start-1 btn btn-primary" >Back</a>
                </div>
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label"><b>Nama Universitas</b></label>
                        <input type="text" name="nama" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><b>Alamat</b></label>
                        <textarea class="form-control" name="alamat" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><b>Website</b></label>
                        <input type="text" name="website" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><b>Latitude</b></label>
                        <input type="text" name="latitude" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><b>Longitude</b></label>
                        <input type="text" name="longtitude" class="form-control">
                    </div>
                    <button name="submit" class="position-relative start-50 btn btn-primary">Submit</button>
                    </form>
            </div>
        </div>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>
