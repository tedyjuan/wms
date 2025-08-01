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
					<a href="javascript:;" onclick="loadform('<?= $load_add; ?>')" class="btn btn-secondary btn-sm">
						<i class="fa-solid fa-refresh"></i>
						Refresh
					</a>
				</div>
			</div>
			<div class="card-body">
				<form name="forms_add" id="forms_add" method="POST" data-parsley-validate="">
					<?= add_csrf() ?>
					<div class="col-md-10 mb-3">
						<label for="code" class="form-label">Kode Pelanggan</label>
						<input type="text" class="form-control" id="code" value="<?= $code; ?>" name="code" readonly>
					</div>
					<div class="col-md-10 mb-3">
						<label for="name" class="form-label">Nama Pelanggan</label>
						<input type="text" class="form-control" id="name" name="name"
							placeholder="Input Nama Pelanggan" oninput="this.value = this.value.toUpperCase()"
							data-parsley-required="true" required>
					</div>
					<div class="col-md-10 mb-3">
						<label for="contact" class="form-label">Kontak</label>
						<input type="text" class="form-control" id="contact" name="contact"
							placeholder="Input Kontak" data-parsley-required="true" required>
					</div>
					<div class="col-md-10 mb-3">
						<label for="address" class="form-label">Address</label>
						<textarea class="form-control" name="address" id="address" placeholder="Address"></textarea>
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
			var form = $("#forms_add");
			form.parsley().validate();
			if (form.parsley().isValid()) {
				$.ajax({
					url: '<?= $url_insert; ?>',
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

	});
</script>
