<?php
if (isset($_GET['q']) && $_GET['q'] === 'delete_monitoring' && isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus dari surat_petugas dulu jika tidak ada ON DELETE CASCADE
    $conn->query("DELETE FROM surat_petugas WHERE surat_id = $id");

    // Lalu hapus suratnya
    $delete = $conn->query("DELETE FROM surat_tugas WHERE id = $id");

    if ($delete) {
        $status = "success";
        $message = "Surat berhasil dihapus.";
    } else {
        $status = "error";
        $message = "Gagal menghapus surat.";
    }

    echo "
    <script>
        Swal.fire({
            icon: '$status',
            title: '$message',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = '?q=monitoring';
        });
    </script>";
    exit();
}
