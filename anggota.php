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
    $nik = ''; $nama = ''; $tempat_lahir = ''; $tanggal_lahir = ''; $jenis_kelamin = 'Laki-laki'; $alamat = ''; $no_hp = ''; $id_jabatan = '';
    if ($action == 'update' && !empty($id)) {
        try {
            $sql = "SELECT * FROM users WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $nik = $user['nik']; $nama = $user['nama']; $tempat_lahir = $user['tempat_lahir']; $tanggal_lahir = $user['tanggal_lahir']; $jenis_kelamin = $user['jenis_kelamin']; $alamat = $user['alamat']; $no_hp = $user['no_hp']; $id_jabatan = $user['id_jabatan'];
        } catch(PDOException $e){ die("Error: " . $e->getMessage()); }
    }
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nik = $_POST['nik']; $nama = $_POST['nama']; $tempat_lahir = $_POST['tempat_lahir']; $tanggal_lahir = $_POST['tanggal_lahir']; $jenis_kelamin = $_POST['jenis_kelamin']; $alamat = $_POST['alamat']; $no_hp = $_POST['no_hp']; $id_jabatan = $_POST['id_jabatan'];
        $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;
        try {
            if ($action == 'create') {
                $sql = "INSERT INTO users (nik, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, no_hp, id_jabatan, password, role) VALUES (:nik, :nama, :tempat_lahir, :tanggal_lahir, :jenis_kelamin, :alamat, :no_hp, :id_jabatan, :password, 'anggota')";
                $stmt = $pdo->prepare($sql);
                $stmt->bindParam(':password', $password);
            } else {
                $sql = "UPDATE users SET nik=:nik, nama=:nama, tempat_lahir=:tempat_lahir, tanggal_lahir=:tanggal_lahir, jenis_kelamin=:jenis_kelamin, alamat=:alamat, no_hp=:no_hp, id_jabatan=:id_jabatan";
                if ($password) {
                    $sql .= ", password=:password";
                }
                $sql .= " WHERE id=:id";
                $stmt = $pdo->prepare($sql);
                $stmt->bindParam(':id', $id);
                if ($password) {
                    $stmt->bindParam(':password', $password);
                }
            }
            $stmt->bindParam(':nik', $nik);
            $stmt->bindParam(':nama', $nama);
            $stmt->bindParam(':tempat_lahir', $tempat_lahir);
            $stmt->bindParam(':tanggal_lahir', $tanggal_lahir);
            $stmt->bindParam(':jenis_kelamin', $jenis_kelamin);
            $stmt->bindParam(':alamat', $alamat);
            $stmt->bindParam(':no_hp', $no_hp);
            $stmt->bindParam(':id_jabatan', $id_jabatan);
            $stmt->execute();
            header("Location: anggota.php");
            exit();
        } catch(PDOException $e){ die("Error: " . $e->getMessage()); }
    }
    echo "<h1>" . ucfirst($action) . " Data Anggota</h1>";
    echo "<form action='anggota.php?action=$action" . ($action == 'update' ? "&id=$id" : "") . "' method='post'>";
    echo "<div class='form-group'><label>NIK</label><input type='text' name='nik' value='".htmlspecialchars($nik)."' required></div>";
    echo "<div class='form-group'><label>Nama</label><input type='text' name='nama' value='".htmlspecialchars($nama)."' required></div>";
    echo "<div class='form-group'><label>Tempat Lahir</label><input type='text' name='tempat_lahir' value='".htmlspecialchars($tempat_lahir)."'></div>";
    echo "<div class='form-group'><label>Tanggal Lahir</label><input type='date' name='tanggal_lahir' value='".htmlspecialchars($tanggal_lahir)."'></div>";
    echo "<div class='form-group'><label>Jenis Kelamin</label><select name='jenis_kelamin'><option value='Laki-laki' ".($jenis_kelamin=='Laki-laki'?'selected':'').">Laki-laki</option><option value='Perempuan' ".($jenis_kelamin=='Perempuan'?'selected':'').">Perempuan</option></select></div>";
    echo "<div class='form-group'><label>Alamat</label><textarea name='alamat'>".htmlspecialchars($alamat)."</textarea></div>";
    echo "<div class='form-group'><label>No. HP</label><input type='text' name='no_hp' value='".htmlspecialchars($no_hp)."'></div>";
    echo "<div class='form-group'><label>Jabatan</label><select name='id_jabatan'>";
    $jabatans = $pdo->query("SELECT * FROM jabatan")->fetchAll(PDO::FETCH_ASSOC);
    foreach($jabatans as $jabatan) {
        echo "<option value='".$jabatan['id']."' ".($id_jabatan==$jabatan['id']?'selected':'').">".htmlspecialchars($jabatan['nama_jabatan'])."</option>";
    }
    echo "</select></div>";
    echo "<div class='form-group'><label>Password " . ($action == 'update' ? '(Kosongkan jika tidak diubah)' : '') . "</label><input type='password' name='password'></div>";
    echo "<button type='submit' class='btn btn-success'>Simpan</button> <a href='anggota.php' class='btn btn-danger'>Batal</a>";
    echo "</form>";
} elseif ($action == 'delete') {
    if (!empty($id)) {
        try {
            $sql = "DELETE FROM users WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
        } catch(PDOException $e){ die("Error: " . $e->getMessage()); }
    }
    header("Location: anggota.php");
    exit();
} else {
    echo "<h1>Data Anggota</h1>";
    echo "<a href='anggota.php?action=create' class='btn btn-success'>Tambah Anggota Baru</a>";
    echo "<table class='table'>";
    echo "<thead><tr><th>NIK</th><th>Nama</th><th>Jenis Kelamin</th><th>No. HP</th><th>Jabatan</th><th>Aksi</th></tr></thead>";
    echo "<tbody>";
    try {
        $sql = "SELECT u.*, j.nama_jabatan FROM users u LEFT JOIN jabatan j ON u.id_jabatan = j.id ORDER BY u.nama";
        $stmt = $pdo->query($sql);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['nik']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
            echo "<td>" . htmlspecialchars($row['jenis_kelamin']) . "</td>";
            echo "<td>" . htmlspecialchars($row['no_hp']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_jabatan']) . "</td>";
            echo "<td class='table-actions'>";
            echo "<a href='anggota.php?action=update&id=" . $row['id'] . "'>Edit</a> ";
            echo "<a href='anggota.php?action=delete&id=" . $row['id'] . "' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>Hapus</a>";
            echo "</td>";
            echo "</tr>";
        }
    } catch(PDOException $e){ echo "<tr><td colspan='6'>Error: " . $e->getMessage() . "</td></tr>"; }
    echo "</tbody></table>";
}
include 'includes/footer.php';
?>