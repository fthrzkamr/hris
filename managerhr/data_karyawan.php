<?php
	include("sess_check.php");
	ensureEmployeeContractColumns($conn);
	
	// deskripsi halaman
	$pagedesc = "Data Karyawan";
	include("layout_top.php");
	include("dist/function/format_tanggal.php");
	include("dist/function/format_rupiah.php");
?>
<style>
	#tabel-data {
		width: 100% !important;
		font-size: 12px;
	}
	#tabel-data th, #tabel-data td {
		padding: 6px 5px !important;
		vertical-align: middle !important;
	}
	#tabel-data th {
		font-size: 11px;
		text-align: center;
		white-space: nowrap;
	}
	.table-responsive {
		border: none !important;
		overflow-x: auto;
	}
</style>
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
						<div class="panel panel-default">
							<div class="panel-heading">
								<a href="data_karyawan_tambah.php" class="btn btn-success">Tambah Karyawan</a>
								<a href="data_karyawan_cetak.php" class="btn btn-danger">.Pdf</a>
								<a href="data_karyawan_xls.php" class="btn btn-success">.Xls</a>
							</div>
							<div class="panel-body">
								<table class="table table-striped table-bordered table-hover" id="tabel-data">
									<thead>
										<tr>
											<th width="1%">No</th>
											<th>NIK</th>
											<th>Nama Karyawan</th>
											<th>Telepon</th>
											<th>Bagian</th>
											<th>Koordinator</th>
											<th>Sisa Cuti</th>
											<th>Status Karyawan</th>
											<th>Mulai Kontrak</th>
											<th>Akhir Kontrak</th>
											<th>Opsi</th>
										</tr>
									</thead>
									<tbody>
										<?php
											$i = 1;
											$sql = "SELECT B.nama_bagian,B.id_bagian, C.nama_koordinator, A.npp,A.nama_emp, A.telp_emp, A.jml_cuti,A.aktif, A.status_karyawan, A.tanggal_mulai_kontrak, A.tanggal_akhir_kontrak  
                                                    FROM employee AS A 
                                                    LEFT JOIN bagian AS B ON A.nama_bagian = B.id_bagian 
                                                    LEFT JOIN koordinator AS C ON A.nama_koordinator = C.id_koordinator
                                                    ORDER BY A.nama_emp ASC";
											$ress = mysqli_query($conn, $sql);
											while($data = mysqli_fetch_array($ress)) {
												echo '<tr>';
												echo '<td class="text-center">'. $i .'</td>';
												echo '<td class="text-center">'. $data['npp'] .'</td>';
												echo '<td>'. htmlspecialchars($data['nama_emp']) .'</td>';
												echo '<td class="text-center">'. htmlspecialchars($data['telp_emp']) .'</td>';
												echo '<td class="text-center">'. htmlspecialchars($data['nama_bagian'] ?? '-') .'</td>';
												echo '<td class="text-center">'. htmlspecialchars($data['nama_koordinator'] ?? '-') .'</td>';
												echo '<td class="text-center">'. $data['jml_cuti'] .'</td>';
                                                echo '<td class="text-center">'. $data['aktif'] . ' - ' . $data['status_karyawan'] . '</td>';
												echo '<td class="text-center" style="white-space:nowrap;">'. formatContractDate($data['tanggal_mulai_kontrak'] ?? '') .'</td>';
												echo '<td class="text-center" style="white-space:nowrap;">'. formatContractDate($data['tanggal_akhir_kontrak'] ?? '') .'</td>';
												echo '<td class="text-center" style="white-space:nowrap;">
													  <a href="#myModal" data-toggle="modal" data-load-code="'.$data['npp'].'" data-remote-target="#myModal .modal-body" class="btn btn-primary btn-xs">Detail</a>
													  <a href="data_karyawan_edit.php?npp='. $data['npp'] .'" class="btn btn-warning btn-xs">Edit</a>
													  <a href="data_karyawan_hapus.php?id='. $data['npp'].'" onclick="return confirm(\'Apakah anda yakin akan menghapus '. $data['nama_emp'] .'?\');" class="btn btn-danger btn-xs">Hapus</a>
													  </td>';
												echo '</tr>';												
												$i++;
											}
										?>
									</tbody>
								</table>
							</div>
			<!-- Large modal -->
			<div class="modal fade bs-example-modal" id="myModal" tabindex="-1" role="dialog" aria-hidden="true">
				<div class="modal-dialog modal-lg">
					<div class="modal-content">
						<div class="modal-body">
							<p>Loading...</p>
						</div>
					</div>
				</div>
			</div>    
						</div><!-- /.panel -->
					</div><!-- /.col-lg-12 -->
				</div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div><!-- /#page-wrapper -->
<!-- bottom of file -->
<script type="text/javascript">
	$(document).ready(function() {
		$('#tabel-data').DataTable({
			"responsive": true,
			"processing": true,
			"columnDefs": [
				{ "orderable": false, "targets": [10] }
			]
		});
		
		$('#tabel-data').parent().addClass("table-responsive");
	});
</script>
	<script>
		var app = {
			code: '0'
		};
		
		$('[data-load-code]').on('click',function(e) {
					e.preventDefault();
					var $this = $(this);
					var code = $this.data('load-code');
					if(code) {
						$($this.data('remote-target')).load('karyawan_detail.php?code='+code);
						app.code = code;
						
					}
		});		
    </script>
<?php
	include("layout_bottom.php");
?>
