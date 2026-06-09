<?php
if (isset($_GET['q']) && $_GET['q'] === 'edit_monitoring') {
    $id        = $_POST['id'];
    $nomor     = $_POST['nomor_surat'];
    $lokasi    = $_POST['lokasi'];
    $volume    = $_POST['volume'];
    $tgl       = $_POST['tgl_dikeluarkan'];

    $stmt = $conn->prepare("UPDATE surat_tugas SET nomor_surat=?, lokasi=?, volume=?, tgl_dikeluarkan=? WHERE id=?");
    $stmt->bind_param("ssssi", $nomor, $lokasi, $volume, $tgl, $id);
    $stmt->execute();

    // Hapus petugas lama
    $conn->query("DELETE FROM surat_petugas WHERE surat_id = $id");

    // Simpan petugas baru
    if (!empty($_POST['nama_nip'])) {
        $stmtPetugas = $conn->prepare("INSERT INTO surat_petugas (surat_id, nama_nip, pangkat, jabatan) VALUES (?, ?, ?, ?)");

        foreach ($_POST['nama_nip'] as $i => $nama_nip) {
            if (trim($nama_nip) === '') continue;
            $pangkat = $_POST['pangkat'][$i];
            $jabatan = $_POST['jabatan'][$i];
            $stmtPetugas->bind_param("isss", $id, $nama_nip, $pangkat, $jabatan);
            $stmtPetugas->execute();
        }
    }

    $status = "success";
    $message = "Surat dan petugas berhasil diperbarui!";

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
