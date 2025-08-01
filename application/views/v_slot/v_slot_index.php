 <div class="row">
 	<div class="col-md-12 grid-margin stretch-card">
 		<div class="card">
 			<div class="card-header d-flex justify-content-between">
 				<div class="col-md-6">
 					<h3><?= $judul; ?></h3>
 				</div>
 				<div class="col-md-6 text-end">
 					<a href="javascript:void(0)" onclick="loadform('master/C_slot/add')" class="btn btn-primary btn-sm">
 						<i class="fa-solid fa-plus"></i>
 						Tambah
 					</a>
 					<a href="javascript:void(0)" class="btn btn-secondary btn-sm" onclick="loadform('master/C_slot')">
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
 								<th style="width: 10px;">No</th>
 								<th>Kode Rak</th>
 								<th>Kombinasi Kode Rak</th>
 								<th>Nama Rak</th>
 								<th>Gudang</th>
 								<th>Cabang</th>
 								<th>Status</th>
 								<th class="text-center">Aksi</th>
 							</tr>
 						</thead>
 						<tbody>
 							<?php $no = 1;
								foreach ($grid as $row) : ?>
 								<tr>
 									<td> <?= $no++; ?></td>
 									<td><?= $row->szId; ?></td>
 									<td><?= $row->szCombinationId; ?></td>
 									<td><?= $row->szName; ?></td>
 									<td><?= $row->szWarehouseId . ' - ' . $row->warehouseName; ?></td>
 									<td><?= $row->szBranchId . ' - ' . $row->branchName; ?></td>
 									<td class="text-center"><span class="badge <?= $row->szStatus == 'INACTIVE' ? ' bg-danger' : ' bg-success' ?>"><?= $row->szStatus; ?></span></td>
 									<td class="text-center" style="width: 10px;">
 										<?php if ($row->szStatus == 'INACTIVE') { ?>
 											<button type="button" onclick="loadform('master/C_slot/edit/<?= $row->iId; ?>')" title="Edit" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></button>
 											<button type="button" onclick="hapus('<?= $row->iId; ?>', '<?= $url_hapus; ?>', '<?= $load_grid; ?>' )" title="Delete" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
 										<?php } else { ?>
 											<button type="button" onclick="loadform('master/C_slot/edit/<?= $row->iId; ?>')" title="Detail" class="btn btn-success btn-sm"><i class="fa fa-eye "></i></button>
 											<button type="button" title="lock" class="btn btn-secondary btn-sm"><i class="fa fa-lock"></i></button>
 										<?php } ?>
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
