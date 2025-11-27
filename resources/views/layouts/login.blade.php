<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>SkyCar — Login</title>
	<!-- Google Font: Source Sans Pro -->
	<link rel="stylesheet"
		  href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
	<!-- Font Awesome -->
	<link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min') }}.css">
	<!-- icheck bootstrap -->
	<link rel="stylesheet" href="{{ asset('assets/plugins/icheck-bootstrap/icheck-bootstrap.min') }}.css">
	<!-- Theme style -->
	<link rel="stylesheet" href="{{ asset('assets/dist/css/adminlte.min') }}.css">

	<style>
		html, body {
			height: 100%;
			background: linear-gradient(135deg, #3a7bd5 0%, #00d2ff 100%);
			font-family: 'Source Sans Pro', sans-serif;
		}
		.login-container {
			min-height: 100%;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 2rem;
		}
		.card-login {
			width: 380px;
			border-radius: 12px;
			box-shadow: 0 10px 30px rgba(0,0,0,0.2);
			overflow: hidden;
		}
		.card-login .card-header {
			background: rgba(255,255,255,0.06);
			border-bottom: none;
			text-align: center;
			padding: 1.6rem;
		}
		.brand-title { font-size: 1.6rem; font-weight:700; color: #ffffff; }
		.brand-sub { color: rgba(255,255,255,0.9); font-weight:600; }
		.login-card-body { padding: 1.6rem; background: #fff; }
		.btn-signin { background: linear-gradient(90deg,#5f6aff,#feb47b); border: none; color: #fff; font-weight:700; padding: .9rem 1rem; font-size: 1.05rem; border-radius: 10px; }
		.btn-signin:hover { opacity: .95; }
		.social-btn { margin-bottom: 0.6rem; }
		.small-muted { font-size: .9rem; color: #6c757d; }
	</style>
</head>
<body>

<div class="login-container">
	<div class="card card-login">
		<div class="card-header">
			<div class="brand-title">SkyCar</div>
			<div class="brand-sub">Masuk ke dashboard penjualan</div>
		</div>
		<div class="card-body login-card-body">

			@if ($errors->any())
				<div class="alert alert-danger">
					<ul class="mb-0">
						@foreach ($errors->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
					</ul>
				</div>
			@endif

			<form action="{{ route('login') }}" method="post">
				@csrf

				<div class="input-group mb-3">
					<input type="email" class="form-control" name="email" placeholder="Email" value="{{ old('email') }}" autofocus required>
					<div class="input-group-append">
						<div class="input-group-text"><span class="fas fa-envelope"></span></div>
					</div>
				</div>

				<div class="input-group mb-3">
					<input id="password" type="password" class="form-control" name="password" placeholder="Password" required>
					<div class="input-group-append">
						<div class="input-group-text" style="cursor:pointer" id="togglePassword"><i class="fas fa-eye"></i></div>
					</div>
				</div>

				<div class="row align-items-center mb-3">
					<div class="col-12">
						<button type="submit" class="btn btn-signin btn-block btn-lg">Sign In</button>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- jQuery -->
<script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap 4 -->
<script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- Sweet Alert 2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
	// Flash alerts
	@if (session('success'))
	Swal.fire({
		icon: 'success',
		title: 'Berhasil',
		text: "{{ session('success') }}",
		timer: 2500,
		showConfirmButton: false
	});
	@elseif (session('error'))
	Swal.fire({
		icon: 'error',
		title: 'Gagal',
		text: "{{ session('error') }}",
		timer: 3500,
		showConfirmButton: false
	});
	@endif

	// Toggle password visibility
	document.addEventListener('DOMContentLoaded', function() {
		const toggle = document.getElementById('togglePassword');
		const pwd = document.getElementById('password');
		if (toggle && pwd) {
			toggle.addEventListener('click', function() {
				if (pwd.type === 'password') { pwd.type = 'text'; this.querySelector('i').classList.remove('fa-eye'); this.querySelector('i').classList.add('fa-eye-slash'); }
				else { pwd.type = 'password'; this.querySelector('i').classList.remove('fa-eye-slash'); this.querySelector('i').classList.add('fa-eye'); }
			});
		}
	});
</script>

<!-- AdminLTE App -->
<script src="{{ asset('assets/dist/js/adminlte.min.js') }}"></script>
</body>
</html>
