<?php
include("sess_check.php");
include("../dist/config/biodata_upload_helper.php");

$npp = $sess_mngid;
$nama_emp = trim($_POST['nama_emp'] ?? '');
$jk_emp = trim($_POST['jk_emp'] ?? '');
$ukuran_kemeja = trim($_POST['ukuran_kemeja'] ?? '');
$ukuran_sepatu = trim($_POST['ukuran_sepatu'] ?? '');
$kota_lahir = trim($_POST['kota_lahir'] ?? '');
$tanggal_lahir = trim($_POST['tanggal_lahir'] ?? '');
$agama = trim($_POST['agama'] ?? '');
$gol_darah = trim($_POST['gol_darah'] ?? '');
$nomor_ktp = trim($_POST['nomor_ktp'] ?? '');
$nomor_kk = trim($_POST['nomor_kk'] ?? '');
$nomor_npwp = trim($_POST['nomor_npwp'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$status_tinggal = trim($_POST['status_tinggal'] ?? '');
$alamat_tinggal_sekarang = trim($_POST['alamat_tinggal_sekarang'] ?? '');
$telp_emp = trim($_POST['telp_emp'] ?? '');
$nama_bank = trim($_POST['nama_bank'] ?? '');
$norek_mandiri = trim($_POST['norek_mandiri'] ?? '');
$nama_pasangan = trim($_POST['nama_pasangan'] ?? '');
$nomor_tlp = trim($_POST['nomor_tlp'] ?? '');
$jumlah_anak = max(0, (int)($_POST['jumlah_anak'] ?? 0));
$emrg1_name = trim($_POST['emrg1_name'] ?? '');
$emrg1_phone = trim($_POST['emrg1_phone'] ?? '');
$nomor_emrg_pr = !empty($emrg1_name) ? ($emrg1_name . '|' . $emrg1_phone) : $emrg1_phone;

$upKtp = upload_biodata_doc('foto_ktp', 'ktp', $npp, false);
if (!$upKtp['ok']) {
    echo "<script>alert(" . json_encode($upKtp['error']) . "); document.location = 'ubah_foto.php';</script>";
    exit();
}
$upKk = upload_biodata_doc('foto_kk', 'kk', $npp, false);
if (!$upKk['ok']) {
    echo "<script>alert(" . json_encode($upKk['error']) . "); document.location = 'ubah_foto.php';</script>";
    exit();
}

$foto_ktp = $upKtp['filename'] !== '' ? $upKtp['filename'] : ($row_sess['foto_ktp'] ?? '');
$foto_kk = $upKk['filename'] !== '' ? $upKk['filename'] : ($row_sess['foto_kk'] ?? '');

$sql = "UPDATE employee SET
    nama_emp = ?,
    jk_emp = ?,
    ukuran_kemeja = ?,
    ukuran_sepatu = ?,
    kota_lahir = ?,
    tanggal_lahir = ?,
    agama = ?,
    gol_darah = ?,
    nomor_ktp = ?,
    foto_ktp = ?,
    nomor_kk = ?,
    foto_kk = ?,
    nomor_npwp = ?,
    alamat = ?,
    status_tinggal = ?,
    alamat_tinggal_sekarang = ?,
    telp_emp = ?,
    nama_bank = ?,
    norek_mandiri = ?,
    nama_pasangan = ?,
    nomor_tlp = ?,
    jumlah_anak = ?,
    emrg1_name = ?,
    emrg1_phone = ?,
    nomor_emrg_pr = ?,
    biodata_updated = 1,
    biodata_updated_at = NOW()
    WHERE npp = ?";

$stmt = mysqli_prepare($conn, $sql);
if ($stmt) {
    mysqli_stmt_bind_param(
        $stmt,
        "sssssssssssssssssssssissss",
        $nama_emp,
        $jk_emp,
        $ukuran_kemeja,
        $ukuran_sepatu,
        $kota_lahir,
        $tanggal_lahir,
        $agama,
        $gol_darah,
        $nomor_ktp,
        $foto_ktp,
        $nomor_kk,
        $foto_kk,
        $nomor_npwp,
        $alamat,
        $status_tinggal,
        $alamat_tinggal_sekarang,
        $telp_emp,
        $nama_bank,
        $norek_mandiri,
        $nama_pasangan,
        $nomor_tlp,
        $jumlah_anak,
        $emrg1_name,
        $emrg1_phone,
        $nomor_emrg_pr,
        $npp
    );
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    if ($ok) {
        echo "<script>alert('Ubah data Berhasil!');</script>";
        echo "<script type='text/javascript'> document.location = 'index.php'; </script>";
        exit();
    }
}

echo "<script>alert('Ops, terjadi kesalahan. Silahkan coba lagi.');</script>";
echo "<script type='text/javascript'> document.location = 'ubah_foto.php'; </script>";
?>
