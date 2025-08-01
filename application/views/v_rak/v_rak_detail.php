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
							<select disabled name="cabang" id="cabang" class="form-control" onchange="getdatagudang()" required data-parsley-required="true">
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
							<select disabled name="gudang" id="gudang" class="form-control" onchange="getdatazona()" required data-parsley-required="true">
								<option value="<?= $grid->szWarehouseId; ?>"><?= $grid->szWarehouseId; ?> - <?= $grid->warehouseName; ?></option>
							</select>
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="zona" class="form-label">Zona Gudang <code>*</code> </label>
							<select disabled name="zona" id="zona" class="form-control" onchange="concate()" required data-parsley-required="true">
								<option value="<?= $grid->szZoneId; ?>"><?= $grid->szZoneId; ?> - <?= $grid->zoneName; ?></option>
							</select>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="code" class="form-label">Kode Rak <code>*</code> </label>
							<input disabled type="text" class="form-control karakter" id="code" name="code"
								placeholder="Input 3 karakter " onkeyup="concate()" value="<?= $grid->szId; ?>"
								data-parsley-length="[3,3]" data-parsley-required="true" required>
							<span class="text-danger err_code"></span>
						</div>

						<div class="col-md-4 col-lg-4 mb-3">
							<label for="name" class="form-label">Nama Rak <code>*</code> </label>
							<input disabled type="text" oninput="this.value = this.value.toUpperCase()" class="form-control "
								value="<?= $grid->szName; ?>"
								id="name" name="name" data-parsley-required="true" placeholder="Input Nama Rak">
							<span class="text-danger err_name"></span>
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="parameter" class="form-label">Kombinasi Kode Rak </label>
							<input disabled type="text" class="form-control" id="parameter" name="parameter" value="<?= $grid->szCombinationId; ?>" readonly>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="luas" class="form-label">Luas Area Rak</label>
							<input disabled type="text" class="form-control number" id="luas" name="luas" value="<?= $grid->szAreaSqM; ?>" placeholder="Input Luas Rak">
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="tinggi" class="form-label">Tinggi Rak</label>
							<input disabled type="text" class="form-control number" id="tinggi" name="tinggi" value="<?= $grid->szHeight; ?>" placeholder="Input Tinggi Rak">
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="lebar" class="form-label">Lebar Rak</label>
							<input disabled type="text" class="form-control number" id="lebar" name="lebar" value="<?= $grid->szWidth; ?>" placeholder="Input Lebar Rak">
						</div>
					</div>
					<div class="row">

						<div class="col-md-3 col-lg-3 mb-3">
							<label for="kap_vol" class="form-label">Kapasitas volume</label>
							<input disabled type="text" class="form-control number" id="kap_vol" name="kap_vol" value="<?= $grid->szCapacityVol; ?>" placeholder="Input kapasitas Volume">
						</div>
						<div class="col-md-3 col-lg-3 mb-3">
							<label for="kap_kg" class="form-label">Kapasitas Kilogram</label>
							<input disabled type="text" class="form-control number" id="kap_kg" name="kap_kg" value="<?= $grid->szCapacityKg; ?>" placeholder="Input kapasitas Kg">
						</div>
						<div class="col-md-3 col-lg-3 mb-3">
							<label for="kap_laci" class="form-label">kapasitas Laci</label>
							<input disabled type="text" class="form-control number" id="kap_laci" name="kap_laci" value="<?= $grid->szCapacityRow; ?>" placeholder="Input kapasitas Laci">
						</div>
						<div class="col-md-3 col-lg-3 mb-3">
							<label for="kedalaman_rak" class="form-label">Kedalaman Rak</label>
							<input disabled type="text" class="form-control number" id="kedalaman_rak" name="kedalaman_rak" value="<?= $grid->szDepth; ?>" placeholder="Input Kedalaman Rak">
						</div>
					</div>
					<div class="row">
						<div class="col-md-12 col-lg-12 mb-3">
							<label for="Kelurahan" class="form-label">Keterangan</label>
							<textarea disabled class="form-control" name="desc" id="desc" placeholder="Input keterangan"></textarea>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
