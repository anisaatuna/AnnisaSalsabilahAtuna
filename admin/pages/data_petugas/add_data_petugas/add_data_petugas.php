<?php
if (isset($_GET['q']) && $_GET['q'] === 'add_data_petugas') {
    $user_id = $_POST['user_id'];
    $pangkat = $_POST['pangkat'];
    $jabatan = $_POST['jabatan'];

    // Cek apakah sudah ada data sebelumnya
    $cek = $conn->query("SELECT user_id FROM pegawai_detail WHERE user_id = $user_id");
    if ($cek->num_rows > 0) {
        $status = "warning";
        $message = "Data sudah ada. Gunakan form Edit.";
    } else {
        $stmt = $conn->prepare("INSERT INTO pegawai_detail (user_id, pangkat, jabatan) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $pangkat, $jabatan);
        $success = $stmt->execute();

        $status = $success ? "success" : "error";
        $message = $success ? "Data berhasil ditambahkan." : "Gagal menambahkan data.";
    }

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
