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
						<div class="col-md-6 col-lg-6 mb-3">
							<label for="name" class="form-label">Nama Counter</label>
							<input type="text" oninput="this.value = this.value.toUpperCase()" class="form-control "
								id="name" name="name" data-parsley-required="true" placeholder="Input Nama Counter" value="<?= $grid->szName; ?>">
						</div>
						<div class="col-md-6 col-lg-6 mb-3">
							<label for="lastcounter" class="form-label">Counter</label>
							<input type="text" class="form-control" id="lastcounter" value="<?= $grid->intLastCounter; ?>" name="lastcounter" readonly>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="code" class="form-label">Kode Counter</label>
							<input type="text" class="form-control karakter" id="code" name="code"
								placeholder="Input counter tanpa spasi dan karakter" onkeyup="concate()"
								data-parsley-required="true" required value="<?= substr($grid->szId, 0, 3); ?>">
							<span class="text-danger err_code"></span>

						</div>

						<div class="col-md-4 col-lg-4 mb-3">
							<label for="code" class="form-label">Cabang</label>
							<select name="cabang" id="cabang" class="form-control" onchange="concate()">
								<?php foreach ($cabang as $row) { ?>
									<option value="<?= $row->szId; ?>" <?= substr($grid->szId, 3) == $row->szId ? 'selected' : ''; ?>>
										<?= $row->szId; ?> - <?= $row->szName; ?>
									</option>
								<?php } ?>
							</select>
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="parameter" class="form-label">Parameter Counter</label>
							<input type="text" class="form-control" id="parameter" name="parameter" value="<?= $grid->szId; ?>" readonly>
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
			sanitizedValue = $(this).val().replace(/[^a-zA-Z]/g, '').toUpperCase();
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

	function concate() {
		let code = $("#code").val();
		let cabang = $("#cabang").val();
		var concate = code + cabang;
		$("#parameter").val(concate);
	}
</script>
