<!-- Printing -->
	<link rel="stylesheet" href="css/printing.css">
		
<?php
include("sess_check.php");
include("dist/function/format_tanggal.php");
include_once(__DIR__ . "/../dist/config/biodata_status_helper.php");
if($_GET) {
	$kode = $_GET['code'];
	$sql = "SELECT A.*, B.nama_bagian FROM employee AS A 
            LEFT JOIN bagian AS B ON A.nama_bagian = B.id_bagian 
            WHERE A.npp='". $_GET['code'] ."'";
	$query = mysqli_query($conn,$sql);
	$result = mysqli_fetch_array($query);
}
else {
	echo "Nomor Transaksi Tidak Terbaca";
	exit;
}
?>
<html>
<head>
</head>
<body>
<div id="section-to-print">
<div id="only-on-print">
</div>
<div class="modal-header">
	<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span></button>
	<h4 class="modal-title" id="myModalLabel">Detail Karyawan</h4>
</div>
<div><br/>
<table width="100%">
	<tr>
		<td width="20%"><b>Nomor Induk Karyawan</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><?php echo $result['npp'];?></td>
	</tr>
	<tr>
		<td colspan="3">&nbsp;</td>
	</tr>
	<tr>
		<td width="20%"><b>Nama Karyawan</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><?php echo $result['nama_emp'];?></td>
	</tr>
	<tr>
		<td colspan="3">&nbsp;</td>
	</tr>
	<tr>
		<td width="20%"><b>Jenis Kelamin</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><?php echo $result['jk_emp'];?></td>
	</tr>
	<tr>
		<td colspan="3">&nbsp;</td>
	</tr>
	<tr>
		<td width="20%"><b>Telepon</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><?php echo $result['telp_emp'];?></td>
	</tr>
	<tr>
		<td colspan="3">&nbsp;</td>
	</tr>
	<tr>
		<td width="20%"><b>Divisi</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><?php echo $result['nama_bagian'];?></td>
	</tr>
	<tr>
		<td colspan="3">&nbsp;</td>
	</tr>
	<tr>
		<td width="20%"><b>Jabatan</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><?php echo $result['jabatan'];?></td>
	</tr>
	<tr>
		<td colspan="3">&nbsp;</td>
	</tr>
	<tr>
		<td width="20%"><b>Alamat</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><?php echo $result['alamat'];?></td>
	</tr>
	<tr>
		<td colspan="3">&nbsp;</td>
	</tr>
	<tr>
		<td width="20%"><b>Jumlah Cuti</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><?php echo $result['jml_cuti'];?></td>
	</tr>
	<tr>
		<td colspan="3">&nbsp;</td>
	</tr>
	<tr>
		<td width="20%"><b>Tanggal Masuk karyawan</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><b><?php echo formatContractDate($result['tanggal_masuk_karyawan'] ?? '');?></b></td>
	</tr>
	<tr>
		<td colspan="3">&nbsp;</td>
	</tr>
	<tr>
		<td width="20%"><b>Tanggal Mulai Kontrak</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><b><?php echo formatContractDate($result['tanggal_mulai_kontrak'] ?? '');?></b></td>
	</tr>
	<tr>
		<td colspan="3">&nbsp;</td>
	</tr>
	<tr>
		<td width="20%"><b>Tanggal Akhir Kontrak</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><b><?php echo formatContractDate($result['tanggal_akhir_kontrak'] ?? '');?></b></td>
	</tr>
	<tr>
		<td colspan="3">&nbsp;</td>
	</tr>
	<tr>
		<td width="20%"><b>Aktif</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><b><?php echo $result['aktif'];?></b></td>
	</tr>
	<tr>
		<td colspan="3">&nbsp;</td>
	</tr>
	<tr>
		<td colspan="3" style="border-top:1px solid #ddd; padding-top:8px;"><b>Data Pribadi &amp; Rekening (Hasil Pembaruan Biodata)</b></td>
	</tr>
	<tr>
		<td width="20%"><b>Ukuran Kemeja / Sepatu</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><?php echo htmlspecialchars(($result['ukuran_kemeja'] ?? '-') . ' / ' . ($result['ukuran_sepatu'] ?? '-'));?></td>
	</tr>
	<tr>
		<td width="20%"><b>Tempat, Tgl Lahir</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><?php echo htmlspecialchars(($result['kota_lahir'] ?? '-') . ', ' . ($result['tanggal_lahir'] ?? '-'));?></td>
	</tr>
	<tr>
		<td width="20%"><b>Agama / Gol. Darah</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><?php echo htmlspecialchars(($result['agama'] ?? '-') . ' / ' . ($result['gol_darah'] ?? '-'));?></td>
	</tr>
	<tr>
		<td width="20%"><b>No. KTP / No. KK / NPWP</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%">
			<?php echo htmlspecialchars(($result['nomor_ktp'] ?? '-') . ' / ' . ($result['nomor_kk'] ?? '-') . ' / ' . ($result['nomor_npwp'] ?? '-'));?>
			<?php if (!empty($result['foto_ktp'])): ?>
				&nbsp;<a href="../uploads/biodata/<?php echo rawurlencode($result['foto_ktp']); ?>" target="_blank" class="btn btn-xs btn-info">Lihat KTP</a>
			<?php endif; ?>
			<?php if (!empty($result['foto_kk'])): ?>
				&nbsp;<a href="../uploads/biodata/<?php echo rawurlencode($result['foto_kk']); ?>" target="_blank" class="btn btn-xs btn-info">Lihat KK</a>
			<?php endif; ?>
		</td>
	</tr>
	<tr>
		<td width="20%"><b>Alamat Domisili</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><?php echo htmlspecialchars(($result['alamat_tinggal_sekarang'] ?? '-') . (!empty($result['status_tinggal']) ? ' (' . $result['status_tinggal'] . ')' : ''));?></td>
	</tr>
	<tr>
		<td width="20%"><b>Pendidikan</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><?php echo htmlspecialchars(($result['pendidikan_terakhir'] ?? '-') . ' - ' . ($result['nama_institusi'] ?? '-') . (!empty($result['jurusan']) ? ' (' . $result['jurusan'] . ')' : ''));?></td>
	</tr>
	<tr>
		<td width="20%"><b>Bank &amp; No. Rekening</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><?php echo htmlspecialchars(($result['nama_bank'] ?? '-') . ' - ' . ($result['norek_mandiri'] ?? '-'));?></td>
	</tr>
	<tr>
		<td width="20%"><b>Status Pernikahan</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><?php echo htmlspecialchars($result['status_kawin'] ?? '-');?><?php if (!empty($result['nama_pasangan'])) { echo ' | Pasangan: ' . htmlspecialchars($result['nama_pasangan']) . ' (' . htmlspecialchars($result['nomor_tlp'] ?? '-') . ')'; } ?><?php if (isset($result['jumlah_anak']) && $result['jumlah_anak'] !== null) { echo ' | Jumlah Anak: ' . (int)$result['jumlah_anak']; } ?></td>
	</tr>
	<tr>
		<td width="20%"><b>Kontak Darurat 1</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><?php echo htmlspecialchars(trim(($result['emrg1_name'] ?? '') . (!empty($result['emrg1_rel']) ? ' (' . $result['emrg1_rel'] . ')' : '') . (!empty($result['emrg1_phone']) ? ' - ' . $result['emrg1_phone'] : '')) ?: ($result['nomor_emrg_pr'] ?? '-'));?></td>
	</tr>
	<tr>
		<td width="20%"><b>Kontak Darurat 2</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><?php echo htmlspecialchars(trim(($result['emrg2_name'] ?? '') . (!empty($result['emrg2_rel']) ? ' (' . $result['emrg2_rel'] . ')' : '') . (!empty($result['emrg2_phone']) ? ' - ' . $result['emrg2_phone'] : '')) ?: ($result['nomor_emrg_kd'] ?? '-'));?></td>
	</tr>
	<tr>
		<td width="20%"><b>Update Biodata</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><?php $bioInfo = get_biodata_status_info($result); echo '<span class="label label-' . $bioInfo['badge'] . '">' . $bioInfo['label'] . '</span> ' . htmlspecialchars($result['biodata_updated_at'] ?? '');?></td>
	</tr>
	<tr>
		<td colspan="3">&nbsp;</td>
	</tr>
	<tr>
		<td width="20%"><b>Foto</b></td>
		<td width="2%"><b>:</b></td>
		<td width="78%"><?php
$f_emp = trim($result['foto_emp'] ?? '');
if ($f_emp !== '' && is_file(__DIR__ . "/../foto/" . $f_emp)) {
    $f_src = "../foto/" . rawurlencode($f_emp);
} elseif ($f_emp !== '' && is_file(__DIR__ . "/../foto/karyawan/" . $f_emp)) {
    $f_src = "../foto/karyawan/" . rawurlencode($f_emp);
} else {
    $f_src = "../foto/default-user.svg";
}
?>
<img src="<?php echo $f_src; ?>" width="70px" style="border-radius: 6px; object-fit: cover;" onerror="this.onerror=null;this.src='../foto/default-user.svg';"></td>
	</tr>
	<tr>
		<td colspan="3">&nbsp;</td>
	</tr>
</table>
</div>
	<div class="modal-footer">
		<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
	</div>
</div>

</body>
</html>