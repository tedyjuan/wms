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
							<label for="code" class="form-label">Cabang <code>*</code> </label>
							<select name="cabang" id="cabang" class="form-control" onchange="getdatagudang()" required data-parsley-required="true">
								<option value="">-- Pilih Cabang --</option>
								<?php foreach ($cabang as $row) : ?>
									<option value="<?= $row->szId; ?>" <?= $grid->szBranchId == $row->szId ? 'selected' : ''; ?>>
										<?= $row->szId; ?> - <?= $row->szName; ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="gudang" class="form-label">Gudang <code>*</code> </label>
							<select name="gudang" id="gudang" class="form-control" onchange="getdatazona()" required data-parsley-required="true">
								<option value="<?= $grid->szWarehouseId; ?>"><?= $grid->szWarehouseId; ?> - <?= $grid->warehouseName; ?></option>
							</select>
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="zona" class="form-label">Zona Gudang <code>*</code> </label>
							<select name="zona" id="zona" class="form-control" onchange="concate()" required data-parsley-required="true">
								<option value="<?= $grid->szZoneId; ?>"><?= $grid->szZoneId; ?> - <?= $grid->zoneName; ?></option>
							</select>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="code" class="form-label">Kode Rak <code>*</code> </label>
							<input type="text" class="form-control karakter" id="code" name="code"
								placeholder="Input 3 karakter " onkeyup="concate()" value="<?= $grid->szId; ?>"
								data-parsley-length="[3,3]" data-parsley-required="true" required>
							<span class="text-danger err_code"></span>
						</div>

						<div class="col-md-4 col-lg-4 mb-3">
							<label for="name" class="form-label">Nama Rak <code>*</code> </label>
							<input type="text" oninput="this.value = this.value.toUpperCase()" class="form-control "
								value="<?= $grid->szName; ?>"
								id="name" name="name" data-parsley-required="true" placeholder="Input Nama Rak">
							<span class="text-danger err_name"></span>
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="parameter" class="form-label">Kombinasi Kode Rak </label>
							<input type="text" class="form-control" id="parameter" name="parameter" value="<?= $grid->szCombinationId; ?>" readonly>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="luas" class="form-label">Luas Area Rak</label>
							<input type="text" class="form-control number" id="luas" name="luas" value="<?= $grid->szAreaSqM; ?>" placeholder="Input Luas Rak">
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="tinggi" class="form-label">Tinggi Rak</label>
							<input type="text" class="form-control number" id="tinggi" name="tinggi" value="<?= $grid->szHeight; ?>" placeholder="Input Tinggi Rak">
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="lebar" class="form-label">Lebar Rak</label>
							<input type="text" class="form-control number" id="lebar" name="lebar" value="<?= $grid->szWidth; ?>" placeholder="Input Lebar Rak">
						</div>
					</div>
					<div class="row">
						<div class="col-md-3 col-lg-3 mb-3">
							<label for="kap_vol" class="form-label">Kapasitas volume</label>
							<input type="text" class="form-control number" id="kap_vol" name="kap_vol" value="<?= $grid->szCapacityVol; ?>" placeholder="Input kapasitas Volume">
						</div>
						<div class="col-md-3 col-lg-3 mb-3">
							<label for="kap_kg" class="form-label">Kapasitas Kilogram</label>
							<input type="text" class="form-control number" id="kap_kg" name="kap_kg" value="<?= $grid->szCapacityKg; ?>" placeholder="Input kapasitas Kg">
						</div>
						<div class="col-md-3 col-lg-3 mb-3">
							<label for="kap_laci" class="form-label">kapasitas Laci</label>
							<input type="text" class="form-control number" id="kap_laci" name="kap_laci" value="<?= $grid->szCapacityRow; ?>" placeholder="Input kapasitas Laci">
						</div>
						<div class="col-md-3 col-lg-3 mb-3">
							<label for="kedalaman_rak" class="form-label">Kedalaman Rak</label>
							<input type="text" class="form-control number" id="kedalaman_rak" name="kedalaman_rak" value="<?= $grid->szDepth; ?>" placeholder="Input Kedalaman Rak">
						</div>
					</div>
					<div class="row">
						<div class="col-md-12 col-lg-12 mb-3">
							<label for="Kelurahan" class="form-label">Keterangan</label>
							<textarea class="form-control" name="desc" id="desc" placeholder="Input keterangan"></textarea>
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
		// Clear error messages saat input fokus
		$("#code, #name, #code_singkatan").on("focus input", function() {
			$(".err_" + $(this).attr("name")).html("");
		});

		// Input hanya huruf/angka max 3 karakter
		$('.karakter').on('input', function() {
			let sanitizedValue = $(this).val().replace(/[^a-zA-Z0-9]/g, '').toUpperCase();
			if (sanitizedValue.length > 3) {
				sanitizedValue = sanitizedValue.substring(0, 3);
			}
			$(this).val(sanitizedValue);
		});
		// Input hanya angka/koma
		$('.number').on('input', function() {
			let val = $(this).val().replace(/[^0-9,]/g, '');
			if (val.startsWith(',')) val = val.substring(1);
			let parts = val.split(',');
			if (parts.length > 2) val = parts[0] + ',' + parts.slice(1).join('');
			$(this).val(val);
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

		// Event generate parameter
		$("#cabang, #gudang, #zona, #code").on("change keyup", function() {
			concate();
		});

	});

	// Generate kombinasi kode
	function concate() {
		let cabang = $("#cabang").val();
		let gudang = $("#gudang").val();
		let zona = $("#zona").val();
		let code = $("#code").val();

		if (cabang && gudang && zona && code) {
			$("#parameter").val(gudang + "-" + zona + "-" + code);
		} else {
			$("#parameter").val('');
		}
	}

	// Ambil data gudang
	function getdatagudang() {
		let cabangId = $("#cabang").val();

		// reset gudang, zona, rak
		$("#gudang").html('<option value="">-- Pilih Gudang --</option>');
		$("#zona").html('<option value="">-- Pilih Zona Gudang --</option>');
		$("#code").val('');
		$("#parameter").val('');

		concate(); // kosongkan parameter

		if (cabangId != '') {
			$.ajax({
				url: '<?= base_url("master/C_Rak/getRakByCabang") ?>',
				type: 'POST',
				data: {
					cabang: cabangId
				},
				dataType: 'json',
				success: function(data) {
					if (data.hasil == 'true') {
						$.each(data.postdata, function(index, item) {
							$('#gudang').append('<option value="' + item.szId + '">' + item.szId + ' - ' + item.szName + '</option>');
						});
					}
				}
			});
		}
	}

	// Ambil data zona
	function getdatazona() {
		let gudang = $("#gudang").val();

		// reset zona dan rak
		$("#zona").html('<option value="">-- Pilih Zona Gudang --</option>');
		$("#code").val('');
		$("#parameter").val('');

		concate(); // kosongkan parameter

		if (gudang != '') {
			$.ajax({
				url: '<?= base_url("master/C_Rak/getZonaByGudang") ?>',
				type: 'POST',
				data: {
					gudang: gudang
				},
				dataType: 'json',
				success: function(data) {
					if (data.hasil == 'true') {
						$('#zona').html('<option value="">-- Pilih Zona Gudang --</option>');
						$.each(data.postdata, function(index, item) {
							$('#zona').append('<option value="' + item.szId + '">' + item.szId + ' - ' + item.szName + '</option>');
						});
					} else {
						$('#zona').html('<option value="">-- Zona Belum Tersedia --</option>');
					}
				}
			});
		}
	}
</script>
