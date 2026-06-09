<?php
if (isset($_GET['q']) && $_GET['q'] === 'delete_user_account' && isset($_GET['id'])) {
    $id = $_GET['id'];

    // Cegah menghapus diri sendiri
    if ($id == $_SESSION['id']) {
        $status = "warning";
        $message = "Tidak bisa menghapus akun sendiri!";
    } else {
        // Ambil path foto
        $get = $conn->prepare("SELECT path_photo FROM users WHERE id = ?");
        $get->bind_param("i", $id);
        $get->execute();
        $result = $get->get_result()->fetch_assoc();
        $foto = $result['path_photo'];

        // Hapus user
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            // Hapus file foto jika ada
            if (!empty($foto) && file_exists($foto) && $foto !== 'assets/img/avatars/default.png') {
                unlink($foto);
            }
            $status = "success";
            $message = "User berhasil dihapus!";
        } else {
            $status = "error";
            $message = "Gagal menghapus user.";
        }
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
