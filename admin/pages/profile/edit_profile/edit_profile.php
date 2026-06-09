<?php
if (isset($_GET['q']) && $_GET['q'] === 'edit_profile' && isset($_POST['name'], $_POST['username'], $_POST['email'])) {
    $id       = $_SESSION['id'];
    $name     = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);

    // Update ke database
    $stmt = $conn->prepare("UPDATE users SET name = ?, username = ?, email = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $username, $email, $id);

    if ($stmt->execute()) {
        // Update session juga
        $_SESSION['name']     = $name;
        $_SESSION['username'] = $username;
        $_SESSION['email']    = $email;
        $status  = "success";
        $message = "Profil berhasil diperbarui!";
    } else {
        $status  = "error";
        $message = "Gagal memperbarui profil.";
    }

    echo "
    <script>
        Swal.fire({
            icon: '$status',
            title: '$message',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = '?q=profile';
        });
    </script>";
    exit();
}
