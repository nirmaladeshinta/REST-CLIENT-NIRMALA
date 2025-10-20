<?php
// Tampilkan semua error untuk debugging jika terjadi crash (Bisa dihapus jika sudah stabil)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// load config.php
include("config/config.php");

// untuk api_key newsapi.org
$api_key = "dec14aaa783541d6baa6d9edfcf1e6ec"; 

// Menggunakan pencarian global ('/everything') dengan query "indonesia"
$url = "https://newsapi.org/v2/everything?q=indonesia&apiKey=" . $api_key; 

// Memanggil fungsi cURL
$data = http_request_get($url);

// Konversi data JSON ke array asosiatif PHP
$hasil = json_decode($data, true);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Rest Client dengan cURL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
</head>

<body style="background-color: #FFFFFF;">

<nav class="navbar fixed-top navbar-expand-lg navbar-dark" style="background-color: #C0C0C0 !important;">
    
    <a class="navbar-brand" href="#" style="color: #000;">RestClient</a>
    
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon" style="filter: brightness(0);"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="#" style="color: #000;">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#" style="color: #000;">News</a></li>
            <li class="nav-item"><a class="nav-link" href="#" style="color: #000;">About</a></li>
        </ul>
    </div>
</nav>

<div class="container" style="margin-top: 75px;">
    <div class="row">

    <?php 
    // CEK: Status 'ok', array 'articles' ada, dan isinya tidak kosong
    if (isset($hasil['status']) && $hasil['status'] == 'ok' && isset($hasil['articles']) && count($hasil['articles']) > 0) {
        foreach ($hasil['articles'] as $row) { 
    ?>

            <div class="col-md-4" style="margin-top: 10px; margin-bottom: 10px;">
                <div class="card" style="width: 100%;">
                    <img src="<?php echo $row['urlToImage']; ?>" class="card-img-top" height="180px" onerror="this.onerror=null; this.src='https://via.placeholder.com/286x180?text=Gambar+Tidak+Tersedia';">

                    <div class="card-body">
                        <p class="card-text">
                            <i>Oleh <?php echo $row['author'] ?? 'Tidak Diketahui'; ?></i> 
                            ~ <?php echo $row['title']; ?>
                        </p>

                        <p class="text-right">
                            <a href="<?php echo $row['url']; ?>" target="_blank">Selengkapnya..</a>
                        </p>
                    </div>
                </div>
            </div>

    <?php 
        }
    } else {
        // Tampilkan pesan error jika data tidak ditemukan (misal: API limit habis)
        $error_message = "Gagal memuat berita. Mungkin batas harian API Key Anda sudah habis.";
        if (isset($hasil['message'])) {
             $error_message = "Error dari API: " . htmlspecialchars($hasil['message']);
        }
        echo "<div class='col-12'><p class='alert alert-danger'>" . $error_message . "</p></div>";
    }
    ?>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
</body>
</html>