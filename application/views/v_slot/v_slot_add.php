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
					<div class="row">
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="code" class="form-label">Kode Slot <code>*</code> </label>
							<input type="text" class="form-control karakter" id="code" name="code"
								placeholder="Input 3 karakter " onkeyup="concate()"
								data-parsley-length="[3,3]" data-parsley-required="true" required>
							<span class="text-danger err_code"></span>
						</div>

						<div class="col-md-4 col-lg-4 mb-3">
							<label for="name" class="form-label">Nama Slot <code>*</code> </label>
							<input type="text" oninput="this.value = this.value.toUpperCase()" class="form-control "
								id="name" name="name" data-parsley-required="true" placeholder="Input Nama Rak">
							<span class="text-danger err_name"></span>
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="parameter" class="form-label">Kombinasi Kode Slot </label>
							<input type="text" class="form-control" id="parameter" name="parameter" readonly>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="luas" class="form-label">Luas Area Slot</label>
							<input type="text" class="form-control number" id="luas" name="luas" placeholder="Input Luas Rak">
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="tinggi" class="form-label">Tinggi Slot</label>
							<input type="text" class="form-control number" id="tinggi" name="tinggi" placeholder="Input Tinggi Rak">
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="lebar" class="form-label">Lebar Slot</label>
							<input type="text" class="form-control number" id="lebar" name="lebar" placeholder="Input Lebar Rak">
						</div>
					</div>
					<div class="row">
						<div class="col-md-3 col-lg-3 mb-3">
							<label for="kap_vol" class="form-label">Kapasitas volume</label>
							<input type="text" class="form-control number" id="kap_vol" name="kap_vol" placeholder="Input kapasitas Volume">
						</div>
						<div class="col-md-3 col-lg-3 mb-3">
							<label for="kap_kg" class="form-label">Kapasitas Kilogram</label>
							<input type="text" class="form-control number" id="kap_kg" name="kap_kg" placeholder="Input kapasitas Kg">
						</div>
						<div class="col-md-3 col-lg-3 mb-3">
							<label for="kap_laci" class="form-label">kapasitas Laci</label>
							<input type="text" class="form-control number" id="kap_laci" name="kap_laci" placeholder="Input kapasitas Laci">
						</div>
						<div class="col-md-3 col-lg-3 mb-3">
							<label for="kedalaman_rak" class="form-label">Kedalaman Slot</label>
							<input type="text" class="form-control number" id="kedalaman_rak" name="kedalaman_rak" placeholder="Input Kedalaman Rak">
						</div>
					</div>
					<div class="row">
						<div class="col-md-3 col-lg-3 mb-3">
							<label for="code" class="form-label">Cabang <code>*</code> </label>
							<select name="cabang" id="cabang" class="form-control" onchange="getdatagudang()" required data-parsley-required="true">
								<option value="">-- Pilih Cabang --</option>
								<?php foreach ($cabang as $row) : ?>
									<option value="<?= $row->szId; ?>"> <?= $row->szId; ?> - <?= $row->szName; ?> </option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-3 col-lg-3 mb-3">
							<label for="gudang" class="form-label">Gudang <code>*</code> </label>
							<select name="gudang" id="gudang" class="form-control" onchange="getdatazona()" required data-parsley-required="true">
								<option value="">-- Pilih Gudang --</option>
							</select>
						</div>
						<div class="col-md-3 col-lg-3 mb-3">
							<label for="zona" class="form-label">Zona Gudang <code>*</code> </label>
							<select name="zona" id="zona" class="form-control" onchange="getdataRak()" required data-parsley-required="true">
								<option value="">-- Pilih Zona Gudang --</option>
							</select>
						</div>
						<div class="col-md-3 col-lg-3 mb-3">
							<label for="rak" class="form-label">Rak Gudang <code>*</code> </label>
							<select name="rak" id="rak" class="form-control" required onchange="concate()" data-parsley-required="true">
								<option value="">-- Pilih Rak Gudang --</option>
							</select>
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
			let val = $(this).val();
			val = val.replace(/[^0-9,]/g, '');
			if (val.startsWith(',')) {
				val = val.substring(1);
			}
			let parts = val.split(',');
			if (parts.length > 2) {
				val = parts[0] + ',' + parts.slice(1).join('');
			}
			$(this).val(val);
		});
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

	function concate() {
		// let code = $("#code").val();
		// let gudang = $("#gudang").val();
		// let zona = $("#zona").val();
		// if (zona == '') {
		// 	$("#parameter").val('');
		// } else {
		// 	var concate = gudang + '-' + zona + '-' + code;
		// 	$("#parameter").val(concate);
		// }
	}

	function getdatagudang() {
		let cabangId = $("#cabang").val();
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
						$('#gudang').html('<option value="">-- Pilih Gudang --</option>');
						$.each(data.postdata, function(index, item) {
							$('#gudang').append('<option value="' + item.szId + '">' + item.szId + ' - ' + item.szName + '</option>');
						});
					} else {
						$('#gudang').html('<option value="">-- Pilih Gudang --</option>');
					}
				}
			});
		} else {
			$('#gudang').html('<option value="">-- Pilih Gudang --</option>');
		}
	}

	function getdatazona() {
		let gudang = $("#gudang").val();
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
		} else {
			$('#zona').html('<option value="">-- Pilih Zona Gudang --</option>');
		}
	}

	function getdataRak() {
		let cabang = $("#cabang").val();
		let gudang = $("#gudang").val();
		let zona = $("#zona").val();
		if (zona != '') {
			$.ajax({
				url: '<?= base_url("master/C_slot/getZonaByGudang") ?>',
				type: 'POST',
				data: {
					cabang: cabang,
					gudang: gudang,
					zona: zona
				},
				dataType: 'json',
				success: function(data) {
					console.log(data);

					if (data.hasil == "true") {
						$('#rak').html('<option value="">-- Pilih Slot Rak --</option>');
						$.each(data.postdata, function(index, item) {
							$('#rak').append('<option value="' + item.szId + '">' + item.szId + ' - ' + item.szName + '</option>');
						});
					} else {
						$('#rak').html('<option value="">-- Slot Rak Belum Tersedia --</option>');
					}
				}
			});
		} else {
			$('#rak').html('<option value="">-- Pilih  Slot Rak  --</option>');
		}
	}
</script>
   