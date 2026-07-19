<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

if(isset($_POST['submit']))
{
    $name = $_POST['product_name'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $price = $_POST['price'];

    $image = $_FILES['image']['name'];
    $temp_name = $_FILES['image']['tmp_name'];

    move_uploaded_file(
        $temp_name,
        "../assets/images/".$image
    );

    $sql = "INSERT INTO products
    (product_name,author,category,price,image)
    VALUES
    ('$name','$author','$category','$price','$image')";

    mysqli_query($conn,$sql);

    echo "<script>
    alert('Book Added Successfully!');
    window.location='dashboard.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Book</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Add New Book</h2>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Book Name</label>
<input type="text" name="product_name" class="form-control" required>
</div>

<div class="mb-3">
<label>Author Name</label>
<input type="text" name="author" class="form-control" required>
</div>

<div class="mb-3">
<label>Category</label>
<input type="text" name="category" class="form-control" required>
</div>

<div class="mb-3">
<label>Price</label>
<input type="number" name="price" class="form-control" required>
</div>

<div class="mb-3">
<label>Book Image</label>
<input type="file" name="image" class="form-control" required>
</div>

<button type="submit" name="submit" class="btn btn-success">
Add Book
</button>

</form>

</div>

</body>
</html>