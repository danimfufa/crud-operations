<?php
// Include the database connection file
include 'db_connection.php';

// Fetch user ID from url using GET method
$id = $_GET['id'];

// SQL Statement to Delete user info from database
$sql = "DELETE FROM users WHERE id=$id";

// Execute the SQL statement
$result = mysqli_query($conn, $sql);

// Check the result of execution
if ($result) {
	echo "<script>alert('User info deleted successfully!');window.location='display_users.php';</script>";
}else{
	echo "<script>alert('Failed to delete user info! Please try again!');window.location='display_users.php';</script>";
}

?>