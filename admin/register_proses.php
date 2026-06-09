<?php
include 'conf/conf.php';

$username = trim($_POST['username']);
$name     = trim($_POST['name']);
$email    = trim($_POST['email']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role     = $_POST['role'];

// Cek username/email
$cek = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
$cek->bind_param("ss", $username, $email);
$cek->execute();
$cek->store_result();

if ($cek->num_rows > 0) {
    $message = "Username atau Email sudah terdaftar!";
    $status = "error";
} else {
    $stmt = $conn->prepare("INSERT INTO users (username, name, email, password, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $username, $name, $email, $password, $role);

    if ($stmt->execute()) {
        $message = "Akun berhasil dibuat. Silakan login.";
        $status = "success";
    } else {
        $message = "Terjadi kesalahan. Silakan coba lagi.";
        $status = "error";
    }
}
?>

<!-- Tampilkan SweetAlert -->
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Proses Registrasi</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <script>
        Swal.fire({
            icon: '<?= $status ?>',
            title: '<?= $status === "success" ? "Registrasi Berhasil!" : "Registrasi Gagal!" ?>',
            text: '<?= $message ?>',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = "<?= $status === 'success' ? './' : 'register' ?>";
        });
    </script>
</body>

</html>