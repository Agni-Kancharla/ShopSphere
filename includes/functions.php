<?php

// ----------------------------
// Check User Login
// ----------------------------

function checkUserLogin()
{
    if (!isset($_SESSION['user_id']))
    {
        header("Location: ../auth/login.php");
        exit();
    }
}


// ----------------------------
// Check Admin Login
// ----------------------------

function checkAdminLogin()
{
    if (!isset($_SESSION['admin']))
    {
        header("Location: login.php");
        exit();
    }
}


// ----------------------------
// Get Total Cart Items
// ----------------------------

function getCartCount($conn, $user_id)
{
    $sql = "SELECT * FROM cart WHERE user_id='$user_id'";

    $result = mysqli_query($conn, $sql);

    return mysqli_num_rows($result);
}


// ----------------------------
// Get Total Cart Amount
// ----------------------------

function getCartTotal($conn, $user_id)
{
    $total = 0;

    $sql = "SELECT cart.quantity,
                   products.price
            FROM cart
            INNER JOIN products
            ON cart.product_id = products.id
            WHERE cart.user_id='$user_id'";

    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result))
    {
        $total += ($row['price'] * $row['quantity']);
    }

    return $total;
}


// ----------------------------
// Redirect Function
// ----------------------------

function redirect($page)
{
    header("Location: $page");
    exit();
}


// ----------------------------
// Input Sanitization
// ----------------------------

function cleanInput($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);

    return $data;
}

?>