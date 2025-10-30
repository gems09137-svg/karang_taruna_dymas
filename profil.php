<?php
require_once 'config.php';
include 'includes/auth_check.php';
include 'includes/header.php';
if ($_SESSION['role'] != 'anggota') {
    header("Location: index.php");
    exit();
}
 $user_id = $_SESSION['user_id'];
 $message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    try {
        $sql_update = "UPDATE users SET nama=:nama, tempat_lahir=:tempat_lahir, tanggal_lahir=:tanggal_lahir, jenis_kelamin=:jenis_kelamin, alamat=:alamat, no_hp=:no_hp";
        $params = [
            ':nama' => $nama,
            ':tempat_lahir' => $tempat_lahir,
            ':tanggal_lahir' => $tanggal_lahir,
            ':jenis_kelamin' => $jenis_kelamin,
            ':alamat' => $alamat,
            ':no_hp' => $no_hp,
            ':id' => $user_id
        ];
        if (!empty($password_baru)) {
            $stmt = $pdo->prepare("SELECT password FROM users WHERE id = :id");
            $stmt->bindParam(':id', $user_id);
            $stmt->execute();
            $user = $stmt->fetch();
            if (password_verify($password_lama, $user['password'])) {
                $hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);
                $sql_update .= ", password=:password";
                $params[':password'] = $hashed_password;
            } else {
                $message = "<p style='color:red;'>Password lama salah. Password tidak diubah.</p>";
            }
        }
        $sql_update .= " WHERE id=:id";
        $stmt = $pdo->prepare($sql_update);
        $stmt->execute($params);
        if (empty($message)) {
            $message = "<p style='color:green;'>Profil berhasil diperbarui.</p>";
            $_SESSION['nama'] = $nama;
        }
    } catch(PDOException $e) {
        $message = "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
    }
}
 $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
 $stmt->bindParam(':id', $user_id);
 $stmt->execute();
 $user = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<h1>Profil Saya</h1>
<?php echo $message; ?>
<form action="profil.php" method="post">
    <div class="form-group">
        <label>NIK</label>
        <input type="text" value="<?php echo htmlspecialchars($user['nik']); ?>" disabled>
    </div>
    <div class="form-group">
        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
    </div>
    <div class="form-group">
        <label for="tempat_lahir">Tempat Lahir</label>
        <input type="text" id="tempat_lahir" name="tempat_lahir" value="<?php echo htmlspecialchars($user['tempat_lahir']); ?>">
    </div>
    <div class="form-group">
        <label for="tanggal_lahir">Tanggal Lahir</label>
        <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?php echo htmlspecialchars($user['tanggal_lahir']); ?>">
    </div>
    <div class="form-group">
        <label for="jenis_kelamin">Jenis Kelamin</label>
        <select id="jenis_kelamin" name="jenis_kelamin">
            <option value="Laki-laki" <?php echo ($user['jenis_kelamin'] == 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
            <option value="Perempuan" <?php echo ($user['jenis_kelamin'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
        </select>
    </div>
    <div class="form-group">
        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat"><?php echo htmlspecialchars($user['alamat']); ?></textarea>
    </div>
    <div class="form-group">
        <label for="no_hp">Nomor HP</label>
        <input type="text" id="no_hp" name="no_hp" value="<?php echo htmlspecialchars($user['no_hp']); ?>">
    </div>
    <hr>
    <h3>Ubah Password</h3>
    <p style='font-size:0.9em; color:#666;'>Kosongkan jika tidak ingin mengubah password.</p>
    <div class="form-group">
        <label for="password_lama">Password Lama</label>
        <input type="password" id="password_lama" name="password_lama">
    </div>
    <div class="form-group">
        <label for="password_baru">Password Baru</label>
        <input type="password" id="password_baru" name="password_baru">
    </div>

    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
</form>
<?php include 'includes/footer.php'; ?>