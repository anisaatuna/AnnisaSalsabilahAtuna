<?php
if (isset($_GET['q']) && $_GET['q'] === 'edit_data_petugas') {
    $user_id = $_POST['user_id'];
    $pangkat = $_POST['pangkat'];
    $jabatan = $_POST['jabatan'];

    // Gunakan REPLACE agar bisa insert jika belum ada, dan update jika sudah
    $stmt = $conn->prepare("
        INSERT INTO pegawai_detail (user_id, pangkat, jabatan)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE pangkat = VALUES(pangkat), jabatan = VALUES(jabatan)
    ");
    $stmt->bind_param("iss", $user_id, $pangkat, $jabatan);
    $success = $stmt->execute();

    $status = $success ? "success" : "error";
    $message = $success ? "Data berhasil diperbarui." : "Gagal memperbarui data.";

    echo "
    <script>
        Swal.fire({
            icon: '$status',
            title: '$message',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = '?q=data_petugas';
        });
    </script>";
    exit();
}
