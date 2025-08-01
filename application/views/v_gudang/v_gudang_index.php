 <div class="row">
 	<div class="col-md-12 grid-margin stretch-card">
 		<div class="card">
 			<div class="card-header d-flex justify-content-between">
 				<div class="col-md-6">
 					<h3><?= $judul; ?></h3>
 				</div>
 				<div class="col-md-6 text-end">
 					<a href="javascript:void(0)" onclick="loadform('master/C_gudang/add')" class="btn btn-primary btn-sm">
 						<i class="fa-solid fa-plus"></i>
 						Tambah
 					</a>
 					<a href="javascript:void(0)" class="btn btn-secondary btn-sm" onclick="loadform('master/C_gudang')">
 						<i class="fa-solid fa-refresh"></i>
 						Refresh
 					</a>
 				</div>
 			</div>
 			<div class="card-body">
 				<div class="table-responsive">
 					<?= add_csrf() ?>

 					<table id="mytable" class="table-bordered table-sm table">
 						<thead class="table-primary">
 							<tr>
 								<th>No</th>
 								<th>Kode Gudang</th>
 								<th>Nama Gudang</th>
 								<th>Cabang</th>
 								<th>Status</th>
 								<th>Aksi</th>
 							</tr>
 						</thead>
 						<tbody>
 							<?php $no = 1;
								foreach ($grid as $row) : ?>
 								<tr>
 									<td style="width: 5%;"> <?= $no++; ?></td>
 									<td><?= $row->szId; ?></td>
 									<td><?= $row->szName; ?></td>
 									<td><?= $row->szBranchId; ?></td>
 									<td class="text-center"><span class="badge <?= $row->szStatus == 'INACTIVE' ? ' bg-danger' : ' bg-success' ?>"><?= $row->szStatus; ?></span></td>
 									<td style="width: 10%">
 										<button type="button" onclick="loadform('master/c_gudang/detail/<?= $row->iId; ?>')" title="Detail" class="btn btn-success btn-sm"><i class="fa fa-eye"></i></button>
 										<button type="button" onclick="loadform('master/c_gudang/edit/<?= $row->iId; ?>')" title="Edit" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></button>
 										<button type="button" onclick="hapus('<?= $row->iId; ?>', '<?= $url_hapus; ?>', '<?= $load_grid; ?>' )" title="Delete" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
 									</td>
 								</tr>
 							<?php endforeach; ?>
 						</tbody>
 					</table>
 				</div>
 			</div>
 		</div>
 	</div>
 </div>
 <script>
 	$(document).ready(function() {
 		$('#mytable').DataTable({
 			"order": []
 		});
 	});
 </script>
