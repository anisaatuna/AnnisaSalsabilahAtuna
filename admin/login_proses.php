<?php
session_start();
include 'conf/conf.php';

$usernameOrEmail = trim($_POST['email-username']);
$password        = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
$stmt->bind_param("ss", $usernameOrEmail, $usernameOrEmail);
$stmt->execute();
$result = $stmt->get_result();

$status = "";
$message = "";

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        // Set session
        $_SESSION['id']       = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['name']     = $user['name'];
        $_SESSION['email']    = $user['email'];
        $_SESSION['role']     = $user['role'];
        $_SESSION['path_photo'] = $user['path_photo'];

        $status = "success";
        $message = "Selamat datang, " . $user['name'] . "!";
    } else {
        $status = "error";
        $message = "Password salah!";
    }
} else {
    $status = "error";
    $message = "Akun tidak ditemukan!";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login Status</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <script>
        Swal.fire({
            icon: '<?= $status ?>',
            title: '<?= $status === "success" ? "Login Berhasil!" : "Login Gagal!" ?>',
            text: '<?= $message ?>',
            confirmButtonText: 'OK'
        }).then(() => {
            <?php if ($status === "success") : ?>
                window.location.href = "index";
            <?php else : ?>
                window.location.href = "./";
            <?php endif; ?>
        });
    </script>
</body>

</html>