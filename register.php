<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>User Registration Form</title>
	<link href="css/bootstrap.min.css" rel="stylesheet">
	<style>
		/* Custom Styling for an attractive UI */
		body {
			font-family: 'Poppins', sans-serif;
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			margin: 0;
			padding: 20px;
		}

		.form-container {
			background-color: #ffffff;
			border-radius: 15px;
			box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
			padding: 40px;
			width: 100%;
			max-width: 500px;
			transition: transform 0.3s ease;
		}

		.form-container:hover {
			transform: translateY(-5px);
		}

		.form-container h1 {
			font-size: 24px;
			font-weight: 600;
			color: #333;
			text-align: center;
			margin-bottom: 30px;
		}

		.form-label {
			font-weight: 500;
			color: #555;
			margin-bottom: 5px;
		}

		.form-control {
			border-radius: 8px;
			padding: 12px 15px;
			border: 1px solid #ddd;
			transition: all 0.3s ease;
		}

		.form-control:focus {
			border-color: #667eea;
			box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
		}

		.btn {
			border-radius: 8px;
			padding: 10px 20px;
			font-weight: 500;
			transition: all 0.3s ease;
		}

		.btn-primary {
			background: #667eea;
			border: none;
		}

		.btn-primary:hover {
			background: #5a6fd1;
			transform: translateY(-2px);
			box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
		}

		.btn-warning {
			background: #ffb703;
			color: #fff;
			border: none;
		}

		.btn-warning:hover {
			background: #fb8500;
			color: #fff;
			transform: translateY(-2px);
			box-shadow: 0 5px 15px rgba(255, 183, 3, 0.4);
		}

		.login-link {
			text-align: center;
			margin-top: 20px;
			color: #666;
		}

		.login-link a {
			color: #667eea;
			text-decoration: none;
			font-weight: 600;
			transition: color 0.3s ease;
		}

		.login-link a:hover {
			color: #764ba2;
			text-decoration: underline;
		}
	</style>
</head>
<body>

	<div class="form-container">
		<h1>Create an Account</h1>
		<form action="register_process.php" method="post">
			
			<div class="mb-3">
				<label class="form-label">Full Name</label>
				<input type="text" name="fullname" class="form-control" placeholder="Enter your full name" required>
			</div>
			
			<div class="mb-3">
				<label class="form-label">Username</label>
				<input type="text" name="username" class="form-control" placeholder="Enter username" required>
			</div>
			
			<div class="mb-3">
				<label class="form-label">Email Address</label>
				<input type="email" name="email" class="form-control" placeholder="Enter your email address" required>
			</div>
			
			<div class="mb-4">
				<label class="form-label">Password</label>
				<input type="password" name="password" class="form-control" placeholder="Enter password" required>
			</div>
			
			<div class="d-grid gap-2">
				<button type="submit" class="btn btn-primary" name="submit">Register</button>
				<button type="reset" class="btn btn-warning">Reset Form</button>
			</div>
			
			<p class="login-link">Already have an account? <a href="login.php">Log in</a></p>
			
		</form>
	</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>