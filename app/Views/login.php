<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login - BRACES</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
	<style>
		/* Background: BRACES blue gradient with barangay image */
		body {
			background: linear-gradient(180deg, rgba(3,169,244,0.65), rgba(13,71,161,0.7)),
						url('/uploads/images/barangay.png') no-repeat center center fixed;
			background-size: cover;
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			font-family: Tahoma, Geneva, Verdana, sans-serif;
			padding: 1.5rem 1.25rem;
		}
		/* layout for brand + form */
		.auth-wrapper {
			display: flex;
			gap: 1.25rem;
			align-items: stretch;
			width: 100%;
			max-width: 980px;
			padding: 1.5rem;
			box-sizing: border-box;
		}
		.brand-card {
			flex: 1 1 40%;
			background: #ffffff;
			border-radius: 24px;
			padding: 2rem;
			display: flex;
			align-items: center;
			justify-content: center;
			box-shadow: 0 8px 24px rgba(15, 23, 42, 0.24);
			position: relative;
		}
		.brand-content {
			text-align: center;
		}
		.brand-logo-img {
			max-width: 80%;
			height: auto;
			margin-bottom: 1rem;
		}
		.brand-card-title {
			font-size: 1.25rem;
			font-weight: 700;
			letter-spacing: 0.08em;
			text-transform: uppercase;
			color: #0f172a;
			margin-bottom: 0.25rem;
		}
		.brand-card-subtitle {
			font-size: 0.9rem;
			color: #4b5563;
			line-height: 1.4;
		}
		.brand-back-btn {
			position: absolute;
			top: 0.85rem;
			left: 1rem;
			border-radius: 999px;
			padding-inline: 0.9rem;
			font-size: 0.8rem;
		}
		.login-card {
			flex: 1 1 60%;
			max-width: 540px;
			padding: 1.75rem 2rem;
			background: rgba(255,255,255,0.96);
			border-radius: 24px;
			box-shadow: 0 8px 26px rgba(15, 23, 42, 0.22);
			transition: transform 0.25s ease, box-shadow 0.25s ease;
		}
		.login-card:hover {
			transform: translateY(-2px);
			box-shadow: 0 14px 32px rgba(15, 23, 42, 0.30);
		}
		.login-header {
			text-align: left;
			margin-bottom: 1.5rem;
		}
		.login-header h2 {
			color: #0f172a;
			font-weight: 700;
			margin: 0 0 0.25rem 0;
			font-size: 1.8rem;
		}
		.login-header p {
			color: #6b7280;
			font-size: 0.95rem;
			margin: 0;
		}
		.login-card .form-control {
			border-radius: 12px;
		}
		.login-card .btn-primary,
		.login-card .btn-outline-primary {
			border-radius: 999px;
			font-weight: 600;
			padding-top: 0.55rem;
			padding-bottom: 0.55rem;
		}
		.login-card .btn-outline-primary {
			border-width: 1px;
		}
		@media (max-width: 767px) {
			.auth-wrapper { flex-direction: column; padding: 1rem; }
			.brand-card, .login-card { width: 100%; }
			.login-header { text-align: center; }
		}
	</style>
</head>
<body>
	<?php $fromLogout = isset($_GET['logged_out']); ?>
	<div class="auth-wrapper">
		<div class="brand-card">
			<?php if ($fromLogout): ?>
				<a href="/?auth_notice=1" class="btn btn-outline-secondary btn-sm brand-back-btn">
					<i class="bi bi-arrow-left"></i> Back
				</a>
			<?php else: ?>
				<a href="javascript:void(0);" onclick="window.history.back();" class="btn btn-outline-secondary btn-sm brand-back-btn">
					<i class="bi bi-arrow-left"></i> Back
				</a>
			<?php endif; ?>
			<div class="brand-content">
				<img src="/uploads/images/braces.png" alt="BRACES Logo" class="brand-logo-img">
				<div class="brand-card-title">BRACES</div>
				<div class="brand-card-subtitle">Barangay Records, Actions, &amp; Civil E-Services System</div>
				<div class="mt-4">
					<div class="alert alert-info small mb-0 text-start">
						<i class="bi bi-info-circle-fill me-2"></i>
						<strong>Login Instructions:</strong>
						<ul class="mb-0 mt-2 ps-3">
							<li>Enter your First Name and Last Name</li>
							<li>Enter your passcode (if you've set one)</li>
							<li>First-time users: Leave passcode empty</li>
						</ul>
					</div>
				</div>
			</div>
		</div>

		<div class="login-card">
			<div class="login-header">
				<h2>Login</h2>
				<p class="text-muted">Access your BRACES account (Barangay Records, Actions, &amp; Civil E-Services System)</p>
			</div>

			<?php if (isset($_SESSION['error'])): ?>
				<div class="alert alert-danger">
					<?= htmlspecialchars($_SESSION['error']) ?>
				</div>
				<?php unset($_SESSION['error']); ?>
			<?php endif; ?>

			<form method="POST" action="/login">
				<div class="mb-3">
					<label for="first_name" class="form-label">First Name</label>
					<input type="text" class="form-control" id="first_name" name="first_name" required autofocus>
				</div>
				<div class="mb-3">
					<label for="last_name" class="form-label">Last Name</label>
					<input type="text" class="form-control" id="last_name" name="last_name" required>
				</div>
				<div class="mb-3">
					<label for="passcode" class="form-label">Passcode</label>
					<div class="input-group">
						<input type="password" class="form-control" id="passcode" name="passcode" placeholder="Leave empty for first-time login">
						<button class="btn btn-outline-secondary" type="button" id="togglePasscode">
							<i class="bi bi-eye" id="passcodeIcon"></i>
						</button>
					</div>
					<small class="text-muted">First-time users don't need to enter a passcode</small>
				</div>
				<button type="submit" class="btn btn-primary w-100">Login</button>
			</form>

			<div class="mt-3 text-center">
				<a href="/forgot-password" class="text-decoration-none small">Forgot passcode?</a>
			</div>

			<hr class="my-4">

			<div class="text-center">
				<p class="text-muted small mb-2">Don't have an account?</p>
				<a href="/signup" class="btn btn-outline-primary w-100">
					<i class="bi bi-person-plus me-2"></i>Create New Account
				</a>
			</div>

			<div class="mt-4 text-center text-muted small">
				<p class="mb-0"><i class="bi bi-lock-fill me-1"></i>All data stored locally and securely</p>
			</div>
		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
	<script>
		// Password visibility toggle
		document.getElementById('togglePasscode').addEventListener('click', function() {
			const passcodeInput = document.getElementById('passcode');
			const passcodeIcon = document.getElementById('passcodeIcon');
			
			if (passcodeInput.type === 'password') {
				passcodeInput.type = 'text';
				passcodeIcon.classList.remove('bi-eye');
				passcodeIcon.classList.add('bi-eye-slash');
			} else {
				passcodeInput.type = 'password';
				passcodeIcon.classList.remove('bi-eye-slash');
				passcodeIcon.classList.add('bi-eye');
			}
		});
	</script>
</body>
</html>
