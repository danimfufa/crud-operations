<?php 
// Include database connection file
include 'db_connection.php';

// Get user ID from URL Using GET Method
$id = $_GET["updateid"];

// SQL Statement to select user info from database
$sql = "SELECT * FROM users WHERE id=$id";

// To execute SQL statement
$result = mysqli_query($conn, $sql);

// To check the result of the SQL execution
if ($result) {
	$row = mysqli_fetch_assoc($result);

	// Store user's old info
	$old_fullname = $row['fullname'];
	$old_username = $row['username'];
	$old_email = $row['email'];
	$old_password = $row['password'];

	// Check the method used for user's new input
	if(isset($_POST['submit'])){

		// Get User ID from URL Using GET Method
		$id = $_GET["updateid"];

		// Store new inputs
		$new_fullname = $_POST['fullname'];
		$new_username = $_POST['username'];
		$new_email = $_POST['email'];
		$new_password = $_POST['password'];

		// SQL Statement to update user info by setting new inputs
		$sql = "UPDATE users SET fullname='$new_fullname', username='$new_username', email='$new_email', password='$new_password' WHERE id=$id";

		// To execute the SQL Statement
		$result = mysqli_query($conn, $sql);

		// To check the result of execution
		if ($result) {
			echo "<script>alert('User info updated successfully!');window.location='display_users.php';</script>";
		}else{
			echo "<script>alert('Failed to update user Info! Please, try again!');window.location='display_users.php';</script>";
		}
	}
}


  ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Update User Account Info</title>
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

		.back-link {
			text-align: center;
			margin-top: 20px;
			color: #666;
		}

		.back-link a {
			color: #667eea;
			text-decoration: none;
			font-weight: 600;
			transition: color 0.3s ease;
		}

		.back-link a:hover {
			color: #764ba2;
			text-decoration: underline;
		}
	</style>
</head>
<body>

	<div class="form-container">
		<h1>Update User Account Info</h1>
		<form method="post">
			
			<div class="mb-3">
				<label class="form-label">Full Name</label>
				<input type="text" name="fullname" class="form-control" value="<?php echo $old_fullname;  ?>" required>
			</div>
			
			<div class="mb-3">
				<label class="form-label">Username</label>
				<input type="text" name="username" class="form-control" value="<?php echo $old_username;  ?>" required>
			</div>
			
			<div class="mb-3">
				<label class="form-label">Email Address</label>
				<input type="email" name="email" class="form-control" value="<?php echo $old_email;  ?>" required>
			</div>
			
			<div class="mb-4">
				<label class="form-label">Password</label>
				<input type="password" name="password" class="form-control" value="<?php echo $old_password;  ?>" required>
			</div>
			
			<div class="d-grid gap-2">
				<button type="submit" class="btn btn-primary" name="submit">Update</button>
			</div>
			
			<p class="back-link"><a href="display_users.php">Back</a></p>
			
		</form>
	</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>