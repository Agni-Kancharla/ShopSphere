<?php
session_start();
include("includes/db.php");

// Search Function
if(isset($_GET['search']) && !empty($_GET['search']))
{
    $search = mysqli_real_escape_string($conn,$_GET['search']);

    $sql = "SELECT * FROM products
            WHERE product_name LIKE '%$search%'
            OR author LIKE '%$search%'
            OR category LIKE '%$search%'";
}
else
{
    $sql = "SELECT * FROM products";
}

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>ShopSphere - Books</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f5f5;
}

.card{
    border:none;
    border-radius:10px;
    transition:.3s;
    box-shadow:0 5px 12px rgba(0,0,0,.1);
}

.card:hover{
    transform:translateY(-8px);
}

.card img{
    height:300px;
    object-fit:cover;
}

.price{
    color:green;
    font-size:22px;
    font-weight:bold;
}

</style>

</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand fw-bold" href="index.php">
ShopSphere
</a>

<div>

<a href="cart.php" class="btn btn-warning">
Cart
</a>

<a href="user/dashboard.php" class="btn btn-light">
Dashboard
</a>

</div>

</div>

</nav>


<!-- Books -->

<div class="container mt-5">

<h2 class="text-center mb-4">
Our Books
</h2>


<form method="GET" class="mb-5">

<div class="row">

<div class="col-md-10">

<input
type="text"
name="search"
class="form-control"
placeholder="Search books by name, author or category">

</div>

<div class="col-md-2">

<button class="btn btn-success w-100">

Search

</button>

</div>

</div>

</form>


<div class="row">

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<div class="col-md-3 mb-4">

<div class="card h-100">

<img src="assets/images/<?php echo $row['image']; ?>" class="card-img-top">

<div class="card-body">

<h5>

<?php echo $row['product_name']; ?>

</h5>

<p>

<b>Author :</b>

<?php echo $row['author']; ?>

</p>

<p>

<b>Category :</b>

<?php echo $row['category']; ?>

</p>

<p class="price">

₹<?php echo $row['price']; ?>

</p>

<a href="add_to_cart.php?id=<?php echo $row['id']; ?>"
class="btn btn-success w-100">

Add To Cart
</a>

<a href="add_to_wishlist.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning w-100 mt-2">

Add To Wishlist

</a>

</div>

</div>

</div>

<?php

}

?>

</div>

</div>

</body>

</html>