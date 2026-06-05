<?php

include '../includes/db.php';

$id = $_GET['id'];

mysqli_query($conn,
"DELETE FROM tasks WHERE id='$id'");

header("Location: ../user/dashboard.php");

?>