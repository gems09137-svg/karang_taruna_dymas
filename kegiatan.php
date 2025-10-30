<?php
require_once 'config.php';
include 'includes/auth_check.php';
include 'includes/header.php';
 $action = isset($_GET['action']) ? $_GET['action'] : 'read';
 $id = isset($_GET['id']) ? $_GET['id'] : '';
 $isAdmin = ($_SESSION['role'] == 'admin');

if ($isAdmin && ($action == 'create' || $action == 'update')) {
    $nama_kegiatan = ''; $tanggal_mulai = ''; $tanggal_selesai = ''; $tempat = ''; $deskripsi = '';
    if ($action == 'update' && !empty($id)) {
        $stmt = $pdo->prepare("SELECT * FROM kegiatan WHERE id = ?");
        $stmt->execute([$id]);
        $kegiatan = $stmt->fetch(PDO::FETCH_ASSOC);
        extract($kegiatan);
    }
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        extract($_POST);
        try {
            if ($action == 'create') {
                $stmt = $pdo->prepare("INSERT INTO kegiatan (nama_kegiatan, tanggal_mulai, tanggal_selesai, tempat, deskripsi) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$nama_kegiatan, $tanggal_mulai, $tanggal_selesai, $tempat, $deskripsi]);
            } else {
                $stmt = $pdo->prepare("UPDATE kegiatan SET nama_kegiatan=?, tanggal_mulai=?, tanggal_selesai=?, tempat=?, deskripsi=? WHERE id=?");
                $stmt->execute([$nama_kegiatan, $tanggal_mulai, $tanggal_selesai, $tempat, $deskripsi, $id]);
            }
            header("Location: kegiatan.php"); exit();
        } catch(PDOException $e){ die("Error: " . $e->getMessage()); }
    }
    echo "<h1>" . ucfirst($action) . " Data Kegiatan</h1>";
    echo "<form action='kegiatan.php?action=$action" . ($action == 'update' ? "&id=$id" : "") . "' method='post'>";
    echo "<div class='form-group'><label>Nama Kegiatan</label><input type='text' name='nama_kegiatan' value='".htmlspecialchars($nama_kegiatan)."' required></div>";
    echo "<div class='form-group'><label>Tanggal Mulai</label><input type='date' name='tanggal_mulai' value='".htmlspecialchars($tanggal_mulai)."' required></div>";
    echo "<div class='form-group'><label>Tanggal Selesai</label><input type='date' name='tanggal_selesai' value='".htmlspecialchars($tanggal_selesai)."' required></div>";
    echo "<div class='form-group'><label>Tempat</label><input type='text' name='tempat' value='".htmlspecialchars($tempat)."' required></div>";
    echo "<div class='form-group'><label>Deskripsi</label><textarea name='deskripsi'>".htmlspecialchars($deskripsi)."</textarea></div>";
    echo "<button type='submit' class='btn btn-success'>Simpan</button> <a href='kegiatan.php' class='btn btn-danger'>Batal</a>";
    echo "</form>";
} elseif ($isAdmin && $action == 'delete') {
    if (!empty($id)) {
        $stmt = $pdo->prepare("DELETE FROM kegiatan WHERE id = ?");
        $stmt->execute([$id]);
    }
    header("Location: kegiatan.php"); exit();
} else {
    echo "<h1>Daftar Kegiatan</h1>";
    if ($isAdmin) {
        echo "<a href='kegiatan.php?action=create' class='btn btn-success'>Tambah Kegiatan Baru</a>";
    }
    echo "<table class='table'>";
    echo "<thead><tr><th>Nama Kegiatan</th><th>Tanggal Mulai</th><th>Tanggal Selesai</th><th>Tempat</th><th>Deskripsi</th>";
    if ($isAdmin) echo "<th>Aksi</th>";
    echo "</tr></thead>";
    echo "<tbody>";
    foreach($pdo->query("SELECT * FROM kegiatan ORDER BY tanggal_mulai DESC") as $row) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['nama_kegiatan']) . "</td>";
        echo "<td>" . date('d M Y', strtotime($row['tanggal_mulai'])) . "</td>";
        echo "<td>" . date('d M Y', strtotime($row['tanggal_selesai'])) . "</td>";
        echo "<td>" . htmlspecialchars($row['tempat']) . "</td>";
        echo "<td>" . htmlspecialchars($row['deskripsi']) . "</td>";
        if ($isAdmin) {
            echo "<td class='table-actions'>";
            echo "<a href='kegiatan.php?action=update&id=" . $row['id'] . "'>Edit</a> ";
            echo "<a href='kegiatan.php?action=delete&id=" . $row['id'] . "' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>Hapus</a>";
            echo "</td>";
        }
        echo "</tr>";
    }
    echo "</tbody></table>";
}
include 'includes/footer.php';
?>