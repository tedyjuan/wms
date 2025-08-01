<div class="row">
	<div class="col-md-12 grid-margin stretch-card">
		<div class="card">
			<div class="card-header d-flex justify-content-between">
				<div class="col-md-6">
					<h3><?= $title; ?></h3>
				</div>
				<div class="col-md-6 text-end">
					<a href="javascript:void(0)" onclick="loadform('<?= $load_grid; ?>')" class="btn btn-primary btn-sm">
						<i class="fa-solid fa-arrow-left"></i>
						Back
					</a>
					<a href="javascript:;" onclick="loadform('<?= $load_edit; ?>')" class="btn btn-secondary btn-sm">
						<i class="fa-solid fa-refresh"></i>
						Refresh
					</a>
				</div>
			</div>
			<div class="card-body">
				<form name="forms_update" id="forms_update" method="POST" data-parsley-validate="">
					<?= add_csrf() ?>
					<div class="row">
						<div class="col-md-6 mb-3">
							<label for="code" class="form-label">Kode Produk</label>
							<input type="text" class="form-control" id="code" value="<?= $grid->code; ?>" name="code" readonly>
							<input type="hidden" value="<?= $grid->uuid; ?>" name="uuid" readonly>
							<input type="hidden" value="<?= $grid->name; ?>" name="nama_old" readonly>
						</div>
						<div class="col-md-6 mb-3">
							<label for="kategori" class="form-label">Kategori Produk<code>*</code></label>
							<select class="form-control" name="kategori" id="kategori" data-parsley-required="true" required data-parsley-errors-container="#err_kategori">
								<option value="<?= $grid->categorie_code; ?>"><?= $grid->categorie_code . ' - ' . $grid->nm_kategori; ?></option>
							</select>
							<span id="err_kategori"></span>
						</div>

					</div>
					<div class="row">
						<div class="col-md-6 mb-3">
							<label for="name" class="form-label">Nama Produk</label>
							<input type="text" value="<?= $grid->name; ?>" class="form-control" id="name" name="name" data-parsley-required="true" required placeholder="Input Nama Produk">
						</div>
						<div class="col-md-6 mb-3">
							<label for="satuan" class="form-label">Satuan Produk<code>*</code></label>
							<select class="form-control" name="satuan" id="satuan" data-parsley-required="true" required data-parsley-errors-container="#err_satuan">
								<option value="<?= $grid->uom_code; ?>"><?= $grid->uom_code . ' - ' . $grid->nm_uom; ?></option>
							</select>
							<span id="err_satuan"></span>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12 mb-3">
							<label for="description" class="form-label">Deskripsi Produk</label>
							<textarea name="description" class="form-control" id="description" rows="3" placeholder="Input Deskripsi Produk" required><?= $grid->description; ?></textarea>
						</div>
					</div>
					<button type="button" id="btnsubmit" class="btn btn-primary me-2">
						<i class="fa-sharp fa-regular fa-paper-plane"></i> Submit</button>
					<button type="reset" class="btn btn-secondary">
						<i class="fa-solid fa-eraser"></i> Reset
					</button>
				</form>
			</div>
		</div>
	</div>
</div>
<script>
	$(document).ready(function() {
		$('#btnsubmit').click(function() {
			var form = $("#forms_update");
			form.parsley().validate();
			if (form.parsley().isValid()) {
				$.ajax({
					url: '<?= $url_update; ?>',
					type: 'POST',
					method: 'POST',
					dataType: 'JSON',
					data: form.serialize(),
					beforeSend: function() {
						showLoader();
					},
					success: function(data) {
						hideLoader();
						if (data.hasil == 'true') {
							swet_sukses(data.pesan);
							loadform('<?= $load_grid; ?>');
						} else {
							swet_gagal(data.pesan);
						}
					}
				});
			}
		});
		$('#kategori').select2({
			placeholder: 'pilih kategori',
			minimumInputLength: 1,
			ajax: {
				url: "<?= $url_kategori; ?>",
				dataType: "json",
				delay: 250,
				data: function(params) {
					return {
						search: params.term
					};
				},
				processResults: function(data) {
					var results = [];
					$.each(data, function(index, item) {
						results.push({
							id: item.code,
							text: item.code + ' - ' + item.name,
						});
					});
					return {
						results: results
					};
				}
			}
		});
		$('#satuan').select2({
			placeholder: 'pilih satuan',
			minimumInputLength: 1,
			ajax: {
				url: "<?= $url_uom; ?>",
				dataType: "json",
				delay: 250,
				data: function(params) {
					return {
						search: params.term
					};
				},
				processResults: function(data) {
					var results = [];
					$.each(data, function(index, item) {
						results.push({
							id: item.code,
							text: item.code + ' - ' + item.name,
						});
					});
					return {
						results: results
					};
				}
			}
		});
	});
</script>
