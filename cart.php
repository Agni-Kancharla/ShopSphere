<?php
session_start();
include("includes/db.php");

// Check Login
if(!isset($_SESSION['user_id']))
{
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT cart.id,
               cart.quantity,
               products.product_name,
               products.author,
               products.price,
               products.image
        FROM cart
        INNER JOIN products
        ON cart.product_id = products.id
        WHERE cart.user_id='$user_id'";

$result = mysqli_query($conn,$sql);

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Shopping Cart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f5f5f5;
}

table img{
width:80px;
height:100px;
object-fit:cover;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="index.php">
ShopSphere
</a>

<a href="books.php" class="btn btn-warning">
Continue Shopping
</a>

</div>

</nav>


<div class="container mt-5">

<h2 class="mb-4">
My Shopping Cart
</h2>

<table class="table table-bordered table-striped">

<tr class="table-dark">

<th>Image</th>

<th>Book</th>

<th>Author</th>

<th>Price</th>

<th>Quantity</th>

<th>Total</th>

<th>Remove</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

$subtotal=$row['price']*$row['quantity'];

$total+=$subtotal;

?>

<tr>

<td>

<img src="assets/images/<?php echo $row['image']; ?>">

</td>

<td>

<?php echo $row['product_name']; ?>

</td>

<td>

<?php echo $row['author']; ?>

</td>

<td>

₹<?php echo $row['price']; ?>

</td>

<td>

<?php echo $row['quantity']; ?>

</td>

<td>

₹<?php echo $subtotal; ?>

</td>

<td>

<a href="remove_from_cart.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger">

Remove

</a>

</td>

</tr>

<?php

}

?>

<tr>

<td colspan="5" align="right">

<b>Grand Total</b>

</td>

<td>

<b>

₹<?php echo $total; ?>

</b>

</td>

<td></td>

</tr>

</table>

<a href="checkout.php"
class="btn btn-success">

Proceed To Checkout

</a>

</div>

</body>

</html>