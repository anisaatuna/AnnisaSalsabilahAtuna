<?php
require 'conf/conf.php';
require_once __DIR__ . '/vendor/autoload.php'; // pastikan path-nya sesuai

use Mpdf\Mpdf;

$mpdf = new Mpdf();
$ids = [];

if (isset($_GET['all'])) {
    $sql = "SELECT * FROM surat_tugas";
    $stmt = $conn->prepare($sql);
} elseif (isset($_POST['selected_ids'])) {
    $idList = explode(",", $_POST['selected_ids']);
    $placeholders = implode(",", array_fill(0, count($idList), '?'));
    $sql = "SELECT * FROM surat_tugas WHERE id IN ($placeholders)";
    $stmt = $conn->prepare($sql);
    $types = str_repeat("i", count($idList));
    $stmt->bind_param($types, ...$idList);
}

$stmt->execute();
$result = $stmt->get_result();

$html = '
<h2 style="text-align:center;">Laporan Surat Tugas</h2>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>No</th>
            <th>Nomor Surat</th>
            <th>Lokasi</th>
            <th>Volume</th>
            <th>Tanggal Dikeluarkan</th>
        </tr>
    </thead>
    <tbody>
';

$no = 1;
while ($row = $result->fetch_assoc()) {
    $html .= "
        <tr>
            <td style='text-align:center;'>$no</td>
            <td>{$row['nomor_surat']}</td>
            <td>{$row['lokasi']}</td>
            <td>{$row['volume']}</td>
            <td>{$row['tgl_dikeluarkan']}</td>
        </tr>
    ";
    $no++;
}

$html .= '</tbody></table>';

$mpdf->WriteHTML($html);
$mpdf->Output("laporan_surat_tugas.pdf", "I");
