<?php
session_start();
include("includes/db.php");

// Get search value
$search = "";

if (isset($_GET['search']))
{
    $search = $_GET['search'];
}

// Search query
$sql = "SELECT * FROM products
        WHERE product_name LIKE '%$search%'
        OR author LIKE '%$search%'
        OR category LIKE '%$search%'";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Search Books - ShopSphere</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<style>

body{
    background-color:#f8f9fa;
}

.card{
    transition:0.3s;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.card:hover{
    transform:translateY(-5px);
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

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a href="index.php"
   class="navbar-brand">

    ShopSphere

</a>

<a href="cart.php"
   class="btn btn-light">

    Cart

</a>

</div>

</nav>


<!-- Search Box -->

<div class="container mt-5">

<h2 class="text-center mb-4">

Search Your Favourite Books

</h2>


<form method="GET" action="search.php">

<div class="row">

<div class="col-md-10">

<input type="text"
       name="search"
       class="form-control"
       placeholder="Search by Book Name, Author or Category"
       value="<?php echo $search; ?>"
       required>

</div>

<div class="col-md-2">

<button type="submit"
        class="btn btn-success w-100">

Search

</button>

</div>

</div>

</form>

<hr>


<!-- Search Results -->

<div class="row mt-4">

<?php

if(mysqli_num_rows($result) > 0)
{

while($row = mysqli_fetch_assoc($result))
{

?>

<div class="col-md-4 mb-4">

<div class="card h-100">

<img src="assets/images/<?php echo $row['image']; ?>"
     class="card-img-top">

<div class="card-body">

<h4>
<?php echo $row['product_name']; ?>
</h4>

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

</div>

</div>

</div>

<?php

}

}
else
{

?>

<div class="alert alert-danger text-center">

No Books Found!

</div>

<?php

}

?>

</div>

</div>

</body>
</html>