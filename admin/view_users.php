<?php
session_start();
include("../includes/db.php");

// Check admin login
if (!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

// Fetch all users
$sql = "SELECT * FROM users ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>View Users</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

</head>

<body class="bg-light">

<!-- Navbar -->

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<span class="navbar-brand">
    ShopSphere Admin Panel
</span>

<a href="dashboard.php" class="btn btn-warning">
    Dashboard
</a>

</div>

</nav>


<!-- Main Container -->

<div class="container mt-5">

<h2 class="mb-4">Registered Users</h2>

<table class="table table-bordered table-striped table-hover">

<thead class="table-dark">

<tr>

<th>User ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone Number</th>
<th>Registration Date</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result) > 0)
{
    while($row = mysqli_fetch_assoc($result))
    {
?>

<tr>

<td>
    <?php echo $row['id']; ?>
</td>

<td>
    <?php echo $row['name']; ?>
</td>

<td>
    <?php echo $row['email']; ?>
</td>

<td>
    <?php echo $row['phone']; ?>
</td>

<td>
    <?php echo $row['created_at']; ?>
</td>

</tr>

<?php
    }
}
else
{
?>

<tr>

<td colspan="5" class="text-center">
    No Registered Users Found.
</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</body>
</html>