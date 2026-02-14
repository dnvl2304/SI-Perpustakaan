<?php
session_start();
include "inc/koneksi.php";

$error_msg = "";
$success_msg = "";

// Proses register
if (isset($_POST['btnRegister'])) {
	$nama_pengguna = trim($_POST['nama_pengguna']);
	$username = trim($_POST['username']);
	$password = trim($_POST['password']);
	$password_confirm = trim($_POST['password_confirm']);
	$level = "Petugas"; // Default level untuk user baru

	// Validasi input
	if (empty($nama_pengguna) || empty($username) || empty($password) || empty($password_confirm)) {
		$error_msg = "Semua field harus diisi";
	} elseif (strlen($password) < 6) {
		$error_msg = "Password minimal 6 karakter";
	} elseif ($password !== $password_confirm) {
		$error_msg = "Password dan konfirmasi password tidak cocok";
	} else {
		// Cek apakah username sudah terdaftar
		$check_username = "SELECT username FROM tb_pengguna WHERE username='$username'";
		$result_check = mysqli_query($koneksi, $check_username);
		
		if (mysqli_num_rows($result_check) > 0) {
			$error_msg = "Username sudah terdaftar, gunakan username lain";
		} else {
			// Hash password dengan MD5
			$password_hashed = md5($password);
			
			// Insert ke database
			$insert_query = "INSERT INTO tb_pengguna (nama_pengguna, username, password, level, foto) 
							VALUES ('$nama_pengguna', '$username', '$password_hashed', '$level', '')";
			
			if (mysqli_query($koneksi, $insert_query)) {
				$success_msg = "Registrasi berhasil! Silakan login dengan username dan password Anda.";
				// Clear form
				$nama_pengguna = "";
				$username = "";
				$password = "";
				$password_confirm = "";
			} else {
				$error_msg = "Gagal melakukan registrasi: " . mysqli_error($koneksi);
			}
		}
	}
}
?>

<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
	<title>Register | SI Perpustakaan</title>
	<link rel="icon" href="dist/img/logo.png">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
	
	<style>
		* {
			margin: 0;
			padding: 0;
			box-sizing: border-box;
		}

		html, body {
			width: 100%;
			height: 100%;
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			display: flex;
			justify-content: center;
			align-items: center;
			font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
			position: relative;
			overflow: hidden;
			min-height: 100vh;
			padding: 20px;
		}

		.register-container {
			background: white;
			border-radius: 12px;
			box-shadow: 0 15px 45px rgba(0, 0, 0, 0.25);
			display: flex;
			width: 90%;
			max-width: 850px;
			min-height: auto;
			animation: slideUp 0.5s ease-out;
		}

		@keyframes slideUp {
			from {
				opacity: 0;
				transform: translateY(30px);
			}
			to {
				opacity: 1;
				transform: translateY(0);
			}
		}

		.register-left {
			flex: 1;
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			padding: 50px 40px;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			color: white;
			border-radius: 12px 0 0 12px;
			text-align: center;
		}

		.register-logo {
			width: 70px;
			height: 70px;
			background: rgba(255, 255, 255, 0.2);
			border-radius: 12px;
			display: flex;
			align-items: center;
			justify-content: center;
			margin-bottom: 25px;
			border: 2px solid rgba(255, 255, 255, 0.3);
		}

		.register-logo img {
			width: 50px;
			height: 50px;
			object-fit: contain;
		}

		.register-left h2 {
			font-size: 26px;
			font-weight: 700;
			margin-bottom: 12px;
			color: white;
		}

		.register-left p {
			font-size: 13px;
			color: rgba(255, 255, 255, 0.9);
			line-height: 1.5;
		}

		.register-right {
			flex: 1;
			padding: 50px 40px;
			display: flex;
			flex-direction: column;
			justify-content: center;
		}

		.register-right h3 {
			color: #333;
			margin-bottom: 25px;
			font-size: 18px;
			font-weight: 700;
		}

		.form-group {
			margin-bottom: 18px;
		}

		.form-group label {
			display: block;
			font-weight: 600;
			color: #333;
			margin-bottom: 6px;
			font-size: 12px;
		}

		.form-group input {
			width: 100%;
			padding: 11px 13px;
			border: 1px solid #ddd;
			border-radius: 6px;
			font-size: 13px;
			transition: all 0.3s ease;
			background: white;
			font-family: inherit;
		}

		.form-group input:focus {
			outline: none;
			border-color: #667eea;
			box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.1);
		}

		.error-msg {
			background: #ffebee;
			color: #c62828;
			padding: 10px 12px;
			border-radius: 6px;
			margin-bottom: 15px;
			font-size: 12px;
			border-left: 3px solid #f44336;
		}

		.success-msg {
			background: #e8f5e9;
			color: #2e7d32;
			padding: 10px 12px;
			border-radius: 6px;
			margin-bottom: 15px;
			font-size: 12px;
			border-left: 3px solid #4caf50;
		}

		.register-button {
			width: 100%;
			padding: 11px;
			background: #667eea;
			color: white;
			border: none;
			border-radius: 6px;
			font-weight: 600;
			font-size: 13px;
			cursor: pointer;
			transition: all 0.3s ease;
			margin-top: 8px;
		}

		.register-button:hover {
			background: #5568d3;
			transform: translateY(-1px);
			box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
		}

		.register-button:active {
			transform: translateY(0);
		}

		.register-footer {
			text-align: center;
			margin-top: 20px;
			padding-top: 15px;
			border-top: 1px solid #eee;
			font-size: 11px;
			color: #999;
		}

		.register-footer a {
			color: #667eea;
			text-decoration: none;
			font-weight: 600;
		}

		.register-footer a:hover {
			text-decoration: underline;
		}

		@media (max-width: 768px) {
			.register-container {
				flex-direction: column;
				min-height: auto;
				width: 95%;
			}

			.register-left {
				border-radius: 12px 12px 0 0;
				padding: 35px 30px;
				min-height: 150px;
			}

			.register-left h2 {
				font-size: 20px;
			}

			.register-left p {
				font-size: 12px;
			}

			.register-right {
				border-radius: 0 0 12px 12px;
				padding: 35px 30px;
			}

			.register-logo {
				width: 55px;
				height: 55px;
			}

			.register-logo img {
				width: 40px;
				height: 40px;
			}

			.register-right h3 {
				font-size: 16px;
			}
		}
	</style>
	<link rel="stylesheet" href="assets/css/dark-mode.css">
	<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css"></script>
