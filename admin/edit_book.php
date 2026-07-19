<?php
session_start();
include("../includes/db.php");

// Check admin login
if (!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

// Check book ID
if (!isset($_GET['id']))
{
    header("Location: view_books.php");
    exit();
}

$id = $_GET['id'];

// Fetch existing book details
$sql = "SELECT * FROM products WHERE id='$id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0)
{
    header("Location: view_books.php");
    exit();
}

$row = mysqli_fetch_assoc($result);


// Update Book Details
if (isset($_POST['update']))
{
    $product_name = $_POST['product_name'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $price = $_POST['price'];

    // Check whether a new image is uploaded
    if ($_FILES['image']['name'] != "")
    {
        $image = $_FILES['image']['name'];
        $temp_name = $_FILES['image']['tmp_name'];

        // Upload new image
        move_uploaded_file(
            $temp_name,
            "../assets/images/" . $image
        );

        // Delete old image
        $old_image = "../assets/images/" . $row['image'];

        if (file_exists($old_image))
        {
            unlink($old_image);
        }
    }
    else
    {
        // Keep old image
        $image = $row['image'];
    }

    // Update database
    $update_sql = "UPDATE products SET

        product_name = '$product_name',
        author = '$author',
        category = '$category',
        price = '$price',
        image = '$image'

        WHERE id = '$id'
    ";

    if (mysqli_query($conn, $update_sql))
    {
        echo "<script>
                alert('Book Updated Successfully!');
                window.location='view_books.php';
              </script>";
    }
    else
    {
        echo "<script>
                alert('Failed to Update Book!');
              </script>";
    }
}
?>


<!DOCTYPE html>
<html>
<head>

<title>Edit Book</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>Edit Book</h3>

</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

    <!-- Book Name -->
    <div class="mb-3">
        <label class="form-label">Book Name</label>
        <input type="text"
               name="product_name"
               class="form-control"
               value="<?php echo $row['product_name']; ?>"
               required>
    </div>


    <!-- Author -->
    <div class="mb-3">
        <label class="form-label">Author Name</label>
        <input type="text"
               name="author"
               class="form-control"
               value="<?php echo $row['author']; ?>"
               required>
    </div>


    <!-- Category -->
    <div class="mb-3">
        <label class="form-label">Category</label>
        <input type="text"
               name="category"
               class="form-control"
               value="<?php echo $row['category']; ?>"
               required>
    </div>


    <!-- Price -->
    <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number"
               name="price"
               class="form-control"
               value="<?php echo $row['price']; ?>"
               required>
    </div>


    <!-- Current Image -->
    <div class="mb-3">

        <label class="form-label">
            Current Image
        </label>

        <br>

        <img
        src="../assets/images/<?php echo $row['image']; ?>"
        width="150"
        class="mb-3">

    </div>


    <!-- Upload New Image -->
    <div class="mb-3">
        <label class="form-label">
            Upload New Image (Optional)
        </label>

        <input type="file"
               name="image"
               class="form-control">
    </div>


    <!-- Update Button -->
    <button type="submit"
            name="update"
            class="btn btn-success">

        Update Book

    </button>

    <a href="view_books.php"
       class="btn btn-secondary">

       Cancel

    </a>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>