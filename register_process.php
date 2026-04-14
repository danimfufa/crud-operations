<?php
// Include the database connection file
include 'db_connection.php';

// Check the server request method
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Access the user inputs using post method
	$fullname = $_POST['fullname'];
	$username = $_POST['username'];
	$email = $_POST['email'];
	$password = $_POST['password'];
    
    // SQL Statement to select users from database 
	$sql = "SELECT * FROM users WHERE username='$username' OR email='$email' ";

	// Execution of SQL Statement
	$result = mysqli_query($conn, $sql);

	// Check the result of SQL statement execution
	if($result){

		// Check the existence of users with the provided credentials
		if(mysqli_num_rows($result)>0){
			echo "<script>alert('User with this username or email already exist!');window.location='register.php';</script>";
		}else{

			// SQL Statement to insert user inputs in to the database
			$sql = "INSERT INTO users (fullname, username, email, password) VALUES('$fullname', '$username', '$email', '$password')";
			// Execute the SQL Statement
			$result = mysqli_query($conn, $sql);

			// Check the result of SQL execution
			if ($result) {
			echo "<script>alert('You are registered successfully!');window.location='login.php';</script>";	
			}else{
				echo "<script>alert('Something went wrong. Please try again');window.location='register.php';</script>";
			}
		}
	}
}

?>