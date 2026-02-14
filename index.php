<?php
// Mulai Sesi
session_start();
if (!isset($_SESSION["ses_username"]) || $_SESSION["ses_username"] == "") {
    header("Location: login.php");
    exit;
} else {
    $data_id = $_SESSION["ses_id"];
    $data_nama = $_SESSION["ses_nama"];
    $data_user = $_SESSION["ses_username"];
    $data_level = $_SESSION["ses_level"];
}

// Tentukan ROOT_PATH sekali di sini (folder perpustakaan/)
define('ROOT_PATH', __DIR__);

// KONEKSI DB
include "inc/koneksi.php";
?>

<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>SI PERPUSTAKAAN</title>
	<link rel="icon" href="dist/img/logo.png">
	<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
	<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
	<link rel="stylesheet" href="plugins/datatables/dataTables.bootstrap.css">
	<link rel="stylesheet" href="plugins/select2/select2.min.css">
	<link rel="stylesheet" href="dist/css/AdminLTE.min.css">
	<link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
	<link rel="stylesheet" href="assets/css/theme-customizer.css">
	<link rel="stylesheet" href="assets/css/sidebar-header-minimal.css">
	<link rel="stylesheet" href="assets/css/card-content-minimal.css">
	<link rel="stylesheet" href="assets/css/modern-ui-minimal.css">
	<link rel="stylesheet" href="assets/css/form-enhancement.css">
	<link rel="stylesheet" href="assets/css/dark-mode.css">
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
</head>

