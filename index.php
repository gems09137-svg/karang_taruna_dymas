<?php
require_once 'config.php';
include 'includes/header.php';
if (isset($_SESSION['role'])) {
    $role = $_SESSION['role'];
    $nama = $_SESSION['nama'];
    if ($role == 'admin') {
        echo "<h1>Selamat Datang, " . htmlspecialchars($nama) . " (Admin)</h1>";
        echo "<p>Ini adalah halaman dashboard Administrator. Gunakan menu di atas untuk mengelola data.</p>";
        try {
            $stmt_anggota = $pdo->query("SELECT COUNT(*) FROM users WHERE role='anggota'");
            $stmt_kegiatan = $pdo->query("SELECT COUNT(*) FROM kegiatan");
            $stmt_keuangan_masuk = $pdo->query("SELECT SUM(jumlah) FROM keuangan WHERE jenis_transaksi='Masuk'");
            $stmt_keuangan_keluar = $pdo->query("SELECT SUM(jumlah) FROM keuangan WHERE jenis_transaksi='Keluar'");
            
            $total_anggota = $stmt_anggota->fetchColumn();
            $total_kegiatan = $stmt_kegiatan->fetchColumn();
            $total_masuk = $stmt_keuangan_masuk->fetchColumn() ?: 0;
            $total_keluar = $stmt_keuangan_keluar->fetchColumn() ?: 0;
            $saldo = $total_masuk - $total_keluar;
            echo "<div style='display: flex; justify-content: space-around; flex-wrap: wrap; margin-bottom: 30px;'>";
            echo "<div style='text-align: center; padding: 20px; border: 1px solid #ddd; border-radius: 8px; margin: 10px; width: 200px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);'>";
                echo "<h3>" . $total_anggota . "</h3>";
                echo "<p>Total Anggota</p>";
            echo "</div>";
            echo "<div style='text-align: center; padding: 20px; border: 1px solid #ddd; border-radius: 8px; margin: 10px; width: 200px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);'>";
                echo "<h3>" . $total_kegiatan . "</h3>";
                echo "<p>Total Kegiatan</p>";
            echo "</div>";
            echo "<div style='text-align: center; padding: 20px; border: 1px solid #ddd; border-radius: 8px; margin: 10px; width: 200px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);'>";
                echo "<h3>Rp " . number_format($saldo, 2, ',', '.') . "</h3>";
                echo "<p>Saldo Kas</p>";
            echo "</div>";
            echo "</div>";
        } catch (PDOException $e) {
            echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
        }
        echo "<h2>Ringkasan Manajemen</h2>";
        echo "<div style='display: flex; flex-wrap: wrap; gap: 20px;'>";
        echo "<div style='flex: 1; min-width: 300px; background: #f9f9f9; padding: 15px; border-radius: 8px;'>";
        echo "<h3>5 Anggota Terbaru</h3>";
        echo "<table class='table' style='font-size: 0.9em;'>";
        echo "<thead><tr><th>Nama</th><th>No. HP</th><th>Jabatan</th></tr></thead><tbody>";
        try {
            $sql = "SELECT u.nama, u.no_hp, j.nama_jabatan FROM users u LEFT JOIN jabatan j ON u.id_jabatan = j.id WHERE u.role = 'anggota' ORDER BY u.id DESC LIMIT 5";
            foreach($pdo->query($sql) as $row) {
                echo "<tr><td>" . htmlspecialchars($row['nama']) . "</td><td>" . htmlspecialchars($row['no_hp']) . "</td><td>" . htmlspecialchars($row['nama_jabatan']) . "</td></tr>";
            }
        } catch(PDOException $e){ echo "<tr><td colspan='3'>Error</td></tr>"; }
        echo "</tbody></table>";
        echo "<a href='anggota.php' class='btn' style='margin-top:10px;'>Kelola Semua Anggota</a>";
        echo "</div>";
        echo "<div style='flex: 1; min-width: 300px; background: #f9f9f9; padding: 15px; border-radius: 8px;'>";
        echo "<h3>3 Kegiatan Mendatang</h3>";
        echo "<table class='table' style='font-size: 0.9em;'>";
        echo "<thead><tr><th>Nama Kegiatan</th><th>Tanggal</th></tr></thead><tbody>";
        try {
            $sql = "SELECT nama_kegiatan, tanggal_mulai FROM kegiatan WHERE tanggal_mulai >= CURDATE() ORDER BY tanggal_mulai ASC LIMIT 3";
            $stmt = $pdo->query($sql);
            if($stmt->rowCount() > 0){
                foreach($stmt as $row) {
                    echo "<tr><td>" . htmlspecialchars($row['nama_kegiatan']) . "</td><td>" . date('d M Y', strtotime($row['tanggal_mulai'])) . "</td></tr>";
                }
            } else {
                echo "<tr><td colspan='2'>Tidak ada kegiatan mendatang.</td></tr>";
            }
        } catch(PDOException $e){ echo "<tr><td colspan='2'>Error</td></tr>"; }
        echo "</tbody></table>";
        echo "<a href='kegiatan.php' class='btn' style='margin-top:10px;'>Kelola Semua Kegiatan</a>";
        echo "</div>";
        echo "<div style='flex: 1; min-width: 300px; background: #f9f9f9; padding: 15px; border-radius: 8px;'>";
        echo "<h3>5 Transaksi Terbaru</h3>";
        echo "<table class='table' style='font-size: 0.9em;'>";
        echo "<thead><tr><th>Tanggal</th><th>Keterangan</th><th>Jumlah</th></tr></thead><tbody>";
        try {
            $sql = "SELECT tanggal, keterangan, jumlah, jenis_transaksi FROM keuangan ORDER BY tanggal DESC LIMIT 5";
            foreach($pdo->query($sql) as $row) {
                $color = ($row['jenis_transaksi'] == 'Masuk') ? 'green' : 'red';
                echo "<tr><td>" . date('d M Y', strtotime($row['tanggal'])) . "</td><td>" . htmlspecialchars($row['keterangan']) . "</td><td style='color:{$color};'>Rp " . number_format($row['jumlah'], 0, ',', '.') . "</td></tr>";
            }
        } catch(PDOException $e){ echo "<tr><td colspan='3'>Error</td></tr>"; }
        echo "</tbody></table>";
        echo "<a href='keuangan.php' class='btn' style='margin-top:10px;'>Kelola Semua Transaksi</a>";
        echo "</div>";
        echo "</div>";
    } else {
        echo "<h1>Selamat Datang, " . htmlspecialchars($nama) . " (Anggota)</h1>";
        echo "<p>Ini adalah halaman dashboard Anggota. Gunakan menu di atas untuk melihat informasi.</p>";
        echo "<a href='profil.php' class='btn'>Lihat Profil Saya</a>";
        echo "<a href='kegiatan.php' class='btn' style='margin-left: 10px;'>Lihat Daftar Kegiatan</a>";
        echo "<div style='margin-top: 40px;'>";
        echo "<h2>Riwayat Iuran Saya</h2>";        
        $user_id = $_SESSION['user_id'];
        try {
            $stmt_total = $pdo->prepare("SELECT SUM(jumlah) AS total_iuran FROM keuangan WHERE id_user = :id_user AND jenis_transaksi = 'Masuk'");
            $stmt_total->bindParam(':id_user', $user_id);
            $stmt_total->execute();
            $total_iuran = $stmt_total->fetch(PDO::FETCH_ASSOC)['total_iuran'];
            $stmt = $pdo->prepare("SELECT tanggal, keterangan, jumlah FROM keuangan WHERE id_user = :id_user AND jenis_transaksi = 'Masuk' ORDER BY tanggal DESC");
            $stmt->bindParam(':id_user', $user_id);
            $stmt->execute();
            if ($stmt->rowCount() > 0) {
                echo "<p>Total Iuran yang telah Anda bayar: <strong style='color: green;'>Rp " . number_format($total_iuran, 2, ',', '.') . "</strong></p>";
                echo "<table class='table'>";
                echo "<thead><tr><th>Tanggal Bayar</th><th>Keterangan</th><th>Jumlah</th></tr></thead>";
                echo "<tbody>";
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>";
                    echo "<td>" . date('d M Y', strtotime($row['tanggal'])) . "</td>";
                    echo "<td>" . htmlspecialchars($row['keterangan']) . "</td>";
                    echo "<td style='color: green;'>Rp " . number_format($row['jumlah'], 2, ',', '.') . "</td>";
                    echo "</tr>";
                }
                echo "</tbody></table>";
            } else {
                echo "<p>Belum ada catatan iuran untuk Anda.</p>";
            }
        } catch (PDOException $e) {
            echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
        }
        echo "</div>";
    }
} else {
    echo "<div class='landing-info'>";
    echo "<h1>Selamat Datang di Karang Taruna Dymas</h1>";
    echo "<p>Organisasi kepemudaan di tingkat desa/kelurahan yang berfungsi sebagai wadah pengembangan generasi muda non-partisan.</p>";
    echo "<p><strong>Kontak:</strong> karangtaruna@dymas.example | 085523819733</p>";
    echo "<hr>";
    echo "<p>Bagi anggota yang sudah terdaftar, silakan <a href='login.php'>Login</a>.<br>Belum terdaftar? <a href='register.php'>Daftar sebagai anggota baru</a>.</p>";
    echo "</div>";
    echo "<div class='landing-activities'>";
    echo "<h2>Kegiatan Terbaru</h2>";
    try {
        $sql = "SELECT nama_kegiatan, tanggal_mulai, tempat FROM kegiatan ORDER BY tanggal_mulai DESC LIMIT 3";
        $stmt = $pdo->query($sql);        
        if ($stmt->rowCount() > 0) {
            echo "<ul>";
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<li>";
                echo "<strong>" . htmlspecialchars($row['nama_kegiatan']) . "</strong> - " . date('d M Y', strtotime($row['tanggal_mulai'])) . " di " . htmlspecialchars($row['tempat']);
                echo "</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>Belum ada kegiatan terbaru.</p>";
        }
    } catch (PDOException $e) {
        echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    }
    echo "</div>";
}
include 'includes/footer.php';
?>