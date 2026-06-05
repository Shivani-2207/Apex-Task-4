<?php
include 'includes/db.php';

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $check = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    if(mysqli_num_rows($check) > 0){

        echo "<script>alert('Email already exists')</script>";

    }else{

        mysqli_query($conn,
        "INSERT INTO users(name,email,password)
        VALUES('$name','$email','$password')");

        header("Location: login.php");
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="auth-container">

<div class="glass-card">

<h2 class="text-center mb-4">
Register
</h2>

<form method="POST">

<input type="text"
name="name"
class="form-control"
placeholder="Name"
required>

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
name="register"
class="btn-custom">
Register
</button>

</form>

</div>

</div>

<script src="assets/js/script.js"></script>

</body>
</html>