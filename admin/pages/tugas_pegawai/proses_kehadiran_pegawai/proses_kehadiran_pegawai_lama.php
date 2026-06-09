<?php
// Pastikan user login sebagai pegawai
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'pegawai') {
    echo "
    <script>
        alert('Akses ditolak!');
        window.location.href='./';
    </script>";
    exit();
}

date_default_timezone_set('Asia/Makassar'); // Set zona waktu WITA

if (isset($_GET['q']) && $_GET['q'] === 'proses_kehadiran_pegawai') {
    $surat_id = $_POST['surat_id'];
    $lat = $_POST['lat'];
    $lng = $_POST['lng'];
    $waktu = date('Y-m-d H:i:s');

    // Cek apakah data kehadiran sudah ada
    $cek = $conn->prepare("SELECT id FROM kehadiran_petugas WHERE surat_id = ? AND user_id = ?");
    $cek->bind_param("ii", $surat_id, $user_id);
    $cek->execute();
    $result = $cek->get_result();

    if ($result->num_rows > 0) {
        // Jika sudah ada, update
        $update = $conn->prepare("UPDATE kehadiran_petugas SET status = 'hadir', lat = ?, lng = ?, waktu = ? WHERE surat_id = ? AND user_id = ?");
        $update->bind_param("ddsii", $lat, $lng, $waktu, $surat_id, $user_id);
        $update->execute();
    } else {
        // Jika belum ada, insert
        $insert = $conn->prepare("INSERT INTO kehadiran_petugas (surat_id, user_id, status, lat, lng, waktu) VALUES (?, ?, 'hadir', ?, ?, ?)");
        $insert->bind_param("iidds", $surat_id, $user_id, $lat, $lng, $waktu);
        $insert->execute();
    }

    echo "
    <script>
        alert('Kehadiran berhasil dikonfirmasi!');
        window.location.href='?q=tugas_pegawai';
    </script>";
    exit();
}