<body class="hold-transition skin-green sidebar-mini">
	<div class="wrapper">

		<header class="main-header">
			<a href="index.php" class="logo">
				<span class="logo-lg">
					<img src="dist/img/logo.png" width="37px">
					<b>E-Library</b>
				</span>
			</a>
			<nav class="navbar navbar-static-top">
				<a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
					<span class="sr-only">Toggle navigation</span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</a>

				<div class="navbar-custom-menu">
					<ul class="nav navbar-nav">
					<li><button class="theme-toggle-btn" id="themeToggleBtn" onclick="toggleTheme()" style="margin-right: 10px;"><i class="fa fa-moon-o"></i> Dark Mode</button></li>
						<li class="dropdown messages-menu">
							<a class="dropdown-toggle">
								<span>
									<b>Sistem Informasi Perpustakaan Berbasis Web</b>
								</span>
							</a>
						</li>
					</ul>
				</div>
			</nav>
		</header>

		<aside class="main-sidebar">
			<section class="sidebar">
				<div class="user-panel">
					<div class="pull-left image">
						<img src="dist/img/avatar.png" class="img-circle" alt="User Image">
					</div>
					<div class="pull-left info">
						<p><?php echo htmlspecialchars($data_nama); ?></p>
						<span class="label label-warning"><?php echo htmlspecialchars($data_level); ?></span>
					</div>
				</div>
				</br>
				<ul class="sidebar-menu">
					<li class="header">MAIN NAVIGATION</li>

					<?php if ($data_level == "Administrator"): ?>
						<li class="treeview">
							<a href="?page=admin">
								<i class="fa fa-dashboard"></i> <span>Dashboard</span>
							</a>
						</li>

						<li class="treeview">
							<a href="#">
								<i class="fa fa-folder"></i> <span>Kelola Data</span>
								<span class="pull-right-container">
									<i class="fa fa-angle-left pull-right"></i>
								</span>
							</a>
							<ul class="treeview-menu">
								<li><a href="?page=MyApp/data_buku"><i class="fa fa-book"></i> Data Buku</a></li>
								<li><a href="?page=MyApp/data_agt"><i class="fa fa-users"></i> Data Anggota</a></li>
							</ul>
						</li>

						<li class="treeview">
							<a href="?page=data_sirkul">
								<i class="fa fa-refresh"></i> <span>Sirkulasi</span>
							</a>
						</li>

						<li class="treeview">
							<a href="#">
								<i class="fa fa-book"></i> <span>Log Data</span>
								<span class="pull-right-container">
									<i class="fa fa-angle-left pull-right"></i>
								</span>
							</a>
							<ul class="treeview-menu">
								<li><a href="?page=log_pinjam"><i class="fa fa-arrow-circle-o-down"></i> Peminjaman</a></li>
								<li><a href="?page=log_kembali"><i class="fa fa-arrow-circle-o-up"></i> Pengembalian</a></li>
							</ul>
						</li>

						<li class="treeview">
							<a href="#">
								<i class="fa fa-print"></i> <span>Laporan</span>
								<span class="pull-right-container">
									<i class="fa fa-angle-left pull-right"></i>
								</span>
							</a>
							<ul class="treeview-menu">
								<li><a href="?page=laporan_sirkulasi"><i class="fa fa-file"></i> Laporan Sirkulasi</a></li>
							</ul>
						</li>

						<li class="header">SETTING</li>
						<li class="treeview">
							<a href="?page=MyApp/data_pengguna">
								<i class="fa fa-user"></i> <span>Pengguna Sistem</span>
							</a>
						</li>

					<?php elseif ($data_level == "Petugas"): ?>
						<li class="treeview">
							<a href="?page=petugas">
								<i class="fa fa-dashboard"></i> <span>Dashboard</span>
							</a>
						</li>

						<li class="treeview">
							<a href="#">
								<i class="fa fa-folder"></i> <span>Kelola Data</span>
								<span class="pull-right-container">
									<i class="fa fa-angle-left pull-right"></i>
								</span>
							</a>
							<ul class="treeview-menu">
								<li><a href="?page=MyApp/data_buku"><i class="fa fa-book"></i> Data Buku</a></li>
								<li><a href="?page=MyApp/data_agt"><i class="fa fa-users"></i> Data Anggota</a></li>
							</ul>
						</li>

						<li class="treeview">
							<a href="?page=data_sirkul">
								<i class="fa fa-refresh"></i> <span>Sirkulasi</span>
							</a>
						</li>

						<li class="treeview">
							<a href="#">
								<i class="fa fa-book"></i> <span>Log Data</span>
								<span class="pull-right-container">
									<i class="fa fa-angle-left pull-right"></i>
								</span>
							</a>
							<ul class="treeview-menu">
								<li><a href="?page=log_pinjam"><i class="fa fa-arrow-circle-o-down"></i> Peminjaman</a></li>
								<li><a href="?page=log_kembali"><i class="fa fa-arrow-circle-o-up"></i> Pengembalian</a></li>
							</ul>
						</li>

						<li class="treeview">
							<a href="#">
								<i class="fa fa-print"></i> <span>Laporan</span>
								<span class="pull-right-container">
									<i class="fa fa-angle-left pull-right"></i>
								</span>
							</a>
							<ul class="treeview-menu">
								<li><a href="?page=laporan_sirkulasi"><i class="fa fa-file"></i> Laporan Sirkulasi</a></li>
							</ul>
						</li>

						<li class="header">SETTING</li>
					<?php endif; ?>

					<li>
						<a href="logout.php" onclick="return confirm('Anda yakin keluar dari aplikasi?')">
							<i class="fa fa-sign-out"></i> <span>Logout</span>
						</a>
					</li>
				</ul>
			</section>
		</aside>

		<div class="content-wrapper">
			<section class="content">
				<?php
				if (isset($_GET['page']) && !empty($_GET['page'])) {
					$hal = trim($_GET['page']);
					$page_found = false;
					
					// Define all available pages
					$pages = array(
						// Home
						'admin' => 'home/admin.php',
						'petugas' => 'home/petugas.php',
						
						// Pengguna
						'MyApp/data_pengguna' => 'admin/pengguna/data_pengguna.php',
						'MyApp/add_pengguna' => 'admin/pengguna/add_pengguna.php',
						'MyApp/edit_pengguna' => 'admin/pengguna/edit_pengguna.php',
						'MyApp/del_pengguna' => 'admin/pengguna/del_pengguna.php',
						
						// Anggota
						'MyApp/data_agt' => 'admin/agt/data_agt.php',
						'MyApp/add_agt' => 'admin/agt/add_agt.php',
						'MyApp/edit_agt' => 'admin/agt/edit_agt.php',
						'MyApp/del_agt' => 'admin/agt/del_agt.php',
						'MyApp/print_agt' => 'admin/agt/print_agt.php',
						'MyApp/print_allagt' => 'admin/agt/print_allagt.php',
						
						// Buku
						'MyApp/data_buku' => 'admin/buku/data_buku.php',
						'MyApp/add_buku' => 'admin/buku/add_buku.php',
						'MyApp/edit_buku' => 'admin/buku/edit_buku.php',
						'MyApp/del_buku' => 'admin/buku/del_buku.php',
						
						// Sirkulasi
						'data_sirkul' => 'admin/sirkul/data_sirkul.php',
						'add_sirkul' => 'admin/sirkul/add_sirkul.php',
						'panjang' => 'admin/sirkul/panjang.php',
						'kembali' => 'admin/sirkul/kembali.php',
						
						// Log
						'log_pinjam' => 'admin/log/log_pinjam.php',
						'log_kembali' => 'admin/log/log_kembali.php',
						'MyApp/log_pinjam' => 'admin/log/log_pinjam.php',
						'MyApp/log_kembali' => 'admin/log/log_kembali.php',
						
						// Laporan
						'laporan_sirkulasi' => 'admin/laporan/laporan_sirkulasi.php',
						'MyApp/print_laporan' => 'admin/laporan/print_laporan.php',
					);
					
					if (array_key_exists($hal, $pages)) {
						$file_path = $pages[$hal];
						if (file_exists($file_path)) {
							include $file_path;
							$page_found = true;
						} else {
							echo "<div style='padding: 20px; text-align: center;'>";
							echo "<h3 style='color: #f44336;'>File tidak ditemukan</h3>";
							echo "<p>File: " . htmlspecialchars($file_path) . "</p>";
							echo "</div>";
						}
					}
					
					if (!$page_found && !isset($file_path)) {
						echo "<div style='padding: 20px; text-align: center;'>";
						echo "<h3 style='color: #f44336;'>Halaman tidak ditemukan!</h3>";
						echo "<p>Page: " . htmlspecialchars($hal) . "</p>";
						echo "</div>";
					}
				} else {
					if ($data_level == "Administrator") {
						include "home/admin.php";
					} elseif ($data_level == "Petugas") {
						include "home/petugas.php";
					}
				}
				?>
			</section>
		</div>

		<!-- jQuery & JS -->
		<script src="plugins/jQuery/jquery-2.2.3.min.js"></script>
		<script src="bootstrap/js/bootstrap.min.js"></script>
		<script src="plugins/select2/select2.full.min.js"></script>
		<script src="plugins/datatables/jquery.dataTables.min.js"></script>
		<script src="plugins/datatables/dataTables.bootstrap.min.js"></script>
		<script src="dist/js/app.min.js"></script>
		<script src="assets/js/modern-ui.js"></script>
		<script src="assets/js/dark-mode.js"></script>
		<script>
			$(function() {
				$("#example1").DataTable({ columnDefs: [{ "defaultContent": "-", "targets": "_all" }] });
				$('#example2').DataTable({ "paging": true, "lengthChange": false, "searching": false, "ordering": true, "info": true, "autoWidth": false });
				$(".select2").select2();
			});
		</script>
	</body>
</html>
