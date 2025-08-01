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
					<div class="row">
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="code" class="form-label">Kode Cabang</label>
							<input type="text" class="form-control" id="code" name="code" value="<?= $grid->szId; ?>" readonly>
							<span class="text-danger err_code"></span>
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="code_singkatan" class="form-label">Kode Singkatan</label>
							<input type="text" class="form-control karakter" id="code_singkatan" value="<?= $grid->szAbbreviation; ?>" readonly>
							<span class="text-danger err_code_singkatan"></span>

						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="npwp" class="form-label">NPWP</label>
							<input type="text" class="form-control" id="npwp" value="<?= $grid->szTaxEntityId; ?>" name="npwp" readonly>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="name" class="form-label">Nama Cabang</label>
							<input type="text" class="form-control" id="name" name="name" value="<?= $grid->szName; ?>" readonly>
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="Perusahaan" class="form-label">Perusahaan</label>
							<input type="text" class="form-control" id="Perusahaan" name="Perusahaan" value="<?= $grid->szCompanyId; ?>" readonly>
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="Provinsi" class="form-label">Provinsi</label>
							<input type="text" class="form-control" id="Provinsi" name="Provinsi" value="<?= $grid->szProvince; ?>" readonly>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="Kota" class="form-label">Kota</label>
							<input type="text" class="form-control" id="Kota" name="Kota" value="<?= $grid->szCity; ?>" readonly>
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="Kecamatan" class="form-label">Kecamatan</label>
							<input type="text" class="form-control" id="Kecamatan" name="Kecamatan" value="<?= $grid->szDistrict; ?>" readonly>
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="Kelurahan" class="form-label">Kelurahan</label>
							<input type="text" class="form-control" id="Kelurahan" name="Kelurahan" value="<?= $grid->szSubDistrict; ?>" readonly>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12 col-lg-12 mb-3">
							<label for="Kelurahan" class="form-label">Keterangan</label>
							<textarea class="form-control" name="desc" id="desc" readonly><?= $grid->szDescription; ?></textarea>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
