<?php
session_start();
include "koneksi.php";

// jika belum login
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

$username = $_SESSION['username'];

$stmt = $conn->prepare("SELECT username, foto FROM user WHERE username=? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$userLogin = $stmt->get_result()->fetch_assoc();
$stmt->close();

$foto = $userLogin['foto'] ?? '';
$fotoPath = (!empty($foto) && file_exists("img/".$foto)) ? "img/".$foto : "img/default.png";


// ================= UPDATE PROFILE =================
if (isset($_POST['simpan_profile'])) {
    $password = $_POST['password'];
    $foto_baru = $_FILES['foto']['name'];

    // update password jika diisi
    if (!empty($password)) {
        $password_md5 = md5($password);
        $conn->query("UPDATE user SET password='$password_md5' WHERE username='$username'");
    }

    // update foto jika diupload
    if (!empty($foto_baru)) {
        $tmp = $_FILES['foto']['tmp_name'];
        move_uploaded_file($tmp, "img/" . $foto_baru);
        $conn->query("UPDATE user SET foto='$foto_baru' WHERE username='$username'");
    }

    echo "<script>
            alert('Profil diperbarui');
            window.location='admin.php?page=profile';
          </script>";
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Daily Journal</title>
    <link rel="icon" href="img/logo.png"/>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        #content {
            flex: 1;
        }
    </style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-sm bg-danger-subtle sticky-top">
    <div class="container">
        <a class="navbar-brand" href="admin.php">My Daily Journal</a>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="admin.php?page=dashboard">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin.php?page=article">Article</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin.php?page=gallery">Gallery</a>
                </li>


                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-bold text-danger" href="#" data-bs-toggle="dropdown">
                        <?= $_SESSION['username']; ?>
                    </a>
                    <ul class="dropdown-menu">
                        <!-- MENU PROFILE DI ATAS LOGOUT (SESUAI SOAL) -->
                        <li><a class="dropdown-item" href="admin.php?page=profile">Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
<!-- ================= END NAVBAR ================= -->


<!-- ================= CONTENT ================= -->
<section id="content" class="p-5">
    <div class="container">

        <?php
        $page = $_GET['page'] ?? 'dashboard';

        // ================= HALAMAN PROFILE =================
        if ($page == 'profile') {
            $data = $userLogin;
        ?>
            <h4 class="lead display-6 pb-2 border-bottom border-danger-subtle">profile</h4>

            <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <!-- USERNAME READONLY -->
                    <input type="text" class="form-control" value="<?= $data['username']; ?>" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ganti Password</label>
                    <input type="password" class="form-control" name="password"
                           placeholder="Tuliskan Password Baru Jika Ingin Mengganti Password Saja">
                </div>

                <div class="mb-3">
                    <label class="form-label">Ganti Foto Profil</label>
                    <input type="file" class="form-control" name="foto">
                </div>

                <div class="mb-3">
                    <p>Foto Profil Saat Ini:</p>
                    <img src="<?= $fotoPath ?>" width="100" class="img-thumbnail">
                </div>

                <button type="submit" name="simpan_profile" class="btn btn-primary">Simpan</button>
            </form>

        <?php
        } else {
            echo '<h4 class="lead display-6 pb-2 border-bottom border-danger-subtle">' . $page . '</h4>';
            include $page . ".php";
        }
        ?>

    </div>
</section>
<!-- ================= END CONTENT ================= -->

<!-- ================= FOOTER ================= -->
<footer class="text-center p-3 bg-danger-subtle">
    <div>
        <a href="#"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
        <a href="#"><i class="bi bi-twitter h2 p-2 text-dark"></i></a>
        <a href="#"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
    </div>
    <div>
        Hilwa Amalia Rizqillah &copy;2024
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
