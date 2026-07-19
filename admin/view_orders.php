<?php
session_start();
include("../includes/db.php");

// Check if admin is logged in
if (!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

// Fetch all orders
$sql = "SELECT * FROM orders ORDER BY order_date DESC";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>View Orders</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

<h2 class="mb-4">All Customer Orders</h2>

<table class="table table-bordered table-striped table-hover">

<thead class="table-dark">

<tr>

<th>Order ID</th>
<th>User ID</th>
<th>Customer Name</th>
<th>Phone Number</th>
<th>Address</th>
<th>Payment Method</th>
<th>Total Amount</th>
<th>Order Date</th>

</tr>

</thead>

<tbody>

<?php

if (mysqli_num_rows($result) > 0)
{
    while ($row = mysqli_fetch_assoc($result))
    {
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['user_id']; ?></td>

<td><?php echo $row['customer_name']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['address']; ?></td>

<td><?php echo $row['payment_method']; ?></td>

<td>₹<?php echo $row['total_amount']; ?></td>

<td><?php echo $row['order_date']; ?></td>

</tr>

<?php
    }
}
else
{
?>

<tr>
<td colspan="8" class="text-center">
    No Orders Found.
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