<?php
session_start();
include("../includes/db.php");

// Check if the user is logged in
if (!isset($_SESSION['user_id']))
{
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch orders of the logged-in user
$sql = "SELECT * FROM orders
        WHERE user_id='$user_id'
        ORDER BY order_date DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>My Orders - ShopSphere</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

</head>

<body class="bg-light">

<!-- Navbar -->

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<span class="navbar-brand">
    ShopSphere
</span>

<a href="dashboard.php"
   class="btn btn-warning">
   Dashboard
</a>

</div>

</nav>


<!-- Main Content -->

<div class="container mt-5">

<h2 class="mb-4">My Orders</h2>

<table class="table table-bordered table-striped table-hover">

<thead class="table-dark">

<tr>

<th>Order ID</th>
<th>Name</th>
<th>Phone</th>
<th>Address</th>
<th>Total Amount</th>
<th>Payment Method</th>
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

<td>
    <?php echo $row['id']; ?>
</td>

<td>
    <?php echo $row['customer_name']; ?>
</td>

<td>
    <?php echo $row['phone']; ?>
</td>

<td>
    <?php echo $row['address']; ?>
</td>

<td>
    ₹<?php echo $row['total_amount']; ?>
</td>

<td>
    <?php echo $row['payment_method']; ?>
</td>

<td>
    <?php echo $row['order_date']; ?>
</td>

</tr>

<?php
    }
}
else
{
?>

<tr>

<td colspan="7" class="text-center">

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