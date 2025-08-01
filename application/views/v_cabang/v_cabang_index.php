 <div class="row">
 	<div class="col-md-12 grid-margin stretch-card">
 		<div class="card">
 			<div class="card-header d-flex justify-content-between">
 				<div class="col-md-6">
 					<h3><?= $judul; ?></h3>
 				</div>
 				<div class="col-md-6 text-end">
 					<a href="javascript:void(0)" onclick="loadform('master/C_cabang/add')" class="btn btn-primary btn-sm">
 						<i class="fa-solid fa-plus"></i>
 						Tambah
 					</a>
 					<a href="javascript:void(0)" class="btn btn-secondary btn-sm" onclick="loadform('master/C_cabang')">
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
 								<th style="width: 5%;">No</th>
 								<th style="width: 20%">Kode Cabang</th>
 								<th>Nama Cabang</th>
 								<th>Nama Perusahaan</th>
 								<th>Status</th>
 								<th style="width: 10%" class="text-center">Aksi</th>
 							</tr>
 						</thead>
 						<tbody>
 							<?php $no = 1;
								foreach ($grid as $row) : ?>
 								<tr>
 									<td style="width: 5%;"> <?= $no++; ?></td>
 									<td style="width: 20%"><?= $row->szId; ?></td>
 									<td><?= $row->szName; ?></td>
 									<td><?= $row->szCompanyId; ?></td>
 									<td class="text-center"><span class="badge <?= $row->szStatus == 'INACTIVE' ? ' bg-danger' : ' bg-success' ?>"><?= $row->szStatus; ?></span></td>
 									<td class="text-center" style="width: 10%">
										<?php if ($row->szStatus == 'INACTIVE'){ ?>
											<button type="button" onclick="loadform('master/C_cabang/edit/<?= $row->iId; ?>')" title="Edit" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></button>
										<?php } else {?>
											<button type="button" onclick="loadform('master/C_cabang/edit/<?= $row->iId; ?>')" title="Detail" class="btn btn-secondary btn-sm"><i class="fa fa-eye "></i></button>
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
