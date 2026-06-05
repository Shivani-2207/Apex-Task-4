<?php
session_start();

include 'includes/db.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    $user = mysqli_fetch_assoc($sql);

    if($user && password_verify($password,$user['password'])){

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        if($user['role']=="admin"){
            header("Location: admin/dashboard.php");
        }else{
            header("Location: user/dashboard.php");
        }

    }else{

        echo "<script>alert('Invalid Login')</script>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="auth-container">

<div class="glass-card">

<h2 class="text-center mb-4">
Login
</h2>

<form method="POST">

<input type="email"
name="email"
class="form-control"
placeholder="Email"
required>

<input type="password"
name="password"
class="form-control"
placeholder="Password"
required>

<button
name="login"
class="btn-custom">
Login
</button>

</form>

</div>

</div>

<script src="assets/js/script.js"></script>

</body>
</html>