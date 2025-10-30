<?php
require_once 'config.php';
include 'includes/auth_check.php';
if ($_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}
include 'includes/header.php';
 $laporan_type = isset($_GET['type']) ? $_GET['type'] : 'anggota';
if ($laporan_type == 'anggota') {
    echo "<h1>Laporan Data Anggota</h1>";
    $jabatans = $pdo->query("SELECT * FROM jabatan ORDER BY nama_jabatan")->fetchAll(PDO::FETCH_ASSOC);
    $selected_jabatan = isset($_GET['filter_jabatan']) ? $_GET['filter_jabatan'] : '';    
    echo "<form method='get' action='laporan.php'>";
    echo "<input type='hidden' name='type' value='anggota'>";
    echo "<label for='filter_jabatan'>Filter berdasarkan Jabatan:</label>";
    echo "<select name='filter_jabatan' id='filter_jabatan' onchange='this.form.submit()'>";
    echo "<option value=''>-- Semua Jabatan --</option>";
    foreach($jabatans as $jabatan) {
        $selected = ($selected_jabatan == $jabatan['id']) ? 'selected' : '';
        echo "<option value='".$jabatan['id']."' $selected>".htmlspecialchars($jabatan['nama_jabatan'])."</option>";
    }
    echo "</select>";
    echo "</form>";
    echo "<table class='table'>";
    echo "<thead><tr><th>NIK</th><th>Nama</th><th>Tempat, Tanggal Lahir</th><th>Jenis Kelamin</th><th>Alamat</th><th>No. HP</th><th>Jabatan</th></tr></thead>";
    echo "<tbody>";   
    $sql = "SELECT u.*, j.nama_jabatan FROM users u LEFT JOIN jabatan j ON u.id_jabatan = j.id WHERE 1=1";
    $params = [];
    if (!empty($selected_jabatan)) {
        $sql .= " AND u.id_jabatan = ?";
        $params[] = $selected_jabatan;
    }
    $sql .= " ORDER BY u.nama";   
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);   
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['nik']) . "</td>";
        echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
        echo "<td>" . htmlspecialchars($row['tempat_lahir']) . ", " . date('d M Y', strtotime($row['tanggal_lahir'])) . "</td>";
        echo "<td>" . htmlspecialchars($row['jenis_kelamin']) . "</td>";
        echo "<td>" . htmlspecialchars($row['alamat']) . "</td>";
        echo "<td>" . htmlspecialchars($row['no_hp']) . "</td>";
        echo "<td>" . htmlspecialchars($row['nama_jabatan']) . "</td>";
        echo "</tr>";
    }
    echo "</tbody></table>";
} elseif ($laporan_type == 'keuangan') {
    echo "<h1>Laporan Keuangan</h1>";   
    try {
        $stmt = $pdo->query("SELECT SUM(CASE WHEN jenis_transaksi = 'Masuk' THEN jumlah ELSE 0 END) AS total_pemasukan, SUM(CASE WHEN jenis_transaksi = 'Keluar' THEN jumlah ELSE 0 END) AS total_pengeluaran FROM keuangan");
        $laporan = $stmt->fetch(PDO::FETCH_ASSOC);      
        $total_pemasukan = $laporan['total_pemasukan'];
        $total_pengeluaran = $laporan['total_pengeluaran'];
        $saldo_akhir = $total_pemasukan - $total_pengeluaran;
        echo "<div style='font-size: 1.2em;'>";
        echo "<p><strong>Total Pemasukan:</strong> <span style='color: green;'>Rp " . number_format($total_pemasukan, 2, ',', '.') . "</span></p>";
        echo "<p><strong>Total Pengeluaran:</strong> <span style='color: red;'>Rp " . number_format($total_pengeluaran, 2, ',', '.') . "</span></p>";
        echo "<hr>";
        echo "<p><strong>Saldo Akhir:</strong> <span style='font-weight: bold; color: blue;'>Rp " . number_format($saldo_akhir, 2, ',', '.') . "</span></p>";
        echo "</div>";
        echo "<h2 style='margin-top: 30px;'>Detail Transaksi</h2>";
        echo "<table class='table'>";
        echo "<thead><tr><th>Tanggal</th><th>Jenis</th><th>Keterangan</th><th>Jumlah</th></tr></thead>";
        echo "<tbody>";
        foreach($pdo->query("SELECT * FROM keuangan ORDER BY tanggal DESC") as $row) {
            echo "<tr>";
            echo "<td>" . date('d M Y', strtotime($row['tanggal'])) . "</td>";
            echo "<td>" . htmlspecialchars($row['jenis_transaksi']) . "</td>";
            echo "<td>" . htmlspecialchars($row['keterangan']) . "</td>";
            echo "<td style='text-align: right; color: " . ($row['jenis_transaksi'] == 'Masuk' ? 'green' : 'red') . ";'>Rp " . number_format($row['jumlah'], 2, ',', '.') . "</td>";
            echo "</tr>";
        }
        echo "</tbody></table>";
    } catch(PDOException $e) {
        echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    }
}
include 'includes/footer.php';
?>