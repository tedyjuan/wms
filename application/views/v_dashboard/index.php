<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<meta name="description" content="aplikasi dagang">
	<meta name="author" content="tedyzhu@gmail.com">
	<title>Dashboard</title>
	<link href="<?= base_url('Public/assets/images/favicon.png') ?>" rel="shortcut icon" />
	<link href="<?= base_url('Public/assets/vendors/core/core.css') ?>" rel="stylesheet">
	<link href="<?= base_url('Public/assets/css/demo1/style.min.css') ?>" rel="stylesheet">

	<!-- inject:css -->
	<link rel="stylesheet" href="<?= base_url('Public/assets/fonts/feather-font/css/iconfont.css') ?> ">
	<link href="<?= base_url('Public/assets/vendors/font-awesome-6-pro/css/all.min.css') ?>" rel="stylesheet">
	<link href="<?= base_url('Public/assets/vendors/datatables.net-bs5/dataTables.bootstrap5.css') ?>"
		rel="stylesheet">
	<link rel="stylesheet" href="<?= base_url('Public/assets/vendors/sweetalert2/sweetalert2.min.css') ?>">
	<link rel="stylesheet" href="<?= base_url('Public/assets/vendors/select2/select2.min.css') ?>">

	<link rel="stylesheet" href="<?= base_url('Public/assets/vendors/flag-icon-css/css/flag-icon.min.css') ?>">
	<link rel="stylesheet" href="<?= base_url('Public/assets/custom/loader.css') ?>">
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

	<script src="<?= base_url('Public/assets/vendors/core/core.js') ?>"></script>
	<script src="<?= base_url('Public/assets/js/template.js') ?>"></script>
	<script src="<?= base_url('Public/assets/js/dashboard-light.js') ?>"></script>
	<script src="<?= base_url('Public/assets/vendors/jquery-masking/jquery-masking.min.js') ?>"></script>


</head>

