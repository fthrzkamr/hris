<?php
	include("sess_check.php");
	ensureEmployeeContractColumns($conn);
	include_once(__DIR__ . "/../dist/config/biodata_status_helper.php");

	header("Content-Type: application/force-download");
	header("Cache-Control: no-cache, must-revalidate");
	header("Expires: Laporan");
	header("content-disposition:attachment; filename=Data_Karyawan_Lengkap.xls");

	include("dist/function/format_tanggal.php");
	include("dist/function/format_rupiah.php");

	$sql = "SELECT 
			B.nama_bagian,
			B.id_bagian,
			C.id_koordinator AS koordinator_id,
			D.id_manager AS manager_id,
			A.npp,
			A.nama_emp, 
			A.telp_emp, 
			A.jml_cuti,
			A.aktif, 
			A.status_karyawan,
			A.jk_emp,
			A.alamat,
			A.nomor_ktp,
			A.kota_lahir,
			A.alamat_tinggal_sekarang,
			A.tanggal_lahir,
			A.pendidikan_terakhir,
			A.nama_institusi,
			A.tanggal_masuk_karyawan,
			A.tanggal_mulai_kontrak,
			A.tanggal_akhir_kontrak,
			A.norek_mandiri,
			A.nama_pasangan,
			A.pekerjaan,
			A.agama,
			A.nomor_tlp,
			A.nama_anak,
			A.jabatan,
			A.status_ptkp,
			A.jurusan,
			A.nomor_npwp,
			A.bpjs_kesehatan,
			A.nomor_emrg_pr,
			A.nomor_emrg_kd,
			A.emrg1_name,
			A.emrg1_rel,
			A.emrg1_phone,
			A.emrg2_name,
			A.emrg2_rel,
			A.emrg2_phone,
			A.gol_darah,
			A.status_kawin,
			A.nomor_kk,
			A.nama_bank,
			A.cabang,
			A.nomor_bpjs_ktr,
			A.ukuran_kemeja,
			A.ukuran_sepatu,
			A.jumlah_anak,
			A.biodata_updated,
			A.biodata_updated_at,
			C.nama_koordinator,
			D.nama_manager
		FROM employee AS A 
		LEFT JOIN bagian AS B ON A.nama_bagian = B.id_bagian 
		LEFT JOIN koordinator AS C ON A.nama_koordinator = C.id_koordinator 
		LEFT JOIN manager AS D ON A.nama_manager = D.id_manager 
		ORDER BY A.nama_emp ASC";

	$query = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>Laporan_Data_Karyawan</title>
