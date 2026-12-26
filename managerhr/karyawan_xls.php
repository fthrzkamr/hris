<?php
include("sess_check.php");
include_once(__DIR__ . "/../dist/config/biodata_status_helper.php");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Data_Karyawan.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Ambil data dari database
$sql = "SELECT * FROM employee ORDER BY nama_emp ASC";
$ress = mysqli_query($conn, $sql);

// Cetak header tabel
echo "<table border='1'>";
echo "<tr>
        <th>No</th>
        <th>Nomer Induk Karyawan</th>
        <th>Nama Karyawan</th>
        <th>Status Karyawan</th>
        <th>Status Reimburse</th>
        <th>Plafond Kesehatan</th>
        <th>Limit Kesehatan</th>
        <th>Plafond Kacamata</th>
        <th>Limit Kacamata</th>
        <th>Status Biodata</th>
        <th>Tanggal Update Biodata</th>
        <th>Ukuran Kemeja</th>
        <th>Ukuran Sepatu</th>
      </tr>";

// Cetak data karyawan
$i = 1;
while ($data = mysqli_fetch_array($ress)) {
    echo "<tr>";
    echo "<td>{$i}</td>";
    echo "<td style=\"mso-number-format:'\@';\">{$data['npp']}</td>";
    echo "<td>{$data['nama_emp']}</td>";
    echo "<td>{$data['aktif']}</td>";
    echo "<td>{$data['status_rem']}</td>";
    echo "<td>" . number_format($data['plafond'], 0, ".", ".") . "</td>";
    echo "<td>" . number_format($data['kesehatan'], 0, ".", ".") . "</td>";
    echo "<td>" . number_format($data['plafond_kacamata'], 0, ".", ".") . "</td>";
    echo "<td>" . number_format($data['kacamata'], 0, ".", ".") . "</td>";
    $bioStatus = get_biodata_status_info($data);
    echo "<td>" . $bioStatus['label'] . "</td>";
    echo "<td>" . htmlspecialchars($data['biodata_updated_at'] ?? '-') . "</td>";
    echo "<td>" . htmlspecialchars($data['ukuran_kemeja'] ?? '-') . "</td>";
    echo "<td>" . htmlspecialchars($data['ukuran_sepatu'] ?? '-') . "</td>";
    echo "</tr>";
    $i++;
}

echo "</table>";
?>
