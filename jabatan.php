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
    $nama_jabatan = ''; $deskripsi = '';
    if ($action == 'update' && !empty($id)) {
        $stmt = $pdo->prepare("SELECT * FROM jabatan WHERE id = ?");
        $stmt->execute([$id]);
        $jabatan = $stmt->fetch(PDO::FETCH_ASSOC);
        $nama_jabatan = $jabatan['nama_jabatan']; $deskripsi = $jabatan['deskripsi'];
    }
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama_jabatan = $_POST['nama_jabatan']; $deskripsi = $_POST['deskripsi'];
        try {
            if ($action == 'create') {
                $stmt = $pdo->prepare("INSERT INTO jabatan (nama_jabatan, deskripsi) VALUES (?, ?)");
                $stmt->execute([$nama_jabatan, $deskripsi]);
            } else {
                $stmt = $pdo->prepare("UPDATE jabatan SET nama_jabatan=?, deskripsi=? WHERE id=?");
                $stmt->execute([$nama_jabatan, $deskripsi, $id]);
            }
            header("Location: jabatan.php"); exit();
        } catch(PDOException $e){ die("Error: " . $e->getMessage()); }
    }   
    echo "<h1>" . ucfirst($action) . " Data Jabatan</h1>";
    echo "<form action='jabatan.php?action=$action" . ($action == 'update' ? "&id=$id" : "") . "' method='post'>";
    echo "<div class='form-group'><label>Nama Jabatan</label><input type='text' name='nama_jabatan' value='".htmlspecialchars($nama_jabatan)."' required></div>";
    echo "<div class='form-group'><label>Deskripsi</label><textarea name='deskripsi'>".htmlspecialchars($deskripsi)."</textarea></div>";
    echo "<button type='submit' class='btn btn-success'>Simpan</button> <a href='jabatan.php' class='btn btn-danger'>Batal</a>";
    echo "</form>";
} elseif ($action == 'delete') {
    if (!empty($id)) {
        $stmt = $pdo->prepare("DELETE FROM jabatan WHERE id = ?");
        $stmt->execute([$id]);
    }
    header("Location: jabatan.php"); exit();
} else {
    echo "<h1>Data Jabatan</h1>";
    echo "<a href='jabatan.php?action=create' class='btn btn-success'>Tambah Jabatan Baru</a>";
    echo "<table class='table'>";
    echo "<thead><tr><th>Nama Jabatan</th><th>Deskripsi</th><th>Aksi</th></tr></thead>";
    echo "<tbody>";
    foreach($pdo->query("SELECT * FROM jabatan ORDER BY nama_jabatan") as $row) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['nama_jabatan']) . "</td>";
        echo "<td>" . htmlspecialchars($row['deskripsi']) . "</td>";
        echo "<td class='table-actions'>";
        echo "<a href='jabatan.php?action=update&id=" . $row['id'] . "'>Edit</a> ";
        echo "<a href='jabatan.php?action=delete&id=" . $row['id'] . "' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>Hapus</a>";
        echo "</td>";
        echo "</tr>";
    }
    echo "</tbody></table>";
}
include 'includes/footer.php';
?>