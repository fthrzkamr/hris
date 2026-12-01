<?php
	include("sess_check.php");
	
	// deskripsi halaman
	$pagedesc = "Data Karyawan";
	$menuparent = "master";
	include("layout_top.php");
?>
<script type="text/javascript">
	function checkNppAvailability() {
	$("#loaderIcon").show();
	jQuery.ajax({
		url: "check_nppavailability.php",
		data:'npp='+$("#npp").val(),
		type: "POST",
		success:function(data){
			$("#user-availability-status").html(data);
			$("#loaderIcon").hide();
		},
		error:function (){}
	});
	}
</script>
<script type="text/javascript">
$(document).ready(function() {
    $('#status_kawin').change(function(){
        if($(this).val() === 'Sudah Menikah'){
            $('#reject, #reject1, #reject2, #reject3').attr('disabled', false);
        }else{
            $('#reject, #reject1, #reject2, #reject3').attr('disabled', 'disabled');
        }
    });
});
</script>
<!-- top of file -->
		<!-- Page Content -->
		<div id="page-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <h1 class="page-header">Data Karyawan</h1>
                    </div><!-- /.col-lg-12 -->
                </div><!-- /.row -->

				<div class="row">
					<div class="col-lg-12"><?php include("layout_alert.php"); ?></div>
				</div>
				
				<div class="row">
					<div class="col-lg-12">
						<form class="form-horizontal" action="data_karyawan_insert.php" method="POST" enctype="multipart/form-data">
							<div class="panel panel-default">
								<div class="panel-heading"><h3>Tambah Data Karyawan</h3></div>
								<div class="panel-body">
									<div class="form-group">
										<label class="control-label col-sm-3">Nomer Induk Karyawan <span class="text-danger">*</span></label>
										<div class="col-sm-4">
											<input type="text" name="npp" id="npp" onBlur="checkNppAvailability()" class="form-control" value="" placeholder="Contoh: 26010195 (Password awal = NPP)" minlength="4" required>
											<span id="user-availability-status" style="font-size:12px;"></span>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nama Lengkap <span class="text-danger">*</span></label>
										<div class="col-sm-4">
											<input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Jabatan</label>
										<div class="col-sm-4">
											<select name="jabatan" id="jabatan" class="form-control">
												<option value="" selected>--- Jabatan ---</option>
												<option value="Staff">Staff</option>
												<option value="Officer">Officer</option>
												<option value="Leader">Leader</option>
												<option value="Asisten Manager">Asisten Manager</option>
												<option value="Manager">Manager</option>
												<option value="Direktur">Direktur</option>
											</select>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Status PTKP</label>
										<div class="col-sm-4">
											<select name="status_ptkp" id="status_ptkp" class="form-control">
												<option value="" selected>--- Status PTKP ---</option>
												<option value="TK/0">TK/0</option>
												<option value="TK/1">TK/1</option>
												<option value="TK/2">TK/2</option>
												<option value="TK/3">TK/3</option>
												<option value="K/0">K/0</option>
												<option value="K/1">K/1</option>
												<option value="K/2">K/2</option>
												<option value="K/3">K/3</option>
												<option value="K/I/0">K/I/0</option>
											</select>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nomor NPWP</label>
										<div class="col-sm-4">
											<input type="text" name="nomor_npwp" class="form-control" placeholder="Masukkan Nomor NPWP">
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Tanggal Masuk Karyawan <span class="text-danger">*</span></label>
										<div class="col-sm-4">
											<input type="date" name="tanggal_masuk_karyawan" class="form-control" required>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Tanggal Mulai Kontrak</label>
										<div class="col-sm-4">
											<input type="date" name="tanggal_mulai_kontrak" class="form-control">
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Tanggal Akhir Kontrak</label>
										<div class="col-sm-4">
											<input type="date" name="tanggal_akhir_kontrak" class="form-control">
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Tanggal Lahir <span class="text-danger">*</span></label>
										<div class="col-sm-4">
											<input type="date" name="tanggal_lahir" class="form-control" required>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nomor Kartu Keluarga</label>
										<div class="col-sm-4">
											<input type="text" name="nomor_kk" pattern="\d{16}" class="form-control" placeholder="Nomor Kartu Keluarga (16 digit)">
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nomor KTP <span class="text-danger">*</span></label>
										<div class="col-sm-4">
											<input type="text" name="nomor_ktp" class="form-control" placeholder="Nomor KTP" required>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Alamat KTP <span class="text-danger">*</span></label>
										<div class="col-sm-4">
											<textarea name="alamat" class="form-control" placeholder="Alamat Sesuai KTP" rows="3" required></textarea>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Alamat Tinggal Sekarang <span class="text-danger">*</span></label>
										<div class="col-sm-4">
											<textarea name="alamat_tinggal_sekarang" class="form-control" placeholder="Alamat Domisili" rows="3" required></textarea>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Kota Lahir <span class="text-danger">*</span></label>
										<div class="col-sm-4">
											<input type="text" name="kota_lahir" class="form-control" placeholder="Kota / Kabupaten Tempat Lahir" required>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Agama</label>
										<div class="col-sm-4">
											<input type="text" name="agama" class="form-control" placeholder="Agama">
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Golongan Darah</label>
										<div class="col-sm-4">
											<input type="text" name="gol_darah" class="form-control" placeholder="Golongan Darah">
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Pendidikan Terakhir</label>
										<div class="col-sm-4">
											<select name="pendidikan_terakhir" id="pendidikan_terakhir" class="form-control">
												<option value="" selected>--- Pendidikan Terakhir ---</option>
												<option value="SMP">SMP</option>
												<option value="SMK">SMK</option>
												<option value="SMA">SMA</option>
												<option value="D3">D3</option>
												<option value="D4">D4</option>
												<option value="S1">S1</option>
												<option value="S2">S2</option>
											</select>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nama Institusi Pendidikan</label>
										<div class="col-sm-4">
											<input type="text" name="nama_institusi" class="form-control" placeholder="Nama Sekolah / Universitas">
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Jurusan</label>
										<div class="col-sm-4">
											<input type="text" name="jurusan" class="form-control" placeholder="Jurusan">
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nama Bank</label>
										<div class="col-sm-4">
											<input type="text" name="nama_bank" class="form-control" placeholder="Nama Bank (Aktif)">
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nomor Rekening (Aktif)</label>
										<div class="col-sm-4">
											<input type="text" name="norek_mandiri" class="form-control" placeholder="Nomor Rekening">
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Jenis Kelamin <span class="text-danger">*</span></label>
										<div class="col-sm-3">
											<select name="jk" id="jk" class="form-control" required>
												<option value="" selected>--- Pilih Jenis Kelamin ---</option>
												<option value="Laki-Laki">Laki-Laki</option>
												<option value="Perempuan">Perempuan</option>
											</select>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nomor Handphone <span class="text-danger">*</span></label>
										<div class="col-sm-4">
											<input type="text" name="telp" class="form-control" placeholder="Nomor Handphone" required>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nama Koordinator</label>
										<div class="col-sm-4">
											<select id="nama_koordinator" name="nama_koordinator" class="form-control">
												<option value="" selected>--- Pilih Koordinator ---</option>
												<?php 
													$koordinators = mysqli_query($conn, "SELECT * FROM koordinator ORDER BY nama_koordinator ASC");
													while ($k = mysqli_fetch_array($koordinators)) {
														echo '<option value="' . htmlspecialchars($k['id_koordinator']) . '">' . htmlspecialchars($k['nama_koordinator']) . '</option>';
													}
												?>
											</select>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nama Manager</label>
										<div class="col-sm-4">
											<select id="nama_manager" name="nama_manager" class="form-control">
												<option value="" selected>--- Pilih Manager ---</option>
												<?php 
													$managers = mysqli_query($conn, "SELECT * FROM manager ORDER BY nama_manager ASC");
													while ($m = mysqli_fetch_array($managers)) {
														echo '<option value="' . htmlspecialchars($m['id_manager']) . '">' . htmlspecialchars($m['nama_manager']) . '</option>';
													}
												?>
											</select>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Bagian</label>
										<div class="col-sm-4">
											<select id="nama_bagian" name="nama_bagian" class="form-control">
												<option value="" selected>--- Pilih Bagian ---</option>
												<?php 
													$bagians = mysqli_query($conn, "SELECT * FROM bagian ORDER BY nama_bagian ASC");
													while ($b = mysqli_fetch_array($bagians)) {
														echo '<option value="' . htmlspecialchars($b['id_bagian']) . '">' . htmlspecialchars($b['nama_bagian']) . '</option>';
													}
												?>
											</select>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Jumlah Cuti</label>
										<div class="col-sm-3">
											<input type="number" name="jml" min="0" value="0" class="form-control" placeholder="Jumlah Cuti">
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Hak Akses</label>
										<div class="col-sm-3">
											<select name="akses" id="akses" class="form-control" required>
												<option value="Karyawan" selected>Karyawan</option>
											</select>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Cabang</label>
										<div class="col-sm-4">
											<select name="cabang" id="cabang" class="form-control">
												<option value="" selected>--- Pilih Cabang ---</option>
												<option value="Puri">Puri</option>
												<option value="Bekasi">Bekasi</option>
												<option value="Cibinong">Cibinong</option>
												<option value="Surabaya">Surabaya</option>
												<option value="Medan">Medan</option>
												<option value="Bali">Bali</option>
												<option value="Banjarmasin">Banjarmasin</option>
												<option value="Gorontalo">Gorontalo</option>
												<option value="Palembang">Palembang</option>
											</select>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Status BPJS Kesehatan</label>
										<div class="col-sm-4">
											<select name="bpjs_kesehatan" id="bpjs_kesehatan" class="form-control">
												<option value="" selected>--- Pilih Status BPJS ---</option>
												<option value="Mandiri">Mandiri</option>
												<option value="PBI">PBI</option>
												<option value="Edabu">Edabu</option>
												<option value="Dengan Pasangan">Dengan Pasangan</option>
												<option value="Tidak Ada">Tidak Ada</option>
											</select>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nomor BPJS Ketenagakerjaan</label>
										<div class="col-sm-4">
											<input type="text" name="nomor_bpjs_ktr" class="form-control" placeholder="Kosongkan Jika Tidak Ada">
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Status Pernikahan</label>
										<div class="col-sm-4">
											<select name="status_kawin" id="status_kawin" class="form-control">
												<option value="Belum Menikah" selected>Belum Menikah</option>
												<option value="Sudah Menikah">Sudah Menikah</option>
											</select>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nama Pasangan Suami/Istri</label>
										<div class="col-sm-4">
											<input type="text" name="nama_pasangan" id="reject" class="form-control" placeholder="Nama Suami/Istri" disabled>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Pekerjaan Pasangan</label>
										<div class="col-sm-4">
											<input type="text" name="pekerjaan" id="reject1" class="form-control" placeholder="Pekerjaan Suami/Istri" disabled>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nomor HP Pasangan</label>
										<div class="col-sm-4">
											<input type="text" name="nomor_tlp" id="reject2" class="form-control" placeholder="Nomor Handphone" disabled>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nama Anak</label>
										<div class="col-sm-4">
											<input type="text" name="nama_anak" id="reject3" class="form-control" placeholder="Nama Anak Kandung" disabled>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nomor Emergensi 1</label>
										<div class="col-sm-4">
											<input type="text" name="nomor_emrg_pr" class="form-control" placeholder="Nomor Emergensi 1">
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nomor Emergensi 2</label>
										<div class="col-sm-4">
											<input type="text" name="nomor_emrg_kd" class="form-control" placeholder="Nomor Emergensi 2">
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Status Karyawan</label>
										<div class="col-sm-4">
											<select name="status_karyawan" class="form-control" required>
												<option value="" selected>--- Pilih Status Karyawan ---</option>
												<option value="Tetap">Tetap</option>
												<option value="Kontrak">Kontrak</option>
												<option value="Magang">Magang</option>
												<option value="Harian">Harian</option>
											</select>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Foto</label>
										<div class="col-sm-4">
											<input type="file" name="foto" class="form-control" accept="image/*">
										</div>
									</div>
								</div>
								<div class="panel-footer">
									<button type="submit" name="simpan" class="btn btn-success">Simpan</button>
									<a class="btn btn-warning" href="data_karyawan.php">Batal</a>
								</div>
							</div><!-- /.panel -->
						</form>
					</div><!-- /.col-lg-12 -->
				</div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div><!-- /#page-wrapper -->
<!-- bottom of file -->
<?php
	include("layout_bottom.php");
?>
