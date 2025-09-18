<?php
    require 'conn.php';

    $result = mysqli_query($conn, 'SELECT * FROM tb_univ');

    $data = [];
    while($dan = mysqli_fetch_assoc($result)){
        $data[] = $dan;
    }

    if(isset($_GET['method'])){
        $method = $_GET['method'];
        $id = $_GET['id'];
        if($method == 'delete'){
            mysqli_query($conn, 'DELETE FROM tb_univ WHERE id=' . $id);
            if(mysqli_affected_rows($conn)>0){
                header('Location: data.php');
            }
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
        <title>SIG Universitas - Data</title>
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
                        <h1>Data</h1>
                    </div>
                    <a href="tambah.php" class="position-relative start-1 btn btn-primary" >Tambah Data</a>
                    <div class="table-responsive">
                    <table class="table table-striped table-hover table-responsive" style="width: 100%">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nama Universitas</th>
                        <th scope="col">Alamat</th>
                        <th scope="col">Website</th>
                        <th scope="col">Latitude</th>
                        <th scope="col">Longitude</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($data as $univ) : ?>
                    <tr>
                        <th scope="row"><?= $univ['id'] ?></th>
                        <td><?= $univ['nama'] ?></td>
                        <td><?= $univ['alamat'] ?></td>
                        <td><?= $univ['website'] ?></td>
                        <td><?= $univ['latitude'] ?></td>
                        <td><?= $univ['longtitude'] ?></td>
                        <td>
                            <a href="?id=<?= $univ['id'] ?>&method=delete" class="btn btn-danger">Hapus</a>
                            <a href="update.php?id=<?= $univ['id'] ?>" class="btn btn-warning ml-2">Update</a>
                        </td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
                    </table>
                    </div>
                </div>
                
            </div>
        </div>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>
