<?php
if (isset($_GET['q']) && $_GET['q'] === 'delete_data_petugas' && isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Cek apakah data benar-benar ada sebelum dihapus
    $cek = $conn->query("SELECT * FROM pegawai_detail WHERE user_id = $id");
    if ($cek->num_rows === 0) {
        echo "
        <script>
            Swal.fire({
                icon: 'info',
                title: 'Data tidak ditemukan atau sudah dihapus.',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = '?q=data_petugas';
            });
        </script>";
        exit();
    }

    // Lanjutkan penghapusan
    $delete = $conn->query("DELETE FROM pegawai_detail WHERE user_id = $id");

    if ($delete) {
        echo "
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Data berhasil dihapus.',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = '?q=data_petugas';
            });
        </script>";
    } else {
        echo "
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal menghapus data!',
                text: '" . addslashes($conn->error) . "',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = '?q=data_petugas';
            });
        </script>";
    }
    exit();
}