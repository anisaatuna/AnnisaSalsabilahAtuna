<?php
// proses_kehadiran_pegawai.php
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'pegawai') {
    header("Location: ./");
    exit();
}

require_once 'conf/conf.php'; // koneksi

$user_id  = (int)$_SESSION['id'];
$surat_id = isset($_POST['surat_id']) ? (int)$_POST['surat_id'] : 0;
$lat      = isset($_POST['lat']) ? (float)$_POST['lat'] : null;
$lng      = isset($_POST['lng']) ? (float)$_POST['lng'] : null;
$accuracy = isset($_POST['accuracy']) ? (int)$_POST['accuracy'] : 0;

if (!$surat_id || $lat === null || $lng === null) {
    $_SESSION['flash_error'] = "Data tidak lengkap.";
    echo "
    <script>
        window.location.href='?q=tugas_pegawai';
    </script>";
    exit();
}

// Ambil param surat (koordinat & tanggal)
$sql = "SELECT mulai, selesai, lokasi_lat, lokasi_lng, COALESCE(radius_m,150) AS radius_m 
        FROM surat_tugas WHERE id = $surat_id LIMIT 1";
$surat = mysqli_fetch_assoc(mysqli_query($conn, $sql));
if (!$surat) {
    $_SESSION['flash_error'] = "Surat tidak ditemukan.";
    header("Location: ?q=tugas_pegawai");
    exit();
}

$mulai      = $surat['mulai'];
$selesai    = $surat['selesai'];
$targetLat  = (float)$surat['lokasi_lat'];
$targetLng  = (float)$surat['lokasi_lng'];
$radius     = (int)$surat['radius_m'] ?: 150;

// Cek apakah pegawai memang ditugaskan di surat ini
$cek = mysqli_fetch_row(mysqli_query(
    $conn,
    "SELECT COUNT(*) FROM surat_petugas WHERE surat_id=$surat_id AND user_id=$user_id"
));
if (!$cek || $cek[0] == 0) {
    $_SESSION['flash_error'] = "Anda tidak ditugaskan pada surat ini.";
    echo "
    <script>
        window.location.href='?q=tugas_pegawai';
    </script>";
    exit();
}

// Haversine
function haversine($lat1, $lon1, $lat2, $lon2)
{
    $R = 6371000; // meter
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat / 2) * sin($dLat / 2) +
        cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
        sin($dLon / 2) * sin($dLon / 2);
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    return $R * $c;
}

$distance = null;
$withinRadius = false;

if (!empty($targetLat) && !empty($targetLng)) {
    $distance = haversine($lat, $lng, $targetLat, $targetLng);
    $withinRadius = ($distance <= $radius);
}

// Keputusan: dalam rentang tanggal + dalam radius + akurasi wajar
$today = date('Y-m-d');
$inDateRange = ($today >= $mulai && $today <= $selesai);
$accuracyOk  = ($accuracy === 0 || $accuracy <= 50); // 0 jika device tak kirim

$valid = ($inDateRange && $withinRadius && $accuracyOk);

// Integrity score sederhana (0–100)
$score = 100;
if (!is_null($distance)) {
    if ($distance > 20) $score -= min(40, (int)(($distance - 20) / 5));
}
if ($accuracy > 20) {
    $score -= min(30, (int)(($accuracy - 20) / 2));
}
$score = max(0, min(100, (int)$score));

// Cegah double check-in (opsional): 1x/hari per surat/user
$todayStart = $today . " 00:00:00";
$todayEnd   = $today . " 23:59:59";
$dup = mysqli_fetch_row(mysqli_query($conn, "
    SELECT COUNT(*) FROM kehadiran_petugas
    WHERE surat_id=$surat_id AND user_id=$user_id
      AND waktu BETWEEN '$todayStart' AND '$todayEnd'
"));
if ($dup && $dup[0] > 0) {
    $_SESSION['flash_error'] = "Anda sudah melakukan check-in hari ini untuk surat ini.";
    echo "
    <script>
        alert('Kehadiran berhasil dikonfirmasi!');
        window.location.href='?q=tugas_pegawai';
    </script>";
    exit();
}

// Simpan
$status = $valid ? 'hadir' : 'tidak_hadir';
$stmt = $conn->prepare("INSERT INTO kehadiran_petugas
    (surat_id, user_id, lat, lng, waktu, status, accuracy_m, distance_m, valid, integrity_score)
    VALUES (?,?,?,?,NOW(),?,?,?,?,?)");
$stmt->bind_param(
    "iiddsiddi",
    $surat_id,
    $user_id,
    $lat,
    $lng,
    $status,
    $accuracy,
    $distance,
    $valid,
    $score
);
$ok = $stmt->execute();

if ($ok) {
    $_SESSION['flash_success'] = $valid
        ? "Check-in berhasil (valid)."
        : "Check-in tercatat, namun tidak valid (di luar radius/tanggal/akurasi).";
} else {
    $_SESSION['flash_error'] = "Gagal menyimpan kehadiran.";
}

echo "
    <script>
        window.location.href='?q=tugas_pegawai';
    </script>";
exit();
