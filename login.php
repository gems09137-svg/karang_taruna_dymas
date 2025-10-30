<?php
require_once 'config.php';
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
 $error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nik = $_POST['nik'];
    $password = $_POST['password'];
    try {
        $sql = "SELECT * FROM users WHERE nik = :nik";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':nik', $nik);
        $stmt->execute();
        if ($stmt->rowCount() == 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['role'] = $user['role'];
                header("Location: index.php");
                exit();
            } else {
                $error = "Password salah.";
            }
        } else {
            $error = "NIK tidak ditemukan.";
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>
<?php include 'includes/header.php'; ?>
<div class="login-container">
    <h2>Login Karang Taruna</h2>
    <?php if (isset($_GET['status']) && $_GET['status'] == 'registered'): ?>
        <p style="color: green; text-align: center;">Registrasi berhasil! Silakan login.</p>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <p style="color: red; text-align: center;"><?php echo $error; ?></p>
    <?php endif; ?>
    <form action="login.php" method="post">
        <div class="form-group">
            <label for="nik">NIK / Nomor Anggota</label>
            <input type="text" id="nik" name="nik" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-success">Login</button>
    </form>
    <p style="margin-top: 15px; text-align: center;">
        <small>Admin: NIK=ADMIN001, password=admin123</small><br>
        Belum punya akun? <a href="register.php">Daftar di sini</a>
    </p>
</div>
<?php include 'includes/footer.php'; ?>