<body class="sidebar-light">
	<div class="loader-overlay">
		<div class="loader"></div>
	</div>
	<div class="main-wrapper">
		<!-- Sidebar -->
		<nav class="sidebar">
			<div class="sidebar-header">
				<a href="javascript:;" class="sidebar-brand">
					Noble<span>UI</span>
				</a>
				<div class="sidebar-toggler not-active">
					<span></span>
					<span></span>
					<span></span>
				</div>
			</div>
			<div class="sidebar-body">
				<ul class="nav">
					<li class="nav-item nav-category">Main</li>
					<li class="nav-item active">
						<a href="<?= base_url(); ?>" class="nav-link">
							<i class="link-icon fa-regular fa-home"></i>
							<span class="link-title">Dashboard</span>
						</a>
					</li>
					<li class="nav-item nav-category">Master Data</li>
					<li class="nav-item" id="nav_cabang">
						<a href="javascript:;" onclick="tocontroller('master/C_cabang', 'nav_cabang', '')" class="nav-link">
							<i class="link-icon fa-regular fa-code-branch"></i>
							<span class="link-title">Cabang</span>
						</a>
					</li>
					<li class="nav-item" id="nav_counter">
						<a href="javascript:;" onclick="tocontroller('master/C_counter', 'nav_counter', '')" class="nav-link">
							<i class="link-icon fa-regular fa-barcode-read"></i>
							<span class="link-title">Counter</span>
						</a>
					</li>

					<li class="nav-item" id="nav_gudang">
						<a href="javascript:;" onclick="tocontroller('master/C_gudang', 'nav_gudang', '')" class="nav-link">
							<i class="link-icon fa-regular fa-warehouse"></i>
							<span class="link-title">Gudang</span>
						</a>
					</li>

					<li class="nav-item" id="nav_zona">
						<a href="javascript:;" onclick="tocontroller('master/C_zona', 'nav_zona', '')" class="nav-link">
							<i class="link-icon  fa-regular fa-road"></i>
							<span class="link-title">Zona</span>
						</a>
					</li>
					<li class="nav-item" id="nav_rak">
						<a href="javascript:;" onclick="tocontroller('master/C_rak', 'nav_rak', '')" class="nav-link">
							<i class="link-icon fa-regular fa-shelves"></i>
							<span class="link-title">Rak</span>
						</a>
					</li>
					<li class="nav-item" id="nav_slot">
						<a href="javascript:;" onclick="tocontroller('master/C_slot', 'nav_slot', '')" class="nav-link">
							<i class="link-icon fa-solid fa-network-wired"></i>
							<span class="link-title">Slot Rak</span>
						</a>
					</li>
					<li class="nav-item nav_barang">
						<a class="nav-link data_header" data-bs-toggle="collapse" href="#nav_barang" role="button" aria-expanded="false" aria-controls="nav_barang">
							<i class="link-icon fa-regular fa-box-open-full"></i>
							<span class="link-title">Master Barang</span>
							<i class="link-arrow iconarrow " data-feather="chevron-down"></i>
						</a>
						<div class="collapse nav_submenu" id="nav_barang">
							<ul class="nav sub-menu">
								<li class="nav-item">
									<a href="javascript:;" id="sub_produk" onclick="tocontroller('produk/C_produk', 'nav_barang', 'sub_produk')" class="nav-link submenu">Produk</a>
								</li>
								<li class="nav-item">
									<a href="javascript:;" id="sub_kategori" onclick="tocontroller('produk/C_kategori', 'nav_barang', 'sub_kategori')" class="nav-link submenu">Kategori</a>
								</li>
								<li class="nav-item">
									<a href="javascript:;" id="sub_uom" onclick="tocontroller('produk/C_uom', 'nav_barang', 'sub_uom')" class="nav-link submenu">Uom</a>
								</li>
							</ul>
						</div>
					</li>
					<li class="nav-item" id="nav_supplier">
						<a href="javascript:;" onclick="tocontroller('master/C_supplier', 'nav_supplier', '')" class="nav-link">
							<i class="link-icon fa-solid fa-people-carry-box"></i>
							<span class="link-title">Supplier</span>
						</a>
					</li>
					<li class="nav-item" id="nav_pelanggan">
						<a href="javascript:;" onclick="tocontroller('master/C_pelanggan', 'nav_pelanggan', '')" class="nav-link">
							<i class="link-icon fa-regular fa-users"></i>
							<span class="link-title">Pelanggan</span>
						</a>
					</li>
					<li class="nav-item nav-category">Master Stok</li>
					<li class="nav-item">
						<a class="nav-link data_header" data-bs-toggle="collapse" href="#nav_stok" role="button" aria-expanded="false"
							aria-controls="nav_stok">
							<i class="link-icon fa-regular fa-database"></i>
							<span class="link-title">Manajemen Stok</span>
							<i class="link-arrow iconarrow" data-feather="chevron-down"></i>
						</a>
						<div class="collapse nav_submenu" id="nav_stok">
							<ul class="nav sub-menu">
								<li class="nav-item">
									<a href="javascript:;" id="sub_barang_in" onclick="tocontroller('Slot', 'nav_stok', 'sub_barang_in')" class="nav-link submenu">Penerimaan Barang</a>
								</li>
								<li class="nav-item">
									<a href="javascript:;" id="sub_barang_out" onclick="tocontroller('Slot', 'nav_stok', 'sub_barang_out')" class="nav-link submenu">Pengeluaran Barang</a>
								</li>
								<li class="nav-item">
									<a href="javascript:;" id="sub_barang_mutasi" onclick="tocontroller('Slot', 'nav_stok', 'sub_barang_mutasi')" class="nav-link submenu">Mutasi Barang</a>
								</li>
								<li class="nav-item">
									<a href="javascript:;" id="sub_audit" onclick="tocontroller('Slot', 'nav_stok', 'sub_audit')" class="nav-link submenu">Audit Stok</a>
								</li>
							</ul>
						</div>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-bs-toggle="collapse" href="#traking" role="button" aria-expanded="false"
							aria-controls="traking">
							<i class="link-icon fa-regular fa-database"></i>
							<span class="link-title">Tracking </span>
							<i class="link-arrow" data-feather="chevron-down"></i>
						</a>
						<div class="collapse" id="traking">
							<ul class="nav sub-menu">
								<li class="nav-item">
									<a href="javascript:;" class="nav-link">Barang</a>
								</li>
								<li class="nav-item">
									<a href="javascript:;" class="nav-link">Rak</a>
								</li>
								<li class="nav-item">
									<a href="javascript:;" class="nav-link">Histori Pergerakan</a>
								</li>
							</ul>
						</div>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-bs-toggle="collapse" href="#laporan" role="button" aria-expanded="false"
							aria-controls="laporan">
							<i class="link-icon fa-regular fa-database"></i>
							<span class="link-title">Laporan </span>
							<i class="link-arrow" data-feather="chevron-down"></i>
						</a>
						<div class="collapse" id="laporan">
							<ul class="nav sub-menu">
								<li class="nav-item">
									<a href="javascript:;" class="nav-link">Laporan Stok</a>
								</li>
								<li class="nav-item">
									<a href="javascript:;" class="nav-link">Laporan Barang Masuk</a>
								</li>
								<li class="nav-item">
									<a href="javascript:;" class="nav-link">Laporan Barang Keluar</a>
								</li>
								<li class="nav-item">
									<a href="javascript:;" class="nav-link">Laporan Rak</a>
								</li>
							</ul>
						</div>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-bs-toggle="collapse" href="#config" role="button" aria-expanded="false"
							aria-controls="config">
							<i class="link-icon fa-regular fa-database"></i>
							<span class="link-title">Pengaturan </span>
							<i class="link-arrow" data-feather="chevron-down"></i>
						</a>
						<div class="collapse" id="config">
							<ul class="nav sub-menu">
								<li class="nav-item">
									<a href="javascript:;" class="nav-link">Manajemen Pengguna</a>
								</li>
								<li class="nav-item">
									<a href="javascript:;" class="nav-link">Pengaturan Sistem</a>
								</li>
							</ul>
						</div>
					</li>
				</ul>
			</div>
		</nav>
		<div class="page-wrapper">
			<!-- NAVABAR  -->
			<nav class="navbar">
				<a href="javascript:;" class="sidebar-toggler">
					<i data-feather="menu"></i>
				</a>
				<div class="navbar-content">
					<form class="search-form">
						<div class="input-group">
							<div class="input-group-text">
								<i data-feather="search"></i>
							</div>
							<input type="text" class="form-control" id="navbarForm" placeholder="Search here...">
						</div>
					</form>
					<ul class="navbar-nav">
						<li class="nav-item dropdown">
							<a class="nav-link dropdown-toggle" href="javascript:;" id="languageDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								<i class="flag-icon flag-icon-mc mt-1" title="mc"></i> <span class="ms-1 me-1 d-none d-md-inline-block">Indonesia</span>
							</a>
							<div class="dropdown-menu" aria-labelledby="languageDropdown">
								<a href="javascript:;" class="dropdown-item py-2"><i class="flag-icon flag-icon-mc" title="fr" id="fr"></i> <span class="ms-1"> Indonesia </span></a>
								<a href="javascript:;" class="dropdown-item py-2"><i class="flag-icon flag-icon-us" title="us" id="us"></i> <span class="ms-1"> English </span></a>
							</div>
						</li>
						<li class="nav-item dropdown">
							<a class="nav-link dropdown-toggle" href="javascript:;" id="profileDropdown" role="button"
								data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								<img class="wd-30 ht-30 rounded-circle"
									src="<?= base_url('Public/assets/images/faces/face1.jpg') ?> " alt="profile">
							</a>
							<div class="dropdown-menu p-0" aria-labelledby="profileDropdown">
								<div class="d-flex flex-column align-items-center border-bottom px-5 py-3">
									<div class="mb-3">
										<img class="wd-80 ht-80 rounded-circle"
											src="<?= base_url('Public/assets/images/faces/face1.jpg') ?> " alt="">
									</div>
									<div class="text-center">
										<p class="tx-16 fw-bolder"> Nama</p>
										<p class="tx-12 text-muted"> Email</p>
									</div>
								</div>
								<ul class="list-unstyled p-1">
									<li class="dropdown-item py-2">
										<a href="javascript:;" class="text-body ms-0">
											<i class="fa-regular fa-user"></i>
											<span> Profile</span>
										</a>
									</li>
									<li class="dropdown-item py-2" onclick="window.location.href='<?= base_url('Login/logout'); ?>'">
										<a href="javascript:;" class="text-body ms-0">
											<i class="fa-regular fa-right-from-bracket"></i>
											<span>Log Out</span>
										</a>
									</li>
								</ul>
							</div>
						</li>
					</ul>
				</div>
			</nav>
			<div class="page-content">
				<div id="contentdata"></div>
			</div>
			<footer
				class="footer d-flex flex-column flex-md-row align-items-center justify-content-between border-top small px-4 py-3">
				<p class="text-muted mb-md-0 mb-1">Copyright ©<?= date('Y') ?> Teddy Juanda</p>
				<p class="text-muted">Tedyzhu@gmail.com
					<i class="fa fa-heart text-primary"></i>
				</p>
			</footer>
		</div>
	</div>

	<!-- JS -->
	<script src="<?= base_url('Public/assets/vendors/datatables.net/jquery.dataTables.js') ?>"></script>
	<script src="<?= base_url('Public/assets/vendors/datatables.net-bs5/dataTables.bootstrap5.js') ?>"></script>
	<script src="<?= base_url('Public/assets/vendors/sweetalert2/sweetalert2.min.js') ?>"></script>
	<script src="<?= base_url('Public/assets/vendors/parsleyjs/parsley.min.js') ?>"></script>
	<script src="<?= base_url('Public/assets/vendors/parsleyjs/id.js') ?>"></script>
	<script src="<?= base_url('Public/assets/vendors/feather-icons/feather.min.js') ?>"></script>
	<script src="<?= base_url('Public/assets/vendors/select2/select2.min.js') ?>"></script>
	<script src="<?= base_url('Public/assets/custom/loadpages.js') ?>"></script>
	<script>
		const BASE_URL = "<?= base_url(); ?>";
		<?php if (isset($url_hapus) && !empty($url_hapus)): ?>
			var URL_HAPUS = "<?= $url_hapus; ?>";
		<?php endif; ?>
	</script>

</body>

</html>
