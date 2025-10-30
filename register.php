<?php
require_once 'config.php';
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
 $error = '';
 $success = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nik = trim($_POST['nik']);
    $nama = trim($_POST['nama']);
    $tempat_lahir = trim($_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = trim($_POST['alamat']);
    $no_hp = trim($_POST['no_hp']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    if (empty($nik) || empty($nama) || empty($password) || empty($password_confirm)) {
        $error = "NIK, Nama, dan Password wajib diisi.";
    } elseif ($password !== $password_confirm) {
        $error = "Konfirmasi password tidak cocok.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE nik = :nik");
            $stmt->bindParam(':nik', $nik);
            $stmt->execute();
            if ($stmt->rowCount() > 0) {
                $error = "NIK sudah terdaftar. Silakan gunakan NIK lain atau login.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (nik, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, no_hp, password) VALUES (:nik, :nama, :tempat_lahir, :tanggal_lahir, :jenis_kelamin, :alamat, :no_hp, :password)";
                $stmt = $pdo->prepare($sql);
                $stmt->bindParam(':nik', $nik);
                $stmt->bindParam(':nama', $nama);
                $stmt->bindParam(':tempat_lahir', $tempat_lahir);
                $stmt->bindParam(':tanggal_lahir', $tanggal_lahir);
                $stmt->bindParam(':jenis_kelamin', $jenis_kelamin);
                $stmt->bindParam(':alamat', $alamat);
                $stmt->bindParam(':no_hp', $no_hp);
                $stmt->bindParam(':password', $hashed_password);
                $stmt->execute();
                header("Location: login.php?status=registered");
                exit();
            }
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>
<?php include 'includes/header.php'; ?>
<div class="login-container">
    <h2>Registrasi Anggota Baru</h2>
    <?php if (!empty($error)): ?>
        <p style="color: red; text-align: center;"><?php echo $error; ?></p>
    <?php endif; ?>
    <form action="register.php" method="post">
        <div class="form-group">
            <label for="nik">NIK / Nomor Anggota</label>
            <input type="text" id="nik" name="nik" value="" required>
        </div>
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" value="" required>
        </div>
        <div class="form-group">
            <label for="tempat_lahir">Tempat Lahir</label>
            <input type="text" id="tempat_lahir" name="tempat_lahir" value="">
        </div>
        <div class="form-group">
            <label for="tanggal_lahir">Tanggal Lahir</label>
            <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="">
        </div>
        <div class="form-group">
            <label for="jenis_kelamin">Jenis Kelamin</label>
            <select id="jenis_kelamin" name="jenis_kelamin">
                <option value="Laki-laki" <?php echo (isset($jenis_kelamin) && $jenis_kelamin=='Laki-laki')?'selected':''; ?>>Laki-laki</option>
                <option value="Perempuan" <?php echo (isset($jenis_kelamin) && $jenis_kelamin=='Perempuan')?'selected':''; ?>>Perempuan</option>
            </select>
        </div>
        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat"></textarea>
        </div>
        <div class="form-group">
            <label for="no_hp">Nomor HP</label>
            <input type="text" id="no_hp" name="no_hp" value="">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="password_confirm">Konfirmasi Password</label>
            <input type="password" id="password_confirm" name="password_confirm" required>
        </div>
        <button type="submit" class="btn btn-success">Daftar Sekarang</button>
    </form>
    <p style="margin-top: 15px; text-align: center;">
        Sudah punya akun? <a href="login.php">Login di sini</a>
    </p>
</div>
<?php include 'includes/footer.php'; ?>