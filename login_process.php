<?php
// Start the session
session_start();

// Include the database connection file
include 'db_connection.php';

// Check the server request method
if($_SERVER['REQUEST_METHOD'] == 'POST'){

	// Access the user input using post method
	$username = $_POST['username'];
	$password = $_POST['password'];

	// SQL statement to select user input from database
	$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
	// Execute the SQL statement
	$result = mysqli_query($conn, $sql);

	// Check the result of execution
	if ($result) {

		// Check the existence of the data in the rows 
		if (mysqli_num_rows($result)>0) {

			// Register the user session and redirect to the user dashboard
			$_SESSION['username'] = $username;
			header('location: display_users.php');
		}else{
		echo "<script>alert('User with this credential does not exist!');window.location='login.php';</script>";
		}
	}else{
		echo "<script>alert('Oops! Something goes wrong. Please try again!');window.location='login.php';</script>";
	}
}

?>
