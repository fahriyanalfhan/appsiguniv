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
        <title>SIG Universitas - Peta</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
            <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
        <style>
            #map {
                height: 75vh;
            }
        </style>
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
                    <h1 class="mt-4">Peta</h1>
                    <div id="map"></div>
                </div>
            </div>
        </div>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <script>

            getLocation();

            function getLocation(){
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition);
            }
            }
                function showPosition(position) {
                    let lat = position.coords.latitude;
                    let long = position.coords.longitude;
                
                    var map = L.map('map', {
                    center: [lat, long],
                    zoom: 13
                });

                var myIcon = L.icon({
                iconUrl: 'img/camplogo.png',
                iconSize: [50, 50]
            });

            L.marker([50.505, 30.57], {icon: myIcon}).addTo(map);

                L.marker([lat, long]).addTo(map);

                let data = <?php echo json_encode($data); ?>;

                data.map(function(dan){
                    L.marker([dan.latitude, dan.longtitude], {
                        icon: myIcon
                    }).addTo(map).bindPopup(`
                        <p>
                            <i class="fa-solid fa-graduation-cap"></i>
                            <b>Nama Universitas</b>: ${dan.nama}
                        </p>
                        <p>
                            <i class="fa-solid fa-map-location-dot"></i>
                            <b>Alamat Universitas</b>: ${dan.alamat}
                        </p>
                        <p>
                            <i class="fa-solid fa-globe"></i>
                            <b>Website Universitas</b>: <a href="${dan.website}">${dan.website}</a>
                        </p>
                    
                    `);
                })

                console.log(data);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png?{foo}', {foo: 'bar', attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'}).addTo(map);
                }
        </script>
    </body>
</html>
