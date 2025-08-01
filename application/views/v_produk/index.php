 <div class="row">
 	<div class="col-md-12 grid-margin stretch-card">
 		<div class="card">
 			<div class="card-header d-flex justify-content-between">
 				<div class="col-md-6">
 					<h3><?= $judul; ?></h3>
 				</div>
 				<div class="col-md-6 text-end">
 					<a href="javascript:void(0)" onclick="loadform('produk/C_produk/add')" class="btn btn-primary btn-sm">
 						<i class="fa-solid fa-plus"></i>
 						Tambah
 					</a>
 					<a href="javascript:void(0)" class="btn btn-secondary btn-sm" onclick="loadform('produk/C_produk')">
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
 								<th style="width: 20%">Kode Produk</th>
 								<th>Nama Produk</th>
 								<th>Kategori</th>
 								<th>Satuan</th>
 								<th>Deskripsi</th>
 								<th style="width: 10%" class="text-center">Aksi</th>
 							</tr>
 						</thead>
 						<tbody>
 							<?php $no = 1;
								foreach ($grid as $row) : ?>
 								<tr>
 									<td style="width: 5%;"> <?= $no++; ?></td>
 									<td style="width: 20%"><?= $row->code; ?></td>
 									<td><?= $row->name; ?></td>
 									<td><?= $row->categorie_code . ' - ' . $row->nm_kategori ?></td>
 									<td><?= $row->uom_code . ' - ' . $row->nm_uom ?></td>
 									<td><?= $row->description; ?></td>
 									<td style="width: 10%">
 										<button type="button" onclick="loadform('produk/C_produk/edit/<?= $row->uuid; ?>')" title="Edit" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></button>
 										<button type="button" onclick="hapus('<?= $row->uuid; ?>', '<?= $url_hapus; ?>', '<?= $load_grid; ?>' )" title="Delete" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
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
