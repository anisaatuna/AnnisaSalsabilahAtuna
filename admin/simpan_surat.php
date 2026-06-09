<?php
session_start();
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'conf/conf.php'; // koneksi MySQLi

if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'Belum login']);
    exit;
}

// Ambil data dari fetch()
$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!$data || !isset($data['data']) || !isset($data['petugas_ids'])) {
    echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
    exit;
}

$form = $data['data'];
$petugas_ids = $data['petugas_ids'];
$user_id = $_SESSION['id'];
$lat    = (isset($form['lokasi_lat']) && $form['lokasi_lat'] !== '') ? (float)$form['lokasi_lat'] : null;
$lng    = (isset($form['lokasi_lng']) && $form['lokasi_lng'] !== '') ? (float)$form['lokasi_lng'] : null;
$radius = (isset($form['radius_m']) && $form['radius_m'] !== '') ? (int)$form['radius_m'] : 150;


// Insert surat_tugas
$stmt = $conn->prepare("INSERT INTO surat_tugas
 (nomor_surat, isi, lokasi, volume, mulai, selesai, di1, di2, dikeluarkan, tgl_dikeluarkan, pemohon, pejabat, nip_pejabat, created_by, lokasi_lat, lokasi_lng, radius_m)
 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param(
    "sssssssssssssiddi",
    $form['nomor'],
    $form['isi'],
    $form['lokasi'],
    $form['volume'],
    $form['mulai'],
    $form['selesai'],
    $form['di1'],
    $form['di2'],
    $form['dikeluarkan'],
    $form['tgl_dikeluarkan'],
    $form['pemohon'],
    $form['pejabat'],
    $form['nip_pejabat'],
    $user_id,
    $lat,     // d
    $lng,     // d
    $radius   // i
);


if (!$stmt->execute()) {
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan surat: ' . $stmt->error]);
    exit;
}

$surat_id = $stmt->insert_id;
$stmt->close();

// Simpan petugas (pakai user_id)
$stmtPetugas = $conn->prepare("INSERT INTO surat_petugas (surat_id, user_id) VALUES (?, ?)");
foreach ($petugas_ids as $uid) {
    $stmtPetugas->bind_param("ii", $surat_id, $uid);
    $stmtPetugas->execute();
}
$stmtPetugas->close();

echo json_encode(['success' => true]);
