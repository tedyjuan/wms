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
							<input type="text"  class="form-control" value="<?= $grid->szName; ?>" readonly>
						</div>
						<div class="col-md-6 col-lg-6 mb-3">
							<label for="lastcounter" class="form-label">Counter</label>
							<input type="text" class="form-control" value="<?= $grid->intLastCounter; ?>" readonly>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="code" class="form-label">Kode Counter</label>
							<input type="text" class="form-control" value="<?= substr($grid->szId, 0, 3); ?>" readonly>
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="code" class="form-label">Cabang</label>
							<select class="form-control" disabled>
								<?php foreach ($cabang as $row) { ?>
									<option value="<?= $row->szId; ?>" <?= substr($grid->szId, 3) == $row->szId ? 'selected' : ''; ?>>
										<?= $row->szId; ?> - <?= $row->szName; ?>
									</option>
								<?php } ?>
							</select>
						</div>
						<div class="col-md-4 col-lg-4 mb-3">
							<label for="parameter" class="form-label">Parameter Counter</label>
							<input type="text" class="form-control" value="<?= $grid->szId; ?>" readonly>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12 col-lg-12 mb-3">
							<label for="Kelurahan" class="form-label">Keterangan</label>
							<textarea class="form-control" readonly><?= $grid->szDescription; ?></textarea>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