</head>

<body>

	<div class="register-container">
		<div style="position: absolute; top: 20px; right: 20px;">
			<button class="theme-toggle-btn" id="themeToggleBtn" onclick="toggleTheme()" style="position: fixed; top: 20px; right: 20px; z-index: 1000;">
				<i class="fa fa-moon-o"></i> Dark Mode
			</button>
		</div>
		<div class="register-left">
			<div class="register-logo">
				<img src="dist/img/logo.png" alt="Logo">
			</div>
			<h2>SI Perpustakaan</h2>
			<p>Sistem Informasi Manajemen Perpustakaan</p>
		</div>

		<div class="register-right">
			<h3>Daftar Akun Baru</h3>
			
			<?php if(!empty($error_msg)): ?>
				<div class="error-msg">
					<i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_msg); ?>
				</div>
			<?php endif; ?>

			<?php if(!empty($success_msg)): ?>
				<div class="success-msg">
					<i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_msg); ?>
				</div>
			<?php endif; ?>
			
			<form method="POST" action="">
				<div class="form-group">
					<label for="nama_pengguna">Nama Lengkap</label>
					<input type="text" id="nama_pengguna" name="nama_pengguna" placeholder="Masukkan nama lengkap" value="<?php echo htmlspecialchars($nama_pengguna ?? ''); ?>" required>
				</div>

				<div class="form-group">
					<label for="username">Username</label>
					<input type="text" id="username" name="username" placeholder="Masukkan username" value="<?php echo htmlspecialchars($username ?? ''); ?>" required>
				</div>

				<div class="form-group">
					<label for="password">Password</label>
					<input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required>
				</div>

				<div class="form-group">
					<label for="password_confirm">Konfirmasi Password</label>
					<input type="password" id="password_confirm" name="password_confirm" placeholder="Ulangi password" required>
				</div>

				<button type="submit" name="btnRegister" class="register-button">
					<i class="fas fa-user-plus"></i> Daftar
				</button>
			</form>

			<div class="register-footer">
				<p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
				<p style="margin-top: 10px;">&copy; 2024 SI Perpustakaan. All rights reserved.</p>
			</div>
		</div>
	</div>

	<script src="assets/js/dark-mode.js"></script>
</body>

</html>
