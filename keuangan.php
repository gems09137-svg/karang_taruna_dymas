<?php
require_once 'config.php';
include 'includes/auth_check.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}
include 'includes/header.php';
 $action = isset($_GET['action']) ? $_GET['action'] : 'read';
 $id = isset($_GET['id']) ? $_GET['id'] : '';

if ($action == 'create' || $action == 'update') {
    $tanggal = date('Y-m-d'); $jenis_transaksi = 'Masuk'; $keterangan = ''; $jumlah = ''; $id_user = '';
    if ($action == 'update' && !empty($id)) {
        $stmt = $pdo->prepare("SELECT * FROM keuangan WHERE id = ?");
        $stmt->execute([$id]);
        $keuangan = $stmt->fetch(PDO::FETCH_ASSOC);
        extract($keuangan);
    }
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        extract($_POST);
        $jumlah = str_replace('.', '', $jumlah);
        try {
            if ($action == 'create') {
                $stmt = $pdo->prepare("INSERT INTO keuangan (tanggal, jenis_transaksi, keterangan, jumlah, id_user) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$tanggal, $jenis_transaksi, $keterangan, $jumlah, $id_user ?: null]);
            } else {
                $stmt = $pdo->prepare("UPDATE keuangan SET tanggal=?, jenis_transaksi=?, keterangan=?, jumlah=?, id_user=? WHERE id=?");
                $stmt->execute([$tanggal, $jenis_transaksi, $keterangan, $jumlah, $id_user ?: null, $id]);
            }
            header("Location: keuangan.php"); exit();
        } catch(PDOException $e){ die("Error: " . $e->getMessage()); }
    }   
    echo "<h1>" . ucfirst($action) . " Data Keuangan</h1>";
    echo "<form action='keuangan.php?action=$action" . ($action == 'update' ? "&id=$id" : "") . "' method='post'>";
    echo "<div class='form-group'><label>Tanggal</label><input type='date' name='tanggal' value='".htmlspecialchars($tanggal)."' required></div>";
    echo "<div class='form-group'><label>Jenis Transaksi</label><select name='jenis_transaksi'><option value='Masuk' ".($jenis_transaksi=='Masuk'?'selected':'').">Pemasukan</option><option value='Keluar' ".($jenis_transaksi=='Keluar'?'selected':'').">Pengeluaran</option></select></div>";
    echo "<div class='form-group'><label>Keterangan</label><textarea name='keterangan' required>".htmlspecialchars($keterangan)."</textarea></div>";
    echo "<div class='form-group'><label>Jumlah (Rp)</label><input type='text' name='jumlah' value='".htmlspecialchars($jumlah)."' required></div>";
    echo "<div class='form-group'><label>Dari/Untuk Anggota (Opsional)</label><select name='id_user'><option value=''>-- Umum --</option>";
    foreach($pdo->query("SELECT id, nama FROM users WHERE role='anggota' ORDER BY nama") as $user) {
        echo "<option value='".$user['id']."' ".($id_user==$user['id']?'selected':'').">".htmlspecialchars($user['nama'])."</option>";
    }
    echo "</select></div>";
    echo "<button type='submit' class='btn btn-success'>Simpan</button> <a href='keuangan.php' class='btn btn-danger'>Batal</a>";
    echo "</form>";
} elseif ($action == 'delete') {
    if (!empty($id)) {
        $stmt = $pdo->prepare("DELETE FROM keuangan WHERE id = ?");
        $stmt->execute([$id]);
    }
    header("Location: keuangan.php"); exit();
} else {
    echo "<h1>Data Keuangan (Kas)</h1>";
    echo "<a href='keuangan.php?action=create' class='btn btn-success'>Tambah Transaksi Baru</a>";
    echo "<table class='table'>";
    echo "<thead><tr><th>Tanggal</th><th>Jenis</th><th>Keterangan</th><th>Jumlah</th><th>Anggota</th><th>Aksi</th></tr></thead>";
    echo "<tbody>";
    $sql = "SELECT k.*, u.nama FROM keuangan k LEFT JOIN users u ON k.id_user = u.id ORDER BY k.tanggal DESC";
    foreach($pdo->query($sql) as $row) {
        echo "<tr>";
        echo "<td>" . date('d M Y', strtotime($row['tanggal'])) . "</td>";
        echo "<td>" . htmlspecialchars($row['jenis_transaksi']) . "</td>";
        echo "<td>" . htmlspecialchars($row['keterangan']) . "</td>";
        echo "<td style='text-align: right; color: " . ($row['jenis_transaksi'] == 'Masuk' ? 'green' : 'red') . ";'>Rp " . number_format($row['jumlah'], 2, ',', '.') . "</td>";
        echo "<td>" . htmlspecialchars($row['nama'] ?: '-') . "</td>";
        echo "<td class='table-actions'>";
        echo "<a href='keuangan.php?action=update&id=" . $row['id'] . "'>Edit</a> ";
        echo "<a href='keuangan.php?action=delete&id=" . $row['id'] . "' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>Hapus</a>";
        echo "</td>";
        echo "</tr>";
    }
    echo "</tbody></table>";
}
include 'includes/footer.php';
?>