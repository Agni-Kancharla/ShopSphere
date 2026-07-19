<?php
session_start();
include("../includes/db.php");

// Check if admin is logged in
if (!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

// Check if id is passed
if (!isset($_GET['id']))
{
    header("Location: view_books.php");
    exit();
}

$id = $_GET['id'];

// Get image name before deleting
$sql = "SELECT image FROM products WHERE id = '$id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0)
{
    $row = mysqli_fetch_assoc($result);

    $image_name = $row['image'];

    // Delete image from assets/images folder
    $image_path = "../assets/images/" . $image_name;

    if (file_exists($image_path))
    {
        unlink($image_path);
    }

    // Delete book from database
    $delete_sql = "DELETE FROM products WHERE id = '$id'";

    if (mysqli_query($conn, $delete_sql))
    {
        echo "<script>
                alert('Book Deleted Successfully!');
                window.location='view_books.php';
              </script>";
    }
    else
    {
        echo "<script>
                alert('Failed to Delete Book.');
                window.location='view_books.php';
              </script>";
    }
}
else
{
    echo "<script>
            alert('Book Not Found!');
            window.location='view_books.php';
          </script>";
}
?>