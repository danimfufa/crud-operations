<?php

// Start the session
session_start();

// Include the database connection file
include 'db_connection.php';

// Check the user session
if(!isset($_SESSION['username'])){
    header('location: login.php');
}

?>

<!DOCTYPE html>
<html lang="en" class="h-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Users Dashboard</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            flex-direction: column;
        }

        /* Navbar Styling */
        .navbar {
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        .navbar-brand { font-weight: 600; letter-spacing: 1px; }

        /* Dashboard Card */
        .dashboard-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            padding: 30px;
            margin-top: 40px;
            margin-bottom: 40px;
        }

        /* Action Buttons */
        .btn-action {
            padding: 5px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            transition: 0.3s;
        }
        .btn-edit { background: #eef2ff; color: #667eea; border: 1px solid #667eea; }
        .btn-edit:hover { background: #667eea; color: white; }
        .btn-delete { background: #fff1f2; color: #e11d48; border: 1px solid #e11d48; }
        .btn-delete:hover { background: #e11d48; color: white; }

        /* Footer */
        footer {
            background: rgba(0, 0, 0, 0.2);
            color: rgba(255, 255, 255, 0.7);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="d-flex flex-column h-100">

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="fas fa-shield-halved me-2"></i>Simple CRUD With Authentication System</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link active" href="display_users.php">Users</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Reports</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Settings</a></li>
            </ul>
            <div class="d-flex align-items-center">
                <a href="logout.php" class="btn btn-sm btn-outline-light rounded-pill px-3">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout</a>
            </div>
        </div>
    </div>
</nav>

<main class="flex-shrink-0">
    <div class="container">
        <div class="dashboard-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Users Info</h2>
                    <p class="text-muted small">All registered users</p>
                </div>
                <a href="register.php" class="btn btn-primary shadow-sm">
                    <i class="fas fa-user-plus me-2"></i> Add New User
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Note: Ensure your table name is 'users' 
                        $sql = "SELECT * FROM `users`"; 
                        $result = mysqli_query($conn, $sql);
                        if($result){
                            while ($row = mysqli_fetch_assoc($result)) {
                                $id = $row["id"];
                                $fullname = $row['fullname'];
                                $username = $row['username'];
                                $email = $row['email'];
                                $password = $row['password'];

                                echo '<tr>
                                    <td><span class="fw-bold text-dark">'.$id.'</span></td>
                                    <td>'.$fullname.'</td>
                                    <td><span class="badge bg-light text-dark border">'.$username.'</span></td>
                                    <td>'.$email.'</td>
                                    <td>'.$password.'</td>
                                    <td class="text-center">
                                    <button class="btn btn-success">
                                    <a class="text-light" href="update.php?updateid='.$id.'">Update</a></button>
                                    <button class="btn btn-danger">
                                    <a class="text-light" href="delete.php?id='.$id.'">Delete</a></button>
                                    </td>
                                </tr>';
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<footer class="footer mt-auto py-4">
    <div class="container text-center">
        <div class="mb-2">
            <a href="#" class="text-white-50 me-3 text-decoration-none small">Privacy Policy</a>
            <a href="#" class="text-white-50 me-3 text-decoration-none small">Terms of Service</a>
            <a href="#" class="text-white-50 text-decoration-none small">Support</a>
        </div>
        <span class="small">© 2026 CRUD Operations with Authentication System. Built with <i class="fas fa-heart text-danger"></i> for better UX.</span>
    </div>
</footer>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>