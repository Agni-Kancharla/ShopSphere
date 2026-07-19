<?php
session_start();
include("includes/db.php");

// Check if user is logged in
if (!isset($_SESSION['user_id']))
{
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch wishlist items
$sql = "SELECT
            wishlist.id,
            products.id AS product_id,
            products.product_name,
            products.author,
            products.price,
            products.image
        FROM wishlist
        INNER JOIN products
        ON wishlist.product_id = products.id
        WHERE wishlist.user_id = '$user_id'";

$result = mysqli_query($conn, $sql);

if (!$result)
{
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Wishlist - ShopSphere</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<style>

body{
    background-color: #f8f9fa;
}

img{
    width:80px;
    height:100px;
    object-fit:cover;
}

</style>

</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<span class="navbar-brand fw-bold">
    ShopSphere
</span>

<div>

<a href="books.php" class="btn btn-light me-2">
    Continue Shopping
</a>

<a href="user/profile.php" class="btn btn-warning">
    My Profile
</a>

</div>

</div>

</nav>


<!-- Wishlist Section -->

<div class="container mt-5">

<h2 class="mb-4 text-center">
    My Wishlist
</h2>

<div class="table-responsive">

<table class="table table-bordered table-hover table-striped shadow">

<thead class="table-dark">

<tr>

<th>Image</th>
<th>Book Name</th>
<th>Author</th>
<th>Price</th>
<th>Add To Cart</th>
<th>Remove</th>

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
<img src="assets/images/<?php echo $row['image']; ?>" alt="Book Image">
</td>

<td>
<?php echo $row['product_name']; ?>
</td>

<td>
<?php echo $row['author']; ?>
</td>

<td>
₹<?php echo number_format($row['price'], 2); ?>
</td>

<td>

<a href="add_to_cart.php?id=<?php echo $row['product_id']; ?>"
   class="btn btn-success btn-sm">

Add To Cart

</a>

</td>

<td>

<a href="remove_wishlist.php?id=<?php echo $row['id']; ?>"
   class="btn btn-danger btn-sm">

Remove

</a>

</td>

</tr>

<?php
}

}
else
{
?>

<tr>

<td colspan="6" class="text-center">

<h5 class="mt-3">Your Wishlist is Empty.</h5>
<p>Add your favourite books to the wishlist.</p>

</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</div>

</body>
</html>