</head>
<body>
	<h4><center>LAPORAN DATA KARYAWAN DUAFARMA GROUP</center></h4>
	<br />
	<table border="1" class="table table-bordered">
		<thead>
			<tr>
				<th>No</th>
				<th>ID Karyawan</th>
				<th>Nama Karyawan</th>
				<th>Jenis Kelamin</th>
				<th>Nomor Telepon</th>
				<th>Alamat</th>
				<th>Alamat Tinggal Sekarang</th>
				<th>Kota Lahir</th>
				<th>Tanggal Lahir</th>
				<th>Pendidikan Terakhir</th>
				<th>Nama Institusi Pendidikan</th>
				<th>Jurusan</th>
				<th>Nomor KTP</th>
				<th>Nomor KK</th>
				<th>Golongan Darah</th>
				<th>Status Kawin</th>
				<th>Nama Pasangan</th>
				<th>Nomor Telepon Pasangan</th>
				<th>Pekerjaan</th>
				<th>Agama</th>
				<th>Nama Kontak Emergensi 1</th>
				<th>Hubungan Emergensi 1</th>
				<th>Nomor Emergensi 1</th>
				<th>Nama Kontak Emergensi 2</th>
				<th>Hubungan Emergensi 2</th>
				<th>Nomor Emergensi 2</th>
				<th>Bagian</th>
				<th>Nama Koordinator</th>
				<th>Nama Manager</th>
				<th>Status PTKP</th>
				<th>Status Karyawan</th>
				<th>Cabang</th>
				<th>Nomor Rekening</th>
				<th>Nama Bank</th>
				<th>Jumlah Cuti</th>
				<th>Nomor NPWP</th>
				<th>Nomor BPJS Ketenagakerjaan</th>
				<th>Status BPJS Kesehatan</th>
				<th>Tanggal Masuk Karyawan</th>
				<th>Tanggal Mulai Kontrak</th>
				<th>Tanggal Akhir Kontrak</th>
				<th>Ukuran Kemeja</th>
				<th>Ukuran Sepatu</th>
				<th>Jumlah Anak</th>
				<th>Status Biodata</th>
				<th>Tanggal Update Biodata</th>
			</tr>
		</thead>
		<tbody>
			<?php
				$i = 1;
				while ($data = mysqli_fetch_array($query)) {
					echo '<tr>';
					echo '<td class="text-center">'. $i .'</td>';
					echo '<td style="mso-number-format:\'@\';">'. htmlspecialchars($data['npp'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['nama_emp'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['jk_emp'] ?? '') .'</td>';
					echo '<td style="mso-number-format:\'@\';">'. htmlspecialchars($data['telp_emp'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['alamat'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['alamat_tinggal_sekarang'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['kota_lahir'] ?? '') .'</td>';
					echo '<td>'. formatContractDate($data['tanggal_lahir'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['pendidikan_terakhir'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['nama_institusi'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['jurusan'] ?? '') .'</td>';
					echo '<td style="mso-number-format:\'@\';">'. htmlspecialchars($data['nomor_ktp'] ?? '') .'</td>';
					echo '<td style="mso-number-format:\'@\';">'. htmlspecialchars($data['nomor_kk'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['gol_darah'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['status_kawin'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['nama_pasangan'] ?? '') .'</td>';
					echo '<td style="mso-number-format:\'@\';">'. htmlspecialchars($data['nomor_tlp'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['pekerjaan'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['agama'] ?? '') .'</td>';
					$emrg1PhoneOut = !empty($data['emrg1_phone']) ? $data['emrg1_phone'] : ($data['nomor_emrg_pr'] ?? '');
					$emrg2PhoneOut = !empty($data['emrg2_phone']) ? $data['emrg2_phone'] : ($data['nomor_emrg_kd'] ?? '');
					echo '<td>'. htmlspecialchars($data['emrg1_name'] ?? '-') .'</td>';
					echo '<td>'. htmlspecialchars($data['emrg1_rel'] ?? '-') .'</td>';
					echo '<td style="mso-number-format:\'@\';">'. htmlspecialchars($emrg1PhoneOut ?: '-') .'</td>';
					echo '<td>'. htmlspecialchars($data['emrg2_name'] ?? '-') .'</td>';
					echo '<td>'. htmlspecialchars($data['emrg2_rel'] ?? '-') .'</td>';
					echo '<td style="mso-number-format:\'@\';">'. htmlspecialchars($emrg2PhoneOut ?: '-') .'</td>';
					echo '<td>'. htmlspecialchars($data['nama_bagian'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['nama_koordinator'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['nama_manager'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['status_ptkp'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['status_karyawan'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['cabang'] ?? '') .'</td>';
					echo '<td style="mso-number-format:\'@\';">'. htmlspecialchars($data['norek_mandiri'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['nama_bank'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['jml_cuti'] ?? '') .'</td>';
					echo '<td style="mso-number-format:\'@\';">'. htmlspecialchars($data['nomor_npwp'] ?? '') .'</td>';
					echo '<td style="mso-number-format:\'@\';">'. htmlspecialchars($data['nomor_bpjs_ktr'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['bpjs_kesehatan'] ?? '') .'</td>';
					echo '<td>'. formatContractDate($data['tanggal_masuk_karyawan'] ?? '') .'</td>';
					echo '<td>'. formatContractDate($data['tanggal_mulai_kontrak'] ?? '') .'</td>';
					echo '<td>'. formatContractDate($data['tanggal_akhir_kontrak'] ?? '') .'</td>';
					echo '<td>'. htmlspecialchars($data['ukuran_kemeja'] ?? '-') .'</td>';
					echo '<td>'. htmlspecialchars($data['ukuran_sepatu'] ?? '-') .'</td>';
					echo '<td>'. (isset($data['jumlah_anak']) && $data['jumlah_anak'] !== null ? (int)$data['jumlah_anak'] : '-') .'</td>';
					$bioStatus = get_biodata_status_info($data);
					echo '<td>'. $bioStatus['label'] .'</td>';
					echo '<td>'. htmlspecialchars($data['biodata_updated_at'] ?? '-') .'</td>';
					echo '</tr>';
					$i++;
				}
			?>
		</tbody>
	</table>
</body>
</html>
