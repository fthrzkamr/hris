<?php
session_start();
include("dist/config/koneksi.php");
include("dist/config/biodata_upload_helper.php");
include_once("dist/config/biodata_status_helper.php");

$npp = $_SESSION['hris_npp'] ?? ($_SESSION['biodata_required'] ?? '');
$dest = $_SESSION['hris_dest'] ?? 'login.php';

if (empty($npp)) {
    header("Location: login.php?login=false");
    exit();
}

$stmt_emp = mysqli_prepare($conn, "SELECT npp, nama_bagian, jabatan, cabang, ukuran_kemeja, ukuran_sepatu, biodata_updated, biodata_updated_at FROM employee WHERE npp = ? LIMIT 1");
mysqli_stmt_bind_param($stmt_emp, "s", $npp);
mysqli_stmt_execute($stmt_emp);
$res_emp = mysqli_stmt_get_result($stmt_emp);
$emp = $res_emp ? mysqli_fetch_assoc($res_emp) : null;
mysqli_stmt_close($stmt_emp);

if (!$emp) {
    header("Location: login.php?login=false");
    exit();
}

$bioCheck = get_biodata_status_info($emp);
if ($bioCheck['filled']) {
    unset($_SESSION['biodata_required']);
    header("Location: " . $dest . "?login=success");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_emp = trim($_POST['nama_emp'] ?? '');
    $jk_emp = trim($_POST['jk_emp'] ?? '');
    $kota_lahir = trim($_POST['kota_lahir'] ?? '');
    $tanggal_lahir = trim($_POST['tanggal_lahir'] ?? '');
    $agama = trim($_POST['agama'] ?? '');
    $gol_darah = trim($_POST['gol_darah'] ?? '');
    $ukuran_kemeja = trim($_POST['ukuran_kemeja'] ?? '');
    $ukuran_sepatu = trim($_POST['ukuran_sepatu'] ?? '');
    $nomor_ktp = trim($_POST['nomor_ktp'] ?? '');
    $nomor_kk = trim($_POST['nomor_kk'] ?? '');
    $nomor_npwp = trim($_POST['nomor_npwp'] ?? '');

    $telp_emp = trim($_POST['telp_emp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $status_tinggal = trim($_POST['status_tinggal'] ?? '');
    $alamat_tinggal_sekarang = trim($_POST['alamat_tinggal_sekarang'] ?? '');

    $pendidikan_terakhir = trim($_POST['pendidikan_terakhir'] ?? '');
    $nama_institusi = trim($_POST['nama_institusi'] ?? '');
    $jurusan = trim($_POST['jurusan'] ?? '');

    $nama_bank = trim($_POST['nama_bank'] ?? '');
    $norek_mandiri = trim($_POST['norek_mandiri'] ?? '');

    $status_kawin_in = strtolower(trim($_POST['status_kawin'] ?? ''));
    $status_kawin = ($status_kawin_in === 'sudah menikah') ? 'sudah menikah' : (($status_kawin_in === 'belum menikah') ? 'belum menikah' : '');
    $nama_pasangan = ($status_kawin === 'sudah menikah') ? trim($_POST['nama_pasangan'] ?? '') : '';
    $pekerjaan = ($status_kawin === 'sudah menikah') ? trim($_POST['pekerjaan'] ?? '') : '';
    $nomor_tlp = ($status_kawin === 'sudah menikah') ? trim($_POST['nomor_tlp'] ?? '') : '';
    $jumlah_anak_raw = trim($_POST['jumlah_anak'] ?? '');
    $jumlah_anak = ($status_kawin === 'sudah menikah' && $jumlah_anak_raw !== '') ? max(0, (int)$jumlah_anak_raw) : 0;

    $emrg1_rel = trim($_POST['emrg1_rel'] ?? '');
    $emrg1_name = trim($_POST['emrg1_name'] ?? '');
    $emrg1_phone = trim($_POST['emrg1_phone'] ?? '');

    $emrg2_rel = trim($_POST['emrg2_rel'] ?? '');
    $emrg2_name = trim($_POST['emrg2_name'] ?? '');
    $emrg2_phone = trim($_POST['emrg2_phone'] ?? '');

    $nomor_emrg_pr = !empty($emrg1_name) ? ($emrg1_name . '|' . $emrg1_phone) : $emrg1_phone;
    $nomor_emrg_kd = !empty($emrg2_name) ? ($emrg2_name . '|' . $emrg2_phone) : $emrg2_phone;

    $required = [
        'Nama Lengkap' => $nama_emp,
        'Jenis Kelamin' => $jk_emp,
        'Kota Lahir' => $kota_lahir,
        'Tanggal Lahir' => $tanggal_lahir,
        'Agama' => $agama,
        'Golongan Darah' => $gol_darah,
        'Ukuran Kemeja' => $ukuran_kemeja,
        'Ukuran Sepatu' => $ukuran_sepatu,
        'Nomor KTP' => $nomor_ktp,
        'Nomor Kartu Keluarga' => $nomor_kk,
        'Nomor HP / Telepon' => $telp_emp,
        'Alamat Sesuai KTP' => $alamat,
        'Status Tempat Tinggal' => $status_tinggal,
        'Alamat Domisili' => $alamat_tinggal_sekarang,
        'Pendidikan Terakhir' => $pendidikan_terakhir,
        'Nama Institusi Pendidikan' => $nama_institusi,
        'Nama Bank' => $nama_bank,
        'Nomor Rekening' => $norek_mandiri,
        'Status Pernikahan' => $status_kawin,
        'Hubungan Kontak Darurat 1' => $emrg1_rel,
        'Nama Kontak Darurat 1' => $emrg1_name,
        'No. HP Kontak Darurat 1' => $emrg1_phone,
    ];

    if ($status_kawin === 'sudah menikah') {
        $required['Nama Pasangan'] = $nama_pasangan;
        $required['Nomor HP Pasangan'] = $nomor_tlp;
    }

    $missing = [];
    foreach ($required as $label => $val) {
        if ($val === '') {
            $missing[] = $label;
        }
    }

    if (!empty($missing)) {
        $error = 'Mohon lengkapi seluruh field wajib: ' . implode(', ', $missing) . '.';
    } else {
        $upKtp = upload_biodata_doc('foto_ktp', 'ktp', $npp, true);
        if (!$upKtp['ok']) {
            $error = $upKtp['error'];
        } else {
            $upKk = upload_biodata_doc('foto_kk', 'kk', $npp, true);
            if (!$upKk['ok']) {
                $error = $upKk['error'];
            }
        }
    }

    if ($error === '') {
        $foto_ktp = $upKtp['filename'];
        $foto_kk = $upKk['filename'];

        // Jaga batas panjang kolom varchar tabel employee agar tidak gagal di MySQL strict mode
        $cut = function($val, $len) {
            return function_exists('mb_substr') ? mb_substr((string)$val, 0, $len, 'UTF-8') : substr((string)$val, 0, $len);
        };
        $nama_emp = $cut($nama_emp, 100);
        $jk_emp = $cut($jk_emp, 20);
        $kota_lahir = $cut($kota_lahir, 50);
        $agama = $cut($agama, 15);
        $gol_darah = $cut($gol_darah, 5);
        $ukuran_kemeja = $cut($ukuran_kemeja, 15);
        $ukuran_sepatu = $cut($ukuran_sepatu, 10);
        $nomor_ktp = $cut($nomor_ktp, 50);
        $nomor_kk = $cut($nomor_kk, 50);
        $nomor_npwp = $cut($nomor_npwp, 50);
        $telp_emp = $cut($telp_emp, 20);
        $status_tinggal = $cut($status_tinggal, 30);
        $pendidikan_terakhir = $cut($pendidikan_terakhir, 25);
        $nama_institusi = $cut($nama_institusi, 25);
        $jurusan = $cut($jurusan, 50);
        $nama_bank = $cut($nama_bank, 30);
        $norek_mandiri = $cut($norek_mandiri, 30);
        $nama_pasangan = $cut($nama_pasangan, 30);
        $pekerjaan = $cut($pekerjaan, 40);
        $nomor_tlp = $cut($nomor_tlp, 15);
        $emrg1_rel = $cut($emrg1_rel, 30);
        $emrg1_name = $cut($emrg1_name, 100);
        $emrg1_phone = $cut($emrg1_phone, 25);
        $nomor_emrg_pr = $cut($nomor_emrg_pr, 20);
        $emrg2_rel = $cut($emrg2_rel, 30);
        $emrg2_name = $cut($emrg2_name, 100);
        $emrg2_phone = $cut($emrg2_phone, 25);
        $nomor_emrg_kd = $cut($nomor_emrg_kd, 20);

        $sql_upd = "UPDATE employee SET
            nama_emp = ?,
            jk_emp = ?,
            kota_lahir = ?,
            tanggal_lahir = ?,
            agama = ?,
            gol_darah = ?,
            ukuran_kemeja = ?,
            ukuran_sepatu = ?,
            nomor_ktp = ?,
            foto_ktp = ?,
            nomor_kk = ?,
            foto_kk = ?,
            nomor_npwp = ?,
            telp_emp = ?,
            alamat = ?,
            status_tinggal = ?,
            alamat_tinggal_sekarang = ?,
            pendidikan_terakhir = ?,
            nama_institusi = ?,
            jurusan = ?,
            nama_bank = ?,
            norek_mandiri = ?,
            status_kawin = ?,
            nama_pasangan = ?,
            pekerjaan = ?,
            nomor_tlp = ?,
            jumlah_anak = ?,
            emrg1_rel = ?,
            emrg1_name = ?,
            emrg1_phone = ?,
            nomor_emrg_pr = ?,
            emrg2_rel = ?,
            emrg2_name = ?,
            emrg2_phone = ?,
            nomor_emrg_kd = ?,
            biodata_updated = 1,
            biodata_updated_at = NOW()
            WHERE npp = ?";

        $stmt_upd = mysqli_prepare($conn, $sql_upd);
        if ($stmt_upd) {
            mysqli_stmt_bind_param(
                $stmt_upd,
                "ssssssssssssssssssssssssssisssssssss",
                $nama_emp,
                $jk_emp,
                $kota_lahir,
                $tanggal_lahir,
                $agama,
                $gol_darah,
                $ukuran_kemeja,
                $ukuran_sepatu,
                $nomor_ktp,
                $foto_ktp,
                $nomor_kk,
                $foto_kk,
                $nomor_npwp,
                $telp_emp,
                $alamat,
                $status_tinggal,
                $alamat_tinggal_sekarang,
                $pendidikan_terakhir,
                $nama_institusi,
                $jurusan,
                $nama_bank,
                $norek_mandiri,
                $status_kawin,
                $nama_pasangan,
                $pekerjaan,
                $nomor_tlp,
                $jumlah_anak,
                $emrg1_rel,
                $emrg1_name,
                $emrg1_phone,
                $nomor_emrg_pr,
                $emrg2_rel,
                $emrg2_name,
                $emrg2_phone,
                $nomor_emrg_kd,
                $npp
            );

            if (mysqli_stmt_execute($stmt_upd)) {
                mysqli_stmt_close($stmt_upd);
                unset($_SESSION['biodata_required']);
                echo '<script type="text/javascript">
                        alert("Terima kasih! Biodata pribadi terbaru Anda berhasil disimpan.");
                        document.location="' . htmlspecialchars($dest, ENT_QUOTES, 'UTF-8') . '?login=success";
                      </script>';
                exit();
            } else {
                $error = 'Gagal menyimpan data: ' . mysqli_stmt_error($stmt_upd);
                mysqli_stmt_close($stmt_upd);
            }
        } else {
            $error = 'Terjadi kesalahan sistem: ' . mysqli_error($conn);
        }
    }
}

function old($key) {
    return htmlspecialchars($_POST[$key] ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HRIS DF GROUP - Pembaruan Biodata Pribadi</title>
    <link href="libs/images/dua.png" rel="icon" type="image/x-icon">
    <link href="libs/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="libs/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="libs/jquery/dist/jquery.min.js"></script>
    <style>
        body { background-color: #f1f4f7; font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; padding-bottom: 40px; }
        .top-bar { background: #162d4c; color: #fff; padding: 14px 0; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.12); }
        .top-bar-flex { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .top-bar h4 { margin: 0; font-weight: 700; font-size: 18px; line-height: 1.3; }
        .info-badge { background: #eaf4ff; border-left: 4px solid #0d6efd; padding: 14px 16px; border-radius: 4px; margin-bottom: 20px; color: #1e293b; }
        .info-note { margin-top: 8px; padding-top: 8px; border-top: 1px dashed #b6d4fe; font-size: 13px; }
        .meta-row { margin-top: 8px; display: flex; flex-wrap: wrap; gap: 6px; }
        .meta-chip { background: #fff; border: 1px solid #cbd5e1; border-radius: 4px; padding: 3px 8px; font-size: 12px; color: #334155; }
        .section-card { background: #fff; border: 1px solid #dce3ec; border-radius: 6px; padding: 20px 24px; margin-bottom: 20px; box-shadow: 0 1px 4px rgba(0,0,0,0.04); }
        .section-title { font-size: 16px; font-weight: 700; color: #162d4c; border-bottom: 2px solid #e9eff6; padding-bottom: 8px; margin-top: 0; margin-bottom: 18px; }
        .req { color: #d9534f; font-weight: bold; }
        input[type="file"].form-control { height: auto; padding: 7px 10px; }
        @media (max-width: 767px) {
            body { padding-bottom: 24px; }
            .top-bar { padding: 12px 0; margin-bottom: 14px; }
            .top-bar h4 { font-size: 15px; }
            .section-card { padding: 14px 14px; margin-bottom: 14px; }
            .section-title { font-size: 15px; margin-bottom: 14px; }
            .form-control { font-size: 16px; min-height: 40px; }
            .btn-submit-mobile { width: 100%; display: block; padding: 12px 16px; font-size: 16px; }
        }
    </style>
</head>
<body>
<div class="top-bar">
    <div class="container">
        <div class="top-bar-flex">
            <h4><i class="fa fa-user-circle"></i> HRIS DF GROUP &mdash; Pembaruan Biodata Pribadi</h4>
            <a href="logout.php" class="btn btn-sm btn-default" style="flex-shrink:0;"><i class="fa fa-sign-out"></i> Keluar</a>
        </div>
    </div>
</div>

<div class="container">
    <div class="info-badge">
        <strong>Wajib Mengisi Biodata Terbaru (Data Pribadi):</strong>
        Untuk pembaruan data HRIS, seluruh field pribadi di bawah ini sengaja dikosongkan agar Anda mengisi data terbaru secara lengkap dan benar.
        <div class="info-note">
            <i class="fa fa-info-circle text-primary"></i>
            <strong>Petunjuk Pengisian:</strong> Kolom bertanda <span class="req">*</span> <strong>wajib diisi</strong>.
            Untuk kolom yang <strong>tidak wajib diisi</strong> atau jika Anda <strong>tidak memiliki datanya</strong> (seperti NPWP, Jurusan, Jumlah Anak, atau Kontak Darurat 2), silakan <strong>isi tanda <code>-</code> atau kosongkan</strong>.
        </div>
        <div class="meta-row">
            <span class="meta-chip"><strong>NPP:</strong> <?php echo htmlspecialchars($emp['npp']); ?></span>
            <span class="meta-chip"><strong>Bagian:</strong> <?php echo htmlspecialchars($emp['nama_bagian'] ?: '-'); ?></span>
            <span class="meta-chip"><strong>Jabatan:</strong> <?php echo htmlspecialchars($emp['jabatan'] ?: '-'); ?></span>
            <span class="meta-chip"><strong>Cabang:</strong> <?php echo htmlspecialchars($emp['cabang'] ?: '-'); ?></span>
        </div>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <i class="fa fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="biodata_wajib.php" enctype="multipart/form-data" autocomplete="off">
        <!-- 1. IDENTITAS PRIBADI -->
        <div class="section-card">
            <h5 class="section-title"><i class="fa fa-id-card"></i> 1. Data Identitas Pribadi</h5>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Nama Lengkap <span class="req">*</span></label>
                        <input type="text" name="nama_emp" class="form-control" value="<?php echo old('nama_emp'); ?>" placeholder="Masukkan nama lengkap sesuai KTP" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Jenis Kelamin <span class="req">*</span></label>
                        <select name="jk_emp" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-Laki" <?php echo (($_POST['jk_emp'] ?? '') === 'Laki-Laki') ? 'selected' : ''; ?>>Laki-Laki</option>
                            <option value="Perempuan" <?php echo (($_POST['jk_emp'] ?? '') === 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2 col-xs-6">
                    <div class="form-group">
                        <label>Ukuran Kemeja <span class="req">*</span></label>
                        <select name="ukuran_kemeja" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <?php
                            foreach (['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL', '4XL'] as $sz) {
                                $sel = (($_POST['ukuran_kemeja'] ?? '') === $sz) ? 'selected' : '';
                                echo '<option value="' . $sz . '" ' . $sel . '>' . $sz . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-2 col-xs-6">
                    <div class="form-group">
                        <label>Ukuran Sepatu <span class="req">*</span></label>
                        <select name="ukuran_sepatu" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <?php
                            for ($sh = 35; $sh <= 46; $sh++) {
                                $sel = (($_POST['ukuran_sepatu'] ?? '') === (string)$sh) ? 'selected' : '';
                                echo '<option value="' . $sh . '" ' . $sel . '>' . $sh . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Kota Lahir <span class="req">*</span></label>
                        <input type="text" name="kota_lahir" class="form-control" value="<?php echo old('kota_lahir'); ?>" placeholder="Kota/Kabupaten lahir" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Tanggal Lahir <span class="req">*</span></label>
                        <input type="date" name="tanggal_lahir" class="form-control" value="<?php echo old('tanggal_lahir'); ?>" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Agama <span class="req">*</span></label>
                        <select name="agama" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <?php
                            foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $ag) {
                                $sel = (($_POST['agama'] ?? '') === $ag) ? 'selected' : '';
                                echo '<option value="' . $ag . '" ' . $sel . '>' . $ag . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Gol. Darah <span class="req">*</span></label>
                        <select name="gol_darah" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <?php
                            foreach (['A', 'B', 'AB', 'O', '-'] as $gd) {
                                $sel = (($_POST['gol_darah'] ?? '') === $gd) ? 'selected' : '';
                                echo '<option value="' . $gd . '" ' . $sel . '>' . $gd . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Nomor KTP (16 Digit) <span class="req">*</span></label>
                        <input type="text" name="nomor_ktp" class="form-control" maxlength="16" value="<?php echo old('nomor_ktp'); ?>" placeholder="Nomor KTP" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Nomor Kartu Keluarga (16 Digit) <span class="req">*</span></label>
                        <input type="text" name="nomor_kk" class="form-control" maxlength="16" value="<?php echo old('nomor_kk'); ?>" placeholder="Nomor KK" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Nomor NPWP</label>
                        <input type="text" name="nomor_npwp" class="form-control" value="<?php echo old('nomor_npwp'); ?>" placeholder="Kosongkan atau isi '-' jika tidak ada">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Upload Foto / Scan KTP <span class="req">*</span></label>
                        <input type="file" name="foto_ktp" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                        <small class="text-muted">Format: JPG, JPEG, PNG, atau PDF (Maks. 5 MB)</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Upload Foto / Scan Kartu Keluarga (KK) <span class="req">*</span></label>
                        <input type="file" name="foto_kk" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                        <small class="text-muted">Format: JPG, JPEG, PNG, atau PDF (Maks. 5 MB)</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. KONTAK & ALAMAT PRIBADI -->
        <div class="section-card">
            <h5 class="section-title"><i class="fa fa-map-marker"></i> 2. Kontak &amp; Alamat Pribadi</h5>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Nomor HP / Telepon Aktif <span class="req">*</span></label>
                        <input type="text" name="telp_emp" class="form-control" value="<?php echo old('telp_emp'); ?>" placeholder="08xxxxxxxxxx" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Status Tempat Tinggal <span class="req">*</span></label>
                        <select name="status_tinggal" class="form-control" required>
                            <option value="">-- Pilih Status Tempat Tinggal --</option>
                            <?php
                            $stOpts = ['Orang Tua' => 'Orang Tua', 'Kos' => 'Kos', 'Hotel' => 'Hotel', 'Sendiri' => 'Tinggal Sendiri', 'Lainnya' => 'Lainnya'];
                            foreach ($stOpts as $val => $lbl) {
                                $sel = (($_POST['status_tinggal'] ?? '') === $val) ? 'selected' : '';
                                echo '<option value="' . $val . '" ' . $sel . '>' . $lbl . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Alamat Sesuai KTP <span class="req">*</span></label>
                        <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap sesuai KTP" required><?php echo old('alamat'); ?></textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Alamat Domisili / Tinggal Sekarang <span class="req">*</span></label>
                        <textarea name="alamat_tinggal_sekarang" class="form-control" rows="3" placeholder="Alamat domisili saat ini (Jalan, RT/RW, Kel, Kec, Kota)" required><?php echo old('alamat_tinggal_sekarang'); ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. PENDIDIKAN & REKENING PRIBADI -->
        <div class="row">
            <div class="col-md-6">
                <div class="section-card">
                    <h5 class="section-title"><i class="fa fa-graduation-cap"></i> 3. Pendidikan Terakhir</h5>
                    <div class="form-group">
                        <label>Pendidikan Terakhir <span class="req">*</span></label>
                        <select name="pendidikan_terakhir" class="form-control" required>
                            <option value="">-- Pilih Pendidikan Terakhir --</option>
                            <?php
                            foreach (['SMP', 'SMA', 'SMK', 'D3', 'D4', 'S1', 'S2'] as $pd) {
                                $sel = (($_POST['pendidikan_terakhir'] ?? '') === $pd) ? 'selected' : '';
                                echo '<option value="' . $pd . '" ' . $sel . '>' . $pd . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nama Institusi Pendidikan <span class="req">*</span></label>
                        <input type="text" name="nama_institusi" class="form-control" value="<?php echo old('nama_institusi'); ?>" placeholder="Nama Sekolah / Universitas" required>
                    </div>
                    <div class="form-group">
                        <label>Jurusan</label>
                        <input type="text" name="jurusan" class="form-control" value="<?php echo old('jurusan'); ?>" placeholder="Kosongkan atau isi '-' jika tidak ada">
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="section-card">
                    <h5 class="section-title"><i class="fa fa-bank"></i> 4. Data Rekening Pribadi</h5>
                    <div class="form-group">
                        <label>Nama Bank <span class="req">*</span></label>
                        <input type="text" name="nama_bank" class="form-control" value="<?php echo old('nama_bank'); ?>" placeholder="Contoh: Mandiri / BCA / BRI / BNI" required>
                    </div>
                    <div class="form-group">
                        <label>Nomor Rekening Aktif <span class="req">*</span></label>
                        <input type="text" name="norek_mandiri" class="form-control" value="<?php echo old('norek_mandiri'); ?>" placeholder="Masukkan nomor rekening pribadi aktif" required>
                    </div>
                    <small class="text-muted"><i class="fa fa-info-circle"></i> Pastikan nomor rekening atas nama pribadi dan masih aktif.</small>
                </div>
            </div>
        </div>

        <!-- 5. DATA KELUARGA -->
        <div class="section-card">
            <h5 class="section-title"><i class="fa fa-users"></i> 5. Data Keluarga</h5>
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Status Pernikahan <span class="req">*</span></label>
                        <select name="status_kawin" id="status_kawin" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="belum menikah" <?php echo (strtolower($_POST['status_kawin'] ?? '') === 'belum menikah') ? 'selected' : ''; ?>>Belum Menikah</option>
                            <option value="sudah menikah" <?php echo (strtolower($_POST['status_kawin'] ?? '') === 'sudah menikah') ? 'selected' : ''; ?>>Sudah Menikah</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Nama Pasangan Suami/Istri</label>
                        <input type="text" name="nama_pasangan" id="nama_pasangan" class="form-control fam-field" value="<?php echo old('nama_pasangan'); ?>" placeholder="Nama Suami/Istri">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Pekerjaan Pasangan</label>
                        <input type="text" name="pekerjaan" id="pekerjaan" class="form-control fam-field" value="<?php echo old('pekerjaan'); ?>" placeholder="Pekerjaan">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>No. HP Pasangan</label>
                        <input type="text" name="nomor_tlp" id="nomor_tlp" class="form-control fam-field" value="<?php echo old('nomor_tlp'); ?>" placeholder="08xxxxxxxxxx">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Jumlah Anak</label>
                        <input type="number" name="jumlah_anak" id="jumlah_anak" class="form-control fam-field" min="0" value="<?php echo old('jumlah_anak'); ?>" placeholder="0">
                    </div>
                </div>
            </div>
        </div>

        <!-- 6. KONTAK DARURAT -->
        <div class="section-card">
            <h5 class="section-title"><i class="fa fa-phone-square"></i> 6. Kontak Darurat</h5>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Hubungan Kontak Darurat 1 <span class="req">*</span></label>
                        <select name="emrg1_rel" class="form-control" required>
                            <option value="">-- Pilih Hubungan --</option>
                            <?php
                            foreach (['Orang Tua', 'Pasangan', 'Saudara Kandung', 'Kerabat', 'Lainnya'] as $rel) {
                                $sel = (($_POST['emrg1_rel'] ?? '') === $rel) ? 'selected' : '';
                                echo '<option value="' . $rel . '" ' . $sel . '>' . $rel . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Nama Kontak Darurat 1 <span class="req">*</span></label>
                        <input type="text" name="emrg1_name" class="form-control" value="<?php echo old('emrg1_name'); ?>" placeholder="Nama lengkap kontak darurat 1" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>No. HP Kontak Darurat 1 <span class="req">*</span></label>
                        <input type="text" name="emrg1_phone" class="form-control" value="<?php echo old('emrg1_phone'); ?>" placeholder="08xxxxxxxxxx" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Hubungan Kontak Darurat 2 (Opsional)</label>
                        <select name="emrg2_rel" class="form-control">
                            <option value="">-- Pilih Hubungan --</option>
                            <?php
                            foreach (['Orang Tua', 'Pasangan', 'Saudara Kandung', 'Kerabat', 'Lainnya'] as $rel) {
                                $sel = (($_POST['emrg2_rel'] ?? '') === $rel) ? 'selected' : '';
                                echo '<option value="' . $rel . '" ' . $sel . '>' . $rel . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Nama Kontak Darurat 2</label>
                        <input type="text" name="emrg2_name" class="form-control" value="<?php echo old('emrg2_name'); ?>" placeholder="Kosongkan atau isi '-' jika tidak ada">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>No. HP Kontak Darurat 2</label>
                        <input type="text" name="emrg2_phone" class="form-control" value="<?php echo old('emrg2_phone'); ?>" placeholder="Kosongkan atau isi '-' jika tidak ada">
                    </div>
                </div>
            </div>
        </div>

        <div class="text-right">
            <button type="submit" class="btn btn-primary btn-lg btn-submit-mobile">
                <i class="fa fa-save"></i> Simpan Biodata &amp; Masuk ke Dashboard
            </button>
        </div>
    </form>
</div>

<script>
(function() {
    function toggleFamilyFields() {
        var married = ($('#status_kawin').val() === 'sudah menikah');
        $('.fam-field').prop('disabled', !married);
        $('#nama_pasangan, #nomor_tlp').prop('required', married);
        if (!married) {
            $('.fam-field').val('');
        }
    }
    $('#status_kawin').on('change', toggleFamilyFields);
    toggleFamilyFields();
})();
</script>
</body>
</html>
