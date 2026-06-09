<?php
session_start();
session_unset();  // Hapus semua variabel session
session_destroy(); // Hancurkan session
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Logout</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil Logout!',
            text: 'Anda telah keluar dari sistem.',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = './';
        });
    </script>
</body>

</html>