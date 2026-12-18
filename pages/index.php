<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="bootstrap/bootstrap/css/bootstrap.min.css" rel="stylesheet" >

</head>
<body>
    <div class="text-center">
    <header class="bg-dark py-3">
        <a href="index.php?page=home" class="btn btn-outline-light">Home</a>
        <a href="index.php?page=tentang" class="btn btn-outline-light">tentang</a>
        <a href="index.php?page=kontak" class="btn btn-outline-light">kontak</a>
    </header>
    </div>

    <main class="bg-danger">
        <?php
            // 1. Cek apakah variabel $_GET['page'] sudah ada
            $page = isset($_GET['page']) ? $_GET['page'] : 'home';
            // 2. buat aturan halaman
            $halaman_allowed = ['home', 'tentang', 'kontak'];
            // 3. include halaman yang sesui
            if (in_array($page, $halaman_allowed) && file_exists ($page. '.php')) {
                include $page. '.php';
            } else {
                include '404.php';
            }
            ?>
    </main>
</body>
</html>