<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>User Login Form</title>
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

		.register-link {
			text-align: center;
			margin-top: 20px;
			color: #666;
		}

		.register-link a {
			color: #667eea;
			text-decoration: none;
			font-weight: 600;
			transition: color 0.3s ease;
		}

		.register-link a:hover {
			color: #764ba2;
			text-decoration: underline;
		}
	</style>
</head>
<body>

	<div class="form-container">
		<h1>Log in to access</h1>
		<form action="login_process.php" method="post">
			
			<div class="mb-3">
				<label class="form-label">Username</label>
				<input type="text" name="username" class="form-control" placeholder="Enter your username" required>
			</div>
			
			<div class="mb-4">
				<label class="form-label">Password</label>
				<input type="password" name="password" class="form-control" placeholder="Enter your password" required>
			</div>
			
			<div class="d-grid gap-2">
				<button type="submit" class="btn btn-primary" name="login">Log In</button>
			</div>
			
			<p class="register-link">Don't have an account? <a href="register.php">Sign Up</a></p>
			
		</form>
	</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>