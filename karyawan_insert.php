<?php
    include("sess_check.php");
    ensureEmployeeContractColumns($conn);

    $id             = intval($sess_admid ?? 0);
    $npp            = mysqli_real_escape_string($conn, trim($_POST['npp'] ?? ''));
    if ($npp === '' || strlen($npp) < 3) {
        echo "<script>alert('Nomer Induk Karyawan (NPP) wajib diisi minimal 3 karakter.'); history.back();</script>";
        exit();
    }

    $cek_npp = mysqli_query($conn, "SELECT npp FROM employee WHERE npp='$npp' LIMIT 1");
    if ($cek_npp && mysqli_num_rows($cek_npp) > 0) {
        header("location: karyawan_tambah.php?act=add&msg=double");
        exit();
    }

    $password       = $npp; // Password awal mengikuti NPP lengkap
    $nama           = mysqli_real_escape_string($conn, $_POST['nama'] ?? '');
    $jk             = mysqli_real_escape_string($conn, $_POST['jk'] ?? '');
    $telp           = mysqli_real_escape_string($conn, $_POST['telp'] ?? '');
    $jml            = intval($_POST['jml'] ?? 0);
    $alamat         = mysqli_real_escape_string($conn, $_POST['alamat'] ?? '');
    $hak_akses      = "Karyawan";

    $newfoto = "";
    $has_foto = isset($_FILES["foto"]["name"]) && $_FILES["foto"]["name"] !== "" && $_FILES["foto"]["error"] === UPLOAD_ERR_OK;
    if ($has_foto) {
        $foto = substr($_FILES["foto"]["name"], -5);
        $newfoto = "foto" . $npp . $foto;
    }

    // Data tambahan
    $nomorktp       = mysqli_real_escape_string($conn, $_POST['nomor_ktp'] ?? '');
    $kotalahir      = mysqli_real_escape_string($conn, $_POST['kota_lahir'] ?? '');
    $alamattinggal  = mysqli_real_escape_string($conn, $_POST['alamat_tinggal_sekarang'] ?? '');
    $tgllahir       = !empty($_POST['tanggal_lahir']) ? mysqli_real_escape_string($conn, $_POST['tanggal_lahir']) : '0000-00-00';
    $pendidikan     = mysqli_real_escape_string($conn, $_POST['pendidikan_terakhir'] ?? '');
    $namainstitusi  = mysqli_real_escape_string($conn, $_POST['nama_institusi'] ?? '');
    $tglmasuk       = !empty($_POST['tanggal_masuk_karyawan']) ? mysqli_real_escape_string($conn, $_POST['tanggal_masuk_karyawan']) : date('Y-m-d');
    $tgl_mulai_kontrak = sqlNullableDate($conn, $_POST['tanggal_mulai_kontrak'] ?? '');
    $tgl_akhir_kontrak = sqlNullableDate($conn, $_POST['tanggal_akhir_kontrak'] ?? '');
    $norekmandiri   = mysqli_real_escape_string($conn, $_POST['norek_mandiri'] ?? '');
    $jabatan        = mysqli_real_escape_string($conn, $_POST['jabatan'] ?? '');
    $statusptkp     = mysqli_real_escape_string($conn, $_POST['status_ptkp'] ?? '');
    $jurusan        = mysqli_real_escape_string($conn, $_POST['jurusan'] ?? '');
    $nomornpwp      = mysqli_real_escape_string($conn, $_POST['nomor_npwp'] ?? '');
    $bpjs_kesehatan = mysqli_real_escape_string($conn, $_POST['bpjs_kesehatan'] ?? '');
    $nomor_bpjs_ktr = mysqli_real_escape_string($conn, $_POST['nomor_bpjs_ktr'] ?? '');
    $nama_bank      = mysqli_real_escape_string($conn, $_POST['nama_bank'] ?? '');
    $agama          = mysqli_real_escape_string($conn, $_POST['agama'] ?? '');
    $nomor_emrg_pr  = mysqli_real_escape_string($conn, $_POST['nomor_emrg_pr'] ?? '');
    $nomor_emrg_kd  = mysqli_real_escape_string($conn, $_POST['nomor_emrg_kd'] ?? '');
    $gol_darah      = mysqli_real_escape_string($conn, $_POST['gol_darah'] ?? '');
    $nomor_kk       = mysqli_real_escape_string($conn, $_POST['nomor_kk'] ?? '');
    $status_karyawan= mysqli_real_escape_string($conn, $_POST['status_karyawan'] ?? '');
    $cabang         = mysqli_real_escape_string($conn, $_POST['cabang'] ?? '');
    $nama_koordinator = mysqli_real_escape_string($conn, $_POST['nama_koordinator'] ?? '');
    $nama_manager   = mysqli_real_escape_string($conn, $_POST['nama_manager'] ?? '');
    $nama_bagian    = mysqli_real_escape_string($conn, $_POST['nama_bagian'] ?? '');
    $status_kawin_in = strtolower(trim($_POST['status_kawin'] ?? 'belum menikah'));
    $status_kawin   = ($status_kawin_in === 'sudah menikah') ? 'sudah menikah' : 'belum menikah';
    $nama_pasangan  = mysqli_real_escape_string($conn, $_POST['nama_pasangan'] ?? '');
    $pekerjaan      = mysqli_real_escape_string($conn, $_POST['pekerjaan'] ?? '');
    $nomor_tlp      = mysqli_real_escape_string($conn, $_POST['nomor_tlp'] ?? '');
    $nama_anak      = mysqli_real_escape_string($conn, $_POST['nama_anak'] ?? '');
    $aktif          = 'Aktif';
    $status_rem     = 'N/A';

    $sql = "INSERT INTO employee(
        npp, nama_emp, jk_emp, telp_emp, nama_bagian, alamat, hak_akses, jml_cuti, password, foto_emp,
        nomor_ktp, kota_lahir, alamat_tinggal_sekarang, tanggal_lahir, pendidikan_terakhir, nama_institusi, tanggal_masuk_karyawan, tanggal_mulai_kontrak, tanggal_akhir_kontrak, norek_mandiri,
        aktif, id_adm, cabang, kesehatan, plafond, status_kawin, nama_pasangan, pekerjaan, nomor_tlp, nama_anak,
        nama_koordinator, nama_manager, status_rem, jabatan, status_ptkp, jurusan, nomor_npwp, bpjs_kesehatan, nomor_bpjs_ktr, nama_bank, agama,
        nomor_emrg_pr, nomor_emrg_kd, gol_darah, nomor_kk, status_karyawan, plafond_kacamata, kacamata,
        gaji_pokok, tunj_jabatan, tunj_transport, tunj_kinerja, total_gaji
    ) VALUES (
        '$npp', '$nama', '$jk', '$telp', '$nama_bagian', '$alamat', '$hak_akses', $jml, '$password', '$newfoto',
        '$nomorktp', '$kotalahir', '$alamattinggal', '$tgllahir', '$pendidikan', '$namainstitusi', '$tglmasuk', $tgl_mulai_kontrak, $tgl_akhir_kontrak, '$norekmandiri',
        '$aktif', $id, '$cabang', 0, 0, '$status_kawin', '$nama_pasangan', '$pekerjaan', '$nomor_tlp', '$nama_anak',
        '$nama_koordinator', '$nama_manager', '$status_rem', '$jabatan', '$statusptkp', '$jurusan', '$nomornpwp', '$bpjs_kesehatan', '$nomor_bpjs_ktr', '$nama_bank', '$agama',
        '$nomor_emrg_pr', '$nomor_emrg_kd', '$gol_darah', '$nomor_kk', '$status_karyawan', 0, 0,
        0, 0, 0, 0, 0
    )";

    $ress = mysqli_query($conn, $sql);
    if ($ress) {
        if ($has_foto) {
            move_uploaded_file($_FILES["foto"]["tmp_name"], "foto/" . $newfoto);
        }
        echo "<script>alert('Tambah Karyawan Berhasil!');</script>";
        echo "<script type='text/javascript'> document.location = 'karyawan.php'; </script>";
    } else {
        echo "<h3>Error Description</h3>";
        echo mysqli_error($conn); // Display MySQL error
    }
?>
