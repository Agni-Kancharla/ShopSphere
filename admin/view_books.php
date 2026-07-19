<?php
session_start();
include("../includes/db.php");

// Check admin login
if (!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

// Fetch all books
$sql = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>View Books</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

img{
    width:80px;
    height:100px;
    object-fit:cover;
}

</style>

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

<h2 class="mb-4">Manage Books</h2>

<a href="add_book.php" class="btn btn-success mb-3">
    Add New Book
</a>

<table class="table table-bordered table-striped table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Image</th>
<th>Book Name</th>
<th>Author</th>
<th>Category</th>
<th>Price</th>
<th>Edit</th>
<th>Delete</th>

</tr>

</thead>

<tbody>

<?php

while($row = mysqli_fetch_assoc($result))
{

?>

<tr>

<td>
    <?php echo $row['id']; ?>
</td>

<td>
    <img src="../assets/images/<?php echo $row['image']; ?>">
</td>

<td>
    <?php echo $row['product_name']; ?>
</td>

<td>
    <?php echo $row['author']; ?>
</td>

<td>
    <?php echo $row['category']; ?>
</td>

<td>
    ₹<?php echo $row['price']; ?>
</td>

<td>
    <a href="edit_book.php?id=<?php echo $row['id']; ?>"
       class="btn btn-primary btn-sm">

       Edit

    </a>
</td>

<td>
    <a href="delete_book.php?id=<?php echo $row['id']; ?>"
       class="btn btn-danger btn-sm"
       onclick="return confirm('Are you sure you want to delete this book?');">

       Delete

    </a>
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