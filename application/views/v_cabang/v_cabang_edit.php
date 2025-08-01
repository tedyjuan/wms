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
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="code" class="form-label">Kode Cabang<code>*</code></label>
							<input type="text" class="form-control karakter" id="code" name="code"
								data-parsley-length="[3,3]" value="<?= $grid->szId; ?>"
								data-parsley-trigger="keyup" data-parsley-errors-container=".err_code"
								placeholder="hanya angka 3 Karakter" required>
							<span class="text-danger err_code"></span>
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="code_singkatan" class="form-label">Kode Singkatan<code>*</code></label>
							<input type="text" class="form-control karakter" id="code_singkatan"
								data-parsley-length="[3,3]" value="<?= $grid->szAbbreviation; ?>"
								data-parsley-trigger="keyup" data-parsley-errors-container=".code_singkatan"
								name="code_singkatan" placeholder="hanya Alfabet EX : JKT" data-parsley-required="true" required>
							<span class="text-danger err_code_singkatan"></span>

						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="npwp" class="form-label">NPWP</label>
							<input type="text" class="form-control" id="npwp" value="<?= $grid->szTaxEntityId; ?>" name="npwp" placeholder="Input Npwp">
						</div>
					</div>
					<div class="row">
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="name" class="form-label">Nama Cabang<code>*</code></label>
							<input type="text" class="form-control" id="name" name="name" value="<?= $grid->szName; ?>"
								oninput="this.value = this.value.toUpperCase()" data-parsley-errors-container=".err_name"
								data-parsley-required="true" required placeholder="Input Nama Cabang">
							<span class="text-danger err_name"></span>
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="Perusahaan" class="form-label">Perusahaan<code>*</code></label>
							<input type="text" class="form-control" id="Perusahaan" name="Perusahaan"
								oninput="this.value = this.value.toUpperCase()" value="<?= $grid->szCompanyId; ?>"
								data-parsley-required="true" required placeholder="Input Nama Perusahaan">
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="Provinsi" class="form-label">Provinsi<code>*</code></label>
							<input type="text" class="form-control" id="Provinsi" name="Provinsi" value="<?= $grid->szProvince; ?>"
								oninput="this.value = this.value.toUpperCase()"
								data-parsley-required="true" required placeholder="Input Nama Provinsi">
						</div>
					</div>
					<div class="row">
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="Kota" class="form-label">Kota<code>*</code></label>
							<input type="text" class="form-control" id="Kota" name="Kota"
								oninput="this.value = this.value.toUpperCase()" value="<?= $grid->szCity; ?>"
								data-parsley-required="true" required placeholder="Input Nama Kota">
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="Kecamatan" class="form-label">Kecamatan<code>*</code></label>
							<input type="text" class="form-control" id="Kecamatan" name="Kecamatan"
								oninput="this.value = this.value.toUpperCase()" value="<?= $grid->szDistrict; ?>"
								data-parsley-required="true" required placeholder="Input Nama Kecamatan">
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="Kelurahan" class="form-label">Kelurahan<code>*</code></label>
							<input type="text" class="form-control" id="Kelurahan" name="Kelurahan"
								oninput="this.value = this.value.toUpperCase()" value="<?= $grid->szSubDistrict; ?>"
								data-parsley-required="true" required placeholder="Input Nama Kelurahan">
						</div>
					</div>
					<div class="row">
						<div class="col-md-12 col-lg-12 mb-3">
							<label for="Kelurahan" class="form-label">Keterangan</label>
							<textarea class="form-control" name="desc" id="desc" placeholder="Input keterangan"><?= $grid->szDescription; ?></textarea>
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
		$("#code, #name, #code_singkatan").on("focus input", function() {
			$(".err_" + $(this).attr("name")).html("");
		});
		$('.karakter').on('input', function() {
			let elementId = $(this).attr('id');
			let sanitizedValue = '';
			if (elementId === 'code') {
				sanitizedValue = $(this).val().replace(/[^0-9]/g, '').toUpperCase();
			} else {
				sanitizedValue = $(this).val().replace(/[^a-zA-Z]/g, '').toUpperCase();
			}
			if (sanitizedValue.length > 3) {
				sanitizedValue = sanitizedValue.substring(0, 3);
			}

			$(this).val(sanitizedValue);
		});
		$('#btnsubmit').click(function() {
			var form = $("#forms_update");
			form.parsley().validate();
			if (form.parsley().isValid()) {
				$.ajax({
					url: '<?= $url_update; ?>',
					type: 'POST',
					method: 'POST',
					dataType: 'JSON',
					data: form.serialize() +
						'&uuid=<?= $grid->iId; ?>',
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
