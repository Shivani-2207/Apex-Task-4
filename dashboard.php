<?php
session_start();

include '../includes/db.php';

if($_SESSION['role']!="admin"){
    header("Location: ../login.php");
}

$users = mysqli_query(
$conn,
"SELECT * FROM users"
);
?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="main-content">

<h1>Admin Dashboard</h1>

<div class="glass-card">

<h3>All Users</h3>

<table class="table">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
</tr>

<?php while($row=mysqli_fetch_assoc($users)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['role']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>