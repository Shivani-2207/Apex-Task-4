<?php

session_start();

include '../includes/db.php';

$title = $_POST['title'];
$description = $_POST['description'];
$status = $_POST['status'];

$user_id = $_SESSION['user_id'];

mysqli_query($conn,
"INSERT INTO tasks(title,description,status,user_id)
VALUES('$title','$description','$status','$user_id')");

header("Location: ../user/dashboard.php");

?>