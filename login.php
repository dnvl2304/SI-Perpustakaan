<?php
session_start();
include "inc/koneksi.php";

// Proses login
if (isset($_POST['btnLogin'])) {  
	$username = mysqli_real_escape_string($koneksi, $_POST['username']);
	$password = mysqli_real_escape_string($koneksi, md5($_POST['password']));

	$sql_login = "SELECT * FROM tb_pengguna WHERE BINARY username='$username' AND password='$password'";
	$query_login = mysqli_query($koneksi, $sql_login);
	$data_login = mysqli_fetch_array($query_login, MYSQLI_BOTH);
	$jumlah_login = mysqli_num_rows($query_login);

	if ($jumlah_login == 1) {
		$_SESSION["ses_id"] = $data_login["id_pengguna"];
		$_SESSION["ses_nama"] = $data_login["nama_pengguna"];
		$_SESSION["ses_username"] = $data_login["username"];
		$_SESSION["ses_password"] = $data_login["password"];
		$_SESSION["ses_level"] = $data_login["level"];
		
		header('Location: index.php');
		exit;
	} else {
		$error_msg = "Username atau password salah";
	}
}
?>

<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
	<title>Login | SI Perpustakaan</title>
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
		}

		.login-container {
			background: white;
			border-radius: 12px;
			box-shadow: 0 15px 45px rgba(0, 0, 0, 0.25);
			display: flex;
			width: 90%;
			max-width: 850px;
			min-height: 420px;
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

		.login-left {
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

		.login-logo {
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

		.login-logo img {
			width: 50px;
			height: 50px;
			object-fit: contain;
		}

		.login-left h2 {
			font-size: 26px;
			font-weight: 700;
			margin-bottom: 12px;
			color: white;
		}

		.login-left p {
			font-size: 13px;
			color: rgba(255, 255, 255, 0.9);
			line-height: 1.5;
		}

		.login-right {
			flex: 1;
			padding: 50px 40px;
			display: flex;
			flex-direction: column;
			justify-content: center;
		}

		.login-right h3 {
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

		.login-button {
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

		.login-button:hover {
			background: #5568d3;
			transform: translateY(-1px);
			box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
		}

		.login-button:active {
			transform: translateY(0);
		}

		.login-footer {
			text-align: center;
			margin-top: 20px;
			padding-top: 15px;
			border-top: 1px solid #eee;
			font-size: 11px;
			color: #999;
		}

		@media (max-width: 768px) {
			.login-container {
				flex-direction: column;
				min-height: auto;
				width: 95%;
			}

			.login-left {
				border-radius: 12px 12px 0 0;
				padding: 35px 30px;
				min-height: 150px;
			}

			.login-left h2 {
				font-size: 20px;
			}

			.login-left p {
				font-size: 12px;
			}

			.login-right {
				border-radius: 0 0 12px 12px;
				padding: 35px 30px;
			}

			.login-logo {
				width: 55px;
				height: 55px;
			}

			.login-logo img {
				width: 40px;
				height: 40px;
			}

			.login-right h3 {
				font-size: 16px;
			}
		}
	</style>
	<link rel="stylesheet" href="assets/css/dark-mode.css">
	<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css"></script>
</head>

<body>

	<div class="login-container">
		<div style="position: absolute; top: 20px; right: 20px;">
			<button class="theme-toggle-btn" id="themeToggleBtn" onclick="toggleTheme()" style="position: fixed; top: 20px; right: 20px; z-index: 1000;">
				<i class="fa fa-moon-o"></i> Dark Mode
			</button>
		</div>
		<div class="login-left">
			<div class="login-logo">
				<img src="dist/img/logo.png" alt="Logo">
			</div>
			<h2>SI Perpustakaan</h2>
			<p>Sistem Informasi Manajemen Perpustakaan</p>
		</div>

		<div class="login-right">
			<h3>Login</h3>
			
			<?php if(isset($error_msg)): ?>
				<div class="error-msg">
					<i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?>
				</div>
			<?php endif; ?>
			
			<form method="POST" action="">
				<div class="form-group">
					<label for="username">Username</label>
					<input type="text" id="username" name="username" placeholder="Masukkan username" required>
				</div>

				<div class="form-group">
					<label for="password">Password</label>
					<input type="password" id="password" name="password" placeholder="Masukkan password" required>
				</div>

				<button type="submit" name="btnLogin" class="login-button">
					<i class="fas fa-sign-in-alt"></i> Login
				</button>
			</form>

			<div class="login-footer">
				<p>Belum punya akun? <a href="register.php" style="color: #667eea; text-decoration: none; font-weight: 600;">Daftar di sini</a></p>
				<p style="margin-top: 10px;">&copy; 2024 SI Perpustakaan. All rights reserved.</p>
			</div>
		</div>
	</div>

	<script src="assets/js/dark-mode.js"></script>
</body>

</html>
