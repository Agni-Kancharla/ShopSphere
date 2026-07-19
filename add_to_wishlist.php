<?php
session_start();

include("includes/db.php");

// Check login
if (!isset($_SESSION['user_id']))
{
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check product ID
if (!isset($_GET['id']))
{
    header("Location: books.php");
    exit();
}

$product_id = $_GET['id'];


// Check if the product already exists in wishlist

$check = mysqli_query(
    $conn,
    "SELECT * FROM wishlist
     WHERE user_id='$user_id'
     AND product_id='$product_id'"
);


if(mysqli_num_rows($check) == 0)
{
    mysqli_query(
        $conn,
        "INSERT INTO wishlist(user_id, product_id)
         VALUES('$user_id','$product_id')"
    );
}


// Redirect to wishlist page

header("Location: wishlist.php");
exit();

?>