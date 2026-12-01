<!-- Printing -->
	<link rel="stylesheet" href="css/printing.css">
		
<?php
include("sess_check.php");
include("dist/function/format_tanggal.php");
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