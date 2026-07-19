<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Checkout - ShopSphere</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="index.php">
ShopSphere
</a>

<a href="cart.php" class="btn btn-warning">
Back to Cart
</a>

</div>

</nav>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>Checkout</h3>

</div>

<div class="card-body">

<form action="place_order.php" method="POST">

<div class="mb-3">

<label class="form-label">Full Name</label>

<input
type="text"
name="customer_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Phone Number</label>

<input
type="text"
name="phone"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Delivery Address</label>

<textarea
name="address"
class="form-control"
rows="4"
required></textarea>

</div>

<div class="mb-3">

<label class="form-label">Payment Method</label>

<select
name="payment_method"
class="form-select"
required>

<option value="">Select Payment</option>

<option>Cash On Delivery</option>

<option>UPI</option>

<option>Credit Card</option>

<option>Debit Card</option>

</select>

</div>

<button
type="submit"
class="btn btn-success w-100">

Place Order

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>