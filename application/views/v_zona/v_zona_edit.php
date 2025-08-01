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
							<label for="code" class="form-label">Kode Zona <code>*</code> </label>
							<input type="text" class="form-control karakter" id="code" name="code"
								value="<?= substr($grid->szId, 0, 3); ?>"
								placeholder="Input Zona tanpa spasi dan karakter" onkeyup="concate()"
								data-parsley-length="[3,3]" data-parsley-required="true" required>
							<span class="text-danger err_code"></span>

						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="code" class="form-label">Cabang <code>*</code> </label>
							<select name="cabang" id="cabang" class="form-control" onchange="getdatagudang()" required data-parsley-required="true">
								<option value="">-- Pilih Cabang --</option>
								<?php foreach ($cabang as $row) : ?>
									<option value="<?= $row->szId; ?>" <?= $grid->szBranchId == $row->szId ? 'Selected' : ''; ?>>
										<?= $row->szId; ?> - <?= $row->szName; ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="gudang" class="form-label">Gudang <code>*</code> </label>
							<select name="gudang" id="gudang" class="form-control" required data-parsley-required="true" onchange="concate()">
								<?php foreach ($warehouse as $row) : ?>
									<option value="<?= $row->szId; ?>" <?= $grid->szWarehouseId == $row->szId ? 'Selected' : ''; ?>>
										<?= $row->szId; ?> - <?= $row->szName; ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6 col-lg-6 mb-3">
							<label for="name" class="form-label">Nama Zona <code>*</code> </label>
							<input type="text" oninput="this.value = this.value.toUpperCase()" class="form-control "
								value="<?= $grid->szName; ?>"
								id="name" name="name" data-parsley-required="true" placeholder="Input Nama Zona">
							<span class="text-danger err_name"></span>
						</div>
						<div class="col-md-6 col-lg-6 mb-3">
							<label for="parameter" class="form-label">Kombinasi Kode<code>*</code> </label>
							<input type="text" class="form-control" id="parameter" name="parameter" value="<?= $grid->szCombinationId; ?>" readonly>
							<span class="text-danger errparameter"></span>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6 col-lg-6 mb-3">
							<label for="luas" class="form-label">Luas/m2</label>
							<input type="text" class="form-control number" id="luas" name="luas" value="<?= $grid->szAreaSqM; ?>" placeholder="Input Luas gudang">
						</div>
						<div class="col-md-6 col-lg-6 mb-3">
							<label for="kapasitas" class="form-label">Kapasitas/Kg</label>
							<input type="text" class="form-control number" id="kapasitas" value="<?= $grid->szCapacityKg; ?>" name="kapasitas" placeholder="Input Kapasitas gudang">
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
			sanitizedValue = $(this).val().replace(/[^a-zA-Z0-9]/g, '').toUpperCase();
			if (sanitizedValue.length > 3) {
				sanitizedValue = sanitizedValue.substring(0, 3);
			}

			$(this).val(sanitizedValue);
		});
		$('.number').on('input', function() {
			let elementId = $(this).attr('id');
			let sanitizedValue = '';
			sanitizedValue = $(this).val().replace(/[^0-9]/g, '').toUpperCase();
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
							if (data.param == 'validasi') {
								$(".err_name").html(data.err_name);
								$(".err_code").html(data.err_code);
							} else {
								swet_gagal(data.pesan);
								$(".err_name").html('');
								$(".err_code").html('');
							}
						}
					}
				});
			}
		});

	});

	function getdatagudang() {
		let cabangId = $("#cabang").val();
		if (cabangId != '') {
			$.ajax({
				url: '<?= base_url("master/C_zona/getzonaByCabang") ?>',
				type: 'POST',
				data: {
					cabang: cabangId
				},
				dataType: 'json',
				success: function(data) {
					$("#parameter").val('');
					if (data.hasil == 'true') {
						$('#gudang').html('<option value="">-- Pilih Gudang --</option>');
						$.each(data.postdata, function(index, item) {
							$('#gudang').append('<option value="' + item.szId + '">' + item.szId + ' - ' + item.szName + '</option>');
						});
					} else {
						$('#gudang').html('<option value="">-- Pilih Gudang --</option>');
					}
				}
			});
		}
	}

	function concate() {
		let code = $("#code").val();
		let gudang = $("#gudang").val();
		var concate = gudang + '-' + code;
		$("#parameter").val(concate);

	}
</script>
