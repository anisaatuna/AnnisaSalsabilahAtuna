<?php
if (isset($_GET['q']) && $_GET['q'] === 'add_user_account') {
    $name     = $_POST['name'];
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO users (name, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $username, $email, $password, $role);

    if ($stmt->execute()) {
        $status = "success";
        $message = "User berhasil ditambahkan!";
    } else {
        $status = "error";
        $message = "Gagal menambahkan user.";
    }

    echo "
    <script>
        Swal.fire({
            icon: '$status',
            title: '$message',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = '?q=user_account';
        });
    </script>";
    exit();
}
