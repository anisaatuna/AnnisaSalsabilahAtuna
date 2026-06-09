<?php
if (isset($_GET['q']) && $_GET['q'] === 'edit_user_account') {
    $id       = $_POST['id'];
    $name     = $_POST['name'];
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $role     = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET name = ?, username = ?, email = ?, role = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $name, $username, $email, $role, $id);

    if ($stmt->execute()) {
        $status = "success";
        $message = "User berhasil diperbarui!";
    } else {
        $status = "error";
        $message = "Gagal memperbarui user.";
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
