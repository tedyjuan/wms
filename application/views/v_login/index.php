<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<meta name="description" content="aplikasi toko online">
	<meta name="author" content="Teddyjuanda">
	<title>Login - Dagang</title>
	<link rel="shortcut icon" href="<?= base_url('Public/assets/images/favicon.png') ?>" />
	<link rel="stylesheet" href="<?= base_url('Public/assets/vendors/core/core.css') ?>">
	<link rel="stylesheet" href="<?= base_url('Public/assets/vendors/flag-icon-css/css/flag-icon.min.css') ?>">
	<link rel="stylesheet" href="<?= base_url('Public/assets/css/demo1/style.min.css') ?>">
	<link rel="stylesheet" href="<?= base_url('Public/assets/vendors/font-awesome-6-pro/css/all.min.css') ?>">
	<link rel="stylesheet" href="<?= base_url('Public/assets/vendors/sweetalert2/sweetalert2.min.css') ?>">
	<style>
		.select2-container .select2-selection--single {
			height: 2.7em !important;
		}

		ul.parsley-errors-list.filled {
			margin-bottom: -0.4rem;
			color: red;
		}

		.select2-container--default .select2-selection--single .select2-selection__rendered {
			line-height: 21px;
		}
	</style>
</head>

<body class="sidebar-dark">
	<div class="bubble-container"></div>
	<div class="main-wrapper">
		<div class="page-wrapper full-page">
			<div class="page-content d-flex align-items-center justify-content-center">
				<div class="row w-100 auth-page mx-0">
					<div class="col-md-5 col-xl-5 mx-auto">
						<div class="card">
							<div class="row">
								<div class="col-md-11 ps-md-5">
									<div class="auth-form-wrapper px-3 py-5">
										<a href="#" class="noble-ui-logo d-block mb-2">Noble<span>UI</span></a>
										<h5 class="text-muted fw-normal mb-4">Welcome back! Log in to your account.</h5>
										<form class="forms-sample" name="forms_login" id="forms_login"
											data-parsley-validate="" method="POST">
											<?= add_csrf() ?>

											<div class="mb-3">
												<label for="username" class="form-label">Username</label>
												<input data-parsley-required="true" required=""
													type="text" class="form-control" id="username" name="username" placeholder="Username">
												<span id="err_username" class="text-danger err_username"></span>
											</div>
											<div class="mb-3">
												<label for="userPassword" class="form-label">Password</label>
												<input data-parsley-required="true" required="" type="password"
													class="form-control" id="userPassword" name="userPassword" autocomplete="current-password" placeholder="Password">
												<span id="err_userPassword" class="text-danger err_userPassword"></span>
											</div>
											<div class="form-check mb-3">
												<input type="checkbox" class="form-check-input" id="authCheck">
												<label class="form-check-label" for="authCheck">
													Remember me
												</label>
											</div>
											<div>
												<button type="button" id="btnsubmit" onclick="login()"
													class="btn btn-primary mb-md-0 mb-2 me-2 text-white">
													<i class="fa-thin fa-shuttle-space"></i> Login</button>
											</div>
										</form>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script src="<?= base_url('Public/assets/vendors/core/core.js') ?>"></script>
	<script src="<?= base_url('Public/assets/vendors/feather-icons/feather.min.js') ?>"></script>
	<script src="<?= base_url('Public/assets/js/template.js') ?>"></script>
	<script src="<?= base_url('Public/assets/vendors/parsleyjs/parsley.min.js') ?>"></script>
	<script src="<?= base_url('Public/assets/vendors/parsleyjs/id.js') ?>"></script>
	<script src="<?= base_url('Public/assets/vendors/sweetalert2/sweetalert2.min.js') ?>"></script>


	<script>
		function login() {
			$("#forms_login").parsley().validate();
			if ($("#forms_login").parsley().isValid()) {
				$("#btnsubmit").prop("disabled", true);
				var form = $("form[name=forms_login]");
				$.ajax({
					type: 'POST',
					url: '<?= base_url('Login/validasi_auth') ?>',
					dataType: 'JSON',
					data: form.serialize(),
					success: function(data) {
						if (data.hasil == 'true') {
							Swal.fire({
								icon: 'success',
								title: data.pesan,
								showConfirmButton: false,
								timer: 1200
							});
							setInterval(function() {
								window.location.href = "<?= base_url('Dashboard') ?>";
							}, 2000);
						} else {
							$("#btnsubmit").prop("disabled", false);
							$(".err_username").html(data.err_username);
							$(".err_userPassword").html(data.err_userPassword);
						}
					},
				});
			}

		}
		$("#username, #userPassword").on("focus input", function() {
			$(".err_" + $(this).attr("name")).html("");
		});
	</script>

</body>

</html>
