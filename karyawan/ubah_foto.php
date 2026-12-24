<?php
	include("sess_check.php");
	
	
		$sql = "SELECT * FROM employee WHERE npp='". $sess_mngid ."'";
		$ress = mysqli_query($conn, $sql);
		$data = mysqli_fetch_array($ress);

	// deskripsi halaman
	$pagedesc = "Data Karyawan";
	$menuparent = "master";
	include("layout_top.php");
?>

<!-- top of file -->
		<!-- Page Content -->
		<div id="page-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                      <!-- </Center> <h1 class="page-header">Data Karyawan</h1> -->
                    </div><!-- /.col-lg-12 -->
                </div><!-- /.row -->

				<div class="row">
					<div class="col-lg-12"><?php include("layout_alert.php"); ?></div>
				</div>
				
				<div class="row">
					<div class="col-lg-12">
						<form class="form-horizontal" action="ubah_foto_update.php" method="POST" enctype="multipart/form-data">
							<div class="panel panel-default">
							<Center><div class="panel-heading"><h1> Data Karyawan</h1></div></Center>
								<div class="panel-body">
								
									<div class="form-group">
										<label class="control-label col-sm-3">Nama Lengkap</label>
										<div class="col-sm-4">
											<input type="text" name="nama_emp" class="form-control"  value="<?php echo $data['nama_emp'] ?>" required>
											<input type="hidden" name="npp" value="<?php echo $data['npp'] ?>">

										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Jenis Kelamin</label>
										<div class="col-sm-4">
											<select name="jk_emp" id="jk" class="form-control" required>
												<option value="Laki-Laki" <?php echo (($data['jk_emp'] ?? '') === 'Laki-Laki') ? 'selected' : ''; ?>>Laki-Laki</option>
												<option value="Perempuan" <?php echo (($data['jk_emp'] ?? '') === 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
											</select>
										</div>	
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Ukuran Kemeja / Sepatu</label>
										<div class="col-sm-2">
											<select name="ukuran_kemeja" class="form-control" required>
												<option value="">-- Kemeja --</option>
												<?php foreach (['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL', '4XL'] as $sz) { ?>
													<option value="<?php echo $sz; ?>" <?php echo (($data['ukuran_kemeja'] ?? '') === $sz) ? 'selected' : ''; ?>><?php echo $sz; ?></option>
												<?php } ?>
											</select>
										</div>
										<div class="col-sm-2">
											<select name="ukuran_sepatu" class="form-control" required>
												<option value="">-- Sepatu --</option>
												<?php for ($sh = 35; $sh <= 46; $sh++) { ?>
													<option value="<?php echo $sh; ?>" <?php echo (($data['ukuran_sepatu'] ?? '') === (string)$sh) ? 'selected' : ''; ?>><?php echo $sh; ?></option>
												<?php } ?>
											</select>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Kota / Tanggal Lahir</label>
										<div class="col-sm-2">
											<input type="text" name="kota_lahir" class="form-control" value="<?php echo htmlspecialchars($data['kota_lahir'] ?? ''); ?>" placeholder="Kota Lahir" required>
										</div>
										<div class="col-sm-2">
											<input type="date" name="tanggal_lahir" class="form-control" value="<?php echo htmlspecialchars($data['tanggal_lahir'] ?? ''); ?>" required>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Agama / Gol. Darah</label>
										<div class="col-sm-2">
											<select name="agama" class="form-control" required>
												<option value="">-- Agama --</option>
												<?php foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $ag) { ?>
													<option value="<?php echo $ag; ?>" <?php echo (($data['agama'] ?? '') === $ag) ? 'selected' : ''; ?>><?php echo $ag; ?></option>
												<?php } ?>
											</select>
										</div>
										<div class="col-sm-2">
											<select name="gol_darah" class="form-control" required>
												<option value="">-- Gol. Darah --</option>
												<?php foreach (['A', 'B', 'AB', 'O', '-'] as $gd) { ?>
													<option value="<?php echo $gd; ?>" <?php echo (($data['gol_darah'] ?? '') === $gd) ? 'selected' : ''; ?>><?php echo $gd; ?></option>
												<?php } ?>
											</select>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nomor KTP</label>
										<div class="col-sm-4">
											<input type="text" name="nomor_ktp" class="form-control" maxlength="16" value="<?php echo htmlspecialchars($data['nomor_ktp'] ?? ''); ?>" required>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nomor Kartu Keluarga</label>
										<div class="col-sm-4">
											<input type="text" name="nomor_kk" class="form-control" maxlength="16" value="<?php echo htmlspecialchars($data['nomor_kk'] ?? ''); ?>" required>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nomor NPWP</label>
										<div class="col-sm-4">
											<input type="text" name="nomor_npwp" class="form-control" value="<?php echo htmlspecialchars($data['nomor_npwp'] ?? ''); ?>">
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Upload KTP / KK (Opsional Ubah)</label>
										<div class="col-sm-2">
											<input type="file" name="foto_ktp" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
											<?php if (!empty($data['foto_ktp'])) { ?>
												<small><a href="../uploads/biodata/<?php echo rawurlencode($data['foto_ktp']); ?>" target="_blank">Lihat KTP saat ini</a></small>
											<?php } ?>
										</div>
										<div class="col-sm-2">
											<input type="file" name="foto_kk" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
											<?php if (!empty($data['foto_kk'])) { ?>
												<small><a href="../uploads/biodata/<?php echo rawurlencode($data['foto_kk']); ?>" target="_blank">Lihat KK saat ini</a></small>
											<?php } ?>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Alamat KTP</label>
										<div class="col-sm-4">
											<textarea name="alamat" class="form-control" placeholder="Alamat" rows="3" required><?php echo htmlspecialchars($data['alamat'] ?? ''); ?></textarea>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Status &amp; Alamat Domisili</label>
										<div class="col-sm-4">
											<select name="status_tinggal" class="form-control" style="margin-bottom:8px;" required>
												<option value="">-- Status Tempat Tinggal --</option>
												<?php foreach (['Orang Tua', 'Kos', 'Hotel', 'Sendiri', 'Lainnya'] as $st) { ?>
													<option value="<?php echo $st; ?>" <?php echo (($data['status_tinggal'] ?? '') === $st) ? 'selected' : ''; ?>><?php echo $st; ?></option>
												<?php } ?>
											</select>
											<textarea name="alamat_tinggal_sekarang" class="form-control" placeholder="Alamat Domisili" rows="3" required><?php echo htmlspecialchars($data['alamat_tinggal_sekarang'] ?? ''); ?></textarea>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nomor Telepon</label>
										<div class="col-sm-4">
											<input type="text" name="telp_emp" class="form-control" placeholder="Telepon" value="<?php echo htmlspecialchars($data['telp_emp'] ?? ''); ?>" required>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nama Bank &amp; No. Rekening</label>
										<div class="col-sm-2">
											<input type="text" name="nama_bank" class="form-control" placeholder="Nama Bank" value="<?php echo htmlspecialchars($data['nama_bank'] ?? ''); ?>" required>
										</div>
										<div class="col-sm-2">
											<input type="text" name="norek_mandiri" class="form-control" placeholder="No. Rekening" value="<?php echo htmlspecialchars($data['norek_mandiri'] ?? ''); ?>" required>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nama Pasangan Suami / Istri</label>
										<div class="col-sm-4">
											<input type="text" name="nama_pasangan" class="form-control" value="<?php echo htmlspecialchars($data['nama_pasangan'] ?? ''); ?>">
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Nomor Hp Pasangan / Jumlah Anak</label>
										<div class="col-sm-2">
											<input type="text" name="nomor_tlp" class="form-control" placeholder="Telepon" value="<?php echo htmlspecialchars($data['nomor_tlp'] ?? ''); ?>">
										</div>
										<div class="col-sm-2">
											<input type="number" name="jumlah_anak" class="form-control" min="0" placeholder="Jml Anak" value="<?php echo htmlspecialchars($data['jumlah_anak'] ?? '0'); ?>">
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-sm-3">Kontak Darurat 1</label>
										<div class="col-sm-2">
											<input type="text" name="emrg1_name" class="form-control" placeholder="Nama Kontak" value="<?php echo htmlspecialchars($data['emrg1_name'] ?? ''); ?>">
										</div>
										<div class="col-sm-2">
											<input type="text" name="emrg1_phone" class="form-control" placeholder="No. HP" value="<?php echo htmlspecialchars($data['emrg1_phone'] ?? ''); ?>">
										</div>
									</div>
								</div>
								<div class="panel-footer">
									<button type="submit" name="perbarui" class="btn btn-success">Update</button>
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