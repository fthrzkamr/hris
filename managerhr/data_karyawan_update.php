<?php
include("sess_check.php");
ensureEmployeeContractColumns($conn);

if (isset($_POST['perbarui'])) {
    $npplama 					= $_POST['npplama'];
    $npp 						= $_POST['npp'];
    $nama 						= $_POST['nama'];
    $jml 						= $_POST['jml'];
    $jk 						= $_POST['jk'];
    $telp 						= $_POST['telp'];
    $alamat 					= $_POST['alamat'];
    $cekfoto 					= $_FILES["foto"]["name"];
    $nomor_ktp 					= $_POST['nomor_ktp'];
    $kota_lahir 				= $_POST['kota_lahir'];
    $alamat_tinggal_sekarang 	= $_POST['alamat_tinggal_sekarang'];
    $tanggal_lahir				= $_POST['tanggal_lahir'];
    $pendidikan_terakhir 		= $_POST['pendidikan_terakhir'];
    $nama_institusi 			= $_POST['nama_institusi'];
    $tanggal_masuk_karyawan 	= $_POST['tanggal_masuk_karyawan'];
    $tanggal_mulai_kontrak 		= sqlNullableDate($conn, $_POST['tanggal_mulai_kontrak'] ?? '');
    $tanggal_akhir_kontrak 		= sqlNullableDate($conn, $_POST['tanggal_akhir_kontrak'] ?? '');
    $norek 						= $_POST['norek_mandiri'];
    $aktif 						= $_POST['aktif'];
    $cabang 					= $_POST['cabang'];
    $nama_koordinator 			= $_POST['nama_koordinator'];
    $nama_manager 				= $_POST['nama_manager'];
    $nama_bagian 				= $_POST['nama_bagian'];
    $status_rem 				= "N/A";
    $status_kawin 				= $_POST['status_kawin'];
    $nama_pasangan 				= $_POST['nama_pasangan'];
    $pekerjaan 					= $_POST['pekerjaan'];
    $nomor_tlp 					= $_POST['nomor_tlp'];
    $nama_anak 					= $_POST['nama_anak'];
    $jabatan 					= $_POST['jabatan'];
    $status_ptkp 				= $_POST['status_ptkp'];
    $jurusan 					= $_POST['jurusan'];
    $nomor_npwp 				= $_POST['nomor_npwp'];
    $bpjs_kesehatan 			= $_POST['bpjs_kesehatan'];
    $nomor_bpjs_ktr 			= $_POST['nomor_bpjs_ktr'];
    $nama_bank 					= $_POST['nama_bank'];
    $agama 						= $_POST['agama'];
    $nomor_emrg_pr 				= $_POST['nomor_emrg_pr'];
    $nomor_emrg_kd 				= $_POST['nomor_emrg_kd'];
    $gol_darah					= $_POST['gol_darah'];
    $nomor_kk 					= $_POST['nomor_kk'];
    $status_karyawan 			= $_POST['status_karyawan'];
    $ukuran_kemeja				= mysqli_real_escape_string($conn, trim($_POST['ukuran_kemeja'] ?? ''));
    $ukuran_sepatu				= mysqli_real_escape_string($conn, trim($_POST['ukuran_sepatu'] ?? ''));
    $jumlah_anak_sql			= (isset($_POST['jumlah_anak']) && $_POST['jumlah_anak'] !== '') ? (string)max(0, (int)$_POST['jumlah_anak']) : "NULL";
    $biodata_updated			= !empty($_POST['biodata_updated']) ? 1 : 0;
    $biodata_updated_at_sql		= $biodata_updated ? "COALESCE(biodata_updated_at, NOW())" : "NULL";

    // Jika NPP baru dikosongkan, gunakan NPP lama (tidak ada perubahan NPP)
    if (empty($npp)) {
        $npp = $npplama;
    }

    // Cek apakah NPP baru sudah dipakai oleh karyawan LAIN (bukan dirinya sendiri)
    $sqlcek = "SELECT * FROM employee WHERE npp='$npp' AND npp != '$npplama'";
    $ress = mysqli_query($conn, $sqlcek);
    $rows = mysqli_num_rows($ress);

    if ($rows > 0) {
        // NPP baru sudah dipakai orang lain
        header("location: data_karyawan_edit.php?npp=$npplama&act=add&msg=double");
        exit();
    }

    // Sinkronkan password bila NPP berubah dan password masih mengikuti NPP lama / default 2 digit / kosong
    $q_curr = mysqli_query($conn, "SELECT password FROM employee WHERE npp='$npplama' LIMIT 1");
    $r_curr = $q_curr ? mysqli_fetch_assoc($q_curr) : null;
    $curr_pass = $r_curr ? trim((string)$r_curr['password']) : '';
    $password_sql = "";
    if ($npp != $npplama && ($curr_pass === '' || $curr_pass === $npplama || (ctype_digit($curr_pass) && strlen($curr_pass) <= 2))) {
        $npp_esc = mysqli_real_escape_string($conn, $npp);
        $password_sql = ", password='$npp_esc'";
    }

    // Proses foto
    if ($cekfoto != "") {
        $foto = substr($_FILES["foto"]["name"], -5);
        $newfoto = "foto" . $npp . $foto;
        // Make sure it saves to the correct root /foto folder or managerhr/foto folder. Let's see what root does: move_uploaded_file($_FILES["foto"]["tmp_name"], "foto/" . $newfoto);
        // Inside managerhr, "foto/" also exists (as a subfolder). So it works.
        move_uploaded_file($_FILES["foto"]["tmp_name"], "../foto/" . $newfoto);
        $foto_sql = ", foto_emp='$newfoto'";
    } else {
        $foto_sql = "";
    }

    $sql = "UPDATE employee SET 
        npp='$npp',
        nama_emp='$nama', 
        jk_emp='$jk', 
        telp_emp='$telp', 
        alamat='$alamat', 
        jml_cuti='$jml', 
        nomor_ktp='$nomor_ktp', 
        kota_lahir='$kota_lahir', 
        alamat_tinggal_sekarang='$alamat_tinggal_sekarang', 
        tanggal_lahir='$tanggal_lahir',
        pendidikan_terakhir='$pendidikan_terakhir', 
        nama_institusi='$nama_institusi', 
        tanggal_masuk_karyawan='$tanggal_masuk_karyawan', 
        tanggal_mulai_kontrak=$tanggal_mulai_kontrak, 
        tanggal_akhir_kontrak=$tanggal_akhir_kontrak, 
        nama_koordinator='$nama_koordinator',
        nama_manager='$nama_manager', 
        nama_bagian='$nama_bagian', 
        status_rem='$status_rem',
        status_kawin='$status_kawin', 
        nama_pasangan='$nama_pasangan', 
        pekerjaan='$pekerjaan', 
        nomor_tlp='$nomor_tlp', 
        nama_anak='$nama_anak', 
        norek_mandiri='$norek', 
        aktif='$aktif', 
        cabang='$cabang', 
        jabatan='$jabatan', 
        status_ptkp='$status_ptkp', 
        nomor_npwp='$nomor_npwp', 
        jurusan='$jurusan', 
        bpjs_kesehatan='$bpjs_kesehatan', 
        nomor_bpjs_ktr='$nomor_bpjs_ktr', 
        nama_bank='$nama_bank', 
        agama='$agama', 
        nomor_emrg_pr='$nomor_emrg_pr',
        nomor_emrg_kd='$nomor_emrg_kd', 
        gol_darah='$gol_darah', 
        nomor_kk='$nomor_kk', 
        status_karyawan='$status_karyawan',
        ukuran_kemeja='$ukuran_kemeja',
        ukuran_sepatu='$ukuran_sepatu',
        jumlah_anak=$jumlah_anak_sql,
        biodata_updated=$biodata_updated,
        biodata_updated_at=$biodata_updated_at_sql $password_sql $foto_sql 
        WHERE npp='$npplama'";
    
    $ress = mysqli_query($conn, $sql);
    $affected = mysqli_affected_rows($conn);

    if ($ress) {
        header("location: data_karyawan.php?act=update&msg=success");
    } else {
        die("Update gagal: " . mysqli_error($conn) . "<br>SQL: " . $sql);
    }
}
?>
