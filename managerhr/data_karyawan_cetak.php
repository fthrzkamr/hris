<?php
	include("sess_check.php");
	ensureEmployeeContractColumns($conn);

	include("dist/function/format_tanggal.php");
	include("dist/function/format_rupiah.php");

	$sql = "SELECT A.*, B.nama_bagian, C.nama_koordinator, D.nama_manager FROM employee AS A
			LEFT JOIN bagian AS B ON A.nama_bagian = B.id_bagian
			LEFT JOIN koordinator AS C ON A.nama_koordinator = C.id_koordinator
			LEFT JOIN manager AS D ON A.nama_manager = D.id_manager
			ORDER BY A.nama_emp ASC";
	$query = mysqli_query($conn, $sql);
	$pagedesc = "Laporan Data Karyawan ";
	$pagetitle = str_replace(" ", "_", $pagedesc);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo $pagetitle ?></title>
	<link href="libs/images/dua.png" rel="icon" type="images/x-icon">
	<link href="libs/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="dist/css/offline-font.css" rel="stylesheet">
	<link href="dist/css/custom-report.css" rel="stylesheet">
	<link href="libs/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
	<script src="libs/jquery/dist/jquery.min.js"></script>
</head>
<body>
	<section id="body-of-report">
		<div class="container-fluid">
			<h4><center>LAPORAN DATA KARYAWAN</center></h4>
			<br />
			<table border="1" class="table table-bordered">
				<thead>
					<tr>
						<th>No</th>
						<th>ID Karyawan</th>
						<th>Nama Karyawan</th>
						<th>Tanggal Masuk Karyawan</th>
						<th>Tanggal Mulai Kontrak</th>
						<th>Tanggal Akhir Kontrak</th>
						<th>Tanggal Lahir</th>
						<th>Nomor KTP</th>
						<th>Alamat KTP</th>
						<th>Alamat Tinggal Sekarang</th>
						<th>Kota Lahir</th>
						<th>Pendidikan Terakhir</th>
						<th>Nama Institusi Pendidikan Terakhir</th>
						<th>Nomor Rekening Mandiri (Aktif)</th>
						<th>Jenis Kelamin</th>
						<th>Nomor Handphone</th>
						<th>Nama Koordinator</th>
						<th>Nama Manager</th>
						<th>Bagian</th>
						<th>Jumlah Cuti</th>
						<th>Cabang</th>
						<th>Status Aktif</th>
						<th>Status Karyawan</th>
						<th>Status Pernikahan</th>
						<th>Nama Pasangan Suami/Istri</th>
						<th>Pekerjaan Suami/Istri</th>
						<th>Nomor Handphone Pasangan</th>
						<th>Nama Anak</th>
					</tr>
				</thead>
				<tbody>
					<?php
						$i = 1;
						while ($data = mysqli_fetch_array($query)) {
							echo '<tr>';
							echo '<td class="text-center">'. $i .'</td>';
							echo '<td>'. htmlspecialchars($data['npp'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['nama_emp'] ?? '') .'</td>';
							echo '<td>'. formatContractDate($data['tanggal_masuk_karyawan'] ?? '') .'</td>';
							echo '<td>'. formatContractDate($data['tanggal_mulai_kontrak'] ?? '') .'</td>';
							echo '<td>'. formatContractDate($data['tanggal_akhir_kontrak'] ?? '') .'</td>';
							echo '<td>'. formatContractDate($data['tanggal_lahir'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['nomor_ktp'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['alamat'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['alamat_tinggal_sekarang'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['kota_lahir'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['pendidikan_terakhir'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['nama_institusi'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['norek_mandiri'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['jk_emp'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['telp_emp'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['nama_koordinator'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['nama_manager'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['nama_bagian'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['jml_cuti'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['cabang'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['aktif'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['status_karyawan'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['status_kawin'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['nama_pasangan'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['pekerjaan'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['nomor_tlp'] ?? '') .'</td>';
							echo '<td>'. htmlspecialchars($data['nama_anak'] ?? '') .'</td>';
							echo '</tr>';
							$i++;
						}
					?>
				</tbody>
			</table>
			<br />
		</div>
	</section>
	<script type="text/javascript">
		$(document).ready(function() {
			window.print();
		});
	</script>
	<script src="libs/bootstrap/dist/js/bootstrap.min.js"></script>
</body>
</html>
