<?php
session_start();

include("includes/db.php");

// Check whether the user is logged in
if (!isset($_SESSION['user_id']))
{
    header("Location: auth/login.php");
    exit();
}

// Check whether a product ID is provided
if (!isset($_GET['id']))
{
    header("Location: index.php");
    exit();
}

// Store session and product values
$user_id = $_SESSION['user_id'];
$product_id = (int) $_GET['id'];

// Check whether the product exists
$product_check = mysqli_query($conn,
"SELECT * FROM products WHERE id = '$product_id'");

if (mysqli_num_rows($product_check) == 0)
{
    die("Invalid Product ID.");
}

// Check whether the product is already in the cart
$cart_check = mysqli_query($conn,
"SELECT * FROM cart
WHERE user_id = '$user_id'
AND product_id = '$product_id'");

// If product already exists in the cart
if (mysqli_num_rows($cart_check) > 0)
{
    mysqli_query($conn,
    "UPDATE cart
     SET quantity = quantity + 1
     WHERE user_id = '$user_id'
     AND product_id = '$product_id'");
}
else
{
    // Insert the product into the cart
    mysqli_query($conn,
    "INSERT INTO cart(user_id, product_id, quantity)
     VALUES('$user_id', '$product_id', 1)");
}

// Redirect the user to the cart page
header("Location: cart.php");
exit();

?>