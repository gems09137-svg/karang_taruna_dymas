<?php
 $isLoggedIn = isset($_SESSION['user_id']);
 $role = $isLoggedIn ? $_SESSION['role'] : '';
 $nama = $isLoggedIn ? $_SESSION['nama'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Karang Taruna</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="index.php">Karang Taruna Dymas</a>
                <?php if ($isLoggedIn): ?>
                    <?php if ($role == 'admin'): ?>
                        <a href="anggota.php">Data Anggota</a>
                        <a href="jabatan.php">Data Jabatan</a>
                        <a href="kegiatan.php">Data Kegiatan</a>
                        <a href="keuangan.php">Data Keuangan</a>
                        <a href="laporan.php">Laporan</a>
                    <?php else: ?>
                        <a href="kegiatan.php">Daftar Kegiatan</a>
                        <a href="profil.php">Profil Saya</a>
                    <?php endif; ?>
                    <div class="user-info">
                        <span>Halo, <?php echo htmlspecialchars($nama); ?> (<?php echo ucfirst($role); ?>)</span>
                        <a href="logout.php">Logout</a>
                    </div>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="container">