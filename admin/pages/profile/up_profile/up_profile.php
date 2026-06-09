<?php
if (isset($_GET['q']) && $_GET['q'] === 'up_profile' && isset($_FILES['foto'])) {
    $id_user = $_SESSION['id'];
    $foto    = $_FILES['foto'];

    $targetDir  = "uploads/";
    $fileName   = basename($foto["name"]);
    $fileType   = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $fileSize   = $foto["size"];
    $allowed    = ['jpg', 'jpeg', 'png'];
    $maxSize    = 800 * 1024; // 800KB

    // Validasi ekstensi & ukuran
    if (!in_array($fileType, $allowed)) {
        $status = "error";
        $message = "Format file harus JPG, JPEG, atau PNG.";
    } elseif ($fileSize > $maxSize) {
        $status = "error";
        $message = "Ukuran file maksimal 800KB.";
    } else {
        // Ambil foto lama dari database
        $query = $conn->prepare("SELECT path_photo FROM users WHERE id = ?");
        $query->bind_param("i", $id_user);
        $query->execute();
        $result = $query->get_result();
        $oldPath = '';
        if ($result && $result->num_rows > 0) {
            $oldPath = $result->fetch_assoc()['path_photo'];
        }

        // Rename file unik
        $newName = "user_" . $id_user . "_" . time() . "." . $fileType;
        $targetFile = $targetDir . $newName;

        if (move_uploaded_file($foto["tmp_name"], $targetFile)) {
            // Hapus foto lama jika ada dan bukan default
            if (!empty($oldPath) && file_exists($oldPath) && $oldPath !== 'assets/img/avatars/default.png') {
                unlink($oldPath);
            }

            // Update database
            $stmt = $conn->prepare("UPDATE users SET path_photo = ? WHERE id = ?");
            $stmt->bind_param("si", $targetFile, $id_user);
            if ($stmt->execute()) {
                $_SESSION['path_photo'] = $targetFile;
                $status = "success";
                $message = "Foto berhasil diunggah!";
            } else {
                $status = "error";
                $message = "Gagal menyimpan ke database.";
            }
        } else {
            $status = "error";
            $message = "Gagal mengunggah file.";
        }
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
