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
							<input disabled type="text" class="form-control karakter" id="code" name="code"
								value="<?= substr($grid->szId, 0, 3); ?>"
								placeholder="Input Zona tanpa spasi dan karakter" onkeyup="concate()"
								data-parsley-length="[3,3]" data-parsley-required="true" required>
							<span class="text-danger err_code"></span>

						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="code" class="form-label">Cabang <code>*</code> </label>
							<select disabled name="cabang" id="cabang" class="form-control" onchange="getdatagudang()" required data-parsley-required="true">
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
							<select disabled name="gudang" id="gudang" class="form-control" required data-parsley-required="true" onchange="concate()">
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
							<input disabled type="text" oninput="this.value = this.value.toUpperCase()" class="form-control "
								value="<?= $grid->szName; ?>"
								id="name" name="name" data-parsley-required="true" placeholder="Input Nama Zona">
							<span class="text-danger err_name"></span>
						</div>
						<div class="col-md-6 col-lg-6 mb-3">
							<label for="parameter" class="form-label">Kombinasi Kode<code>*</code> </label>
							<input disabled type="text" class="form-control" id="parameter" name="parameter" value="<?= $grid->szCombinationId; ?>" readonly>
							<span class="text-danger errparameter"></span>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6 col-lg-6 mb-3">
							<label for="luas" class="form-label">Luas/m2</label>
							<input disabled type="text" class="form-control number" id="luas" name="luas" value="<?= $grid->szAreaSqM; ?>" placeholder="Input Luas gudang">
						</div>
						<div class="col-md-6 col-lg-6 mb-3">
							<label for="kapasitas" class="form-label">Kapasitas/Kg</label>
							<input disabled type="text" class="form-control number" id="kapasitas" value="<?= $grid->szCapacityKg; ?>" name="kapasitas" placeholder="Input Kapasitas gudang">
						</div>
					</div>
					<div class="row">
						<div class="col-md-12 col-lg-12 mb-3">
							<label for="Kelurahan" class="form-label">Keterangan</label>
							<textarea disabled class="form-control" name="desc" id="desc" placeholder="Input keterangan"><?= $grid->szDescription; ?></textarea>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
