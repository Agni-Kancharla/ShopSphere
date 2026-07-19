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

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] != "POST")
{
    header("Location: checkout.php");
    exit();
}

// Get form data
$customer_name = trim($_POST['customer_name']);
$phone = trim($_POST['phone']);
$address = trim($_POST['address']);
$payment_method = trim($_POST['payment_method']);


// Calculate total amount from cart

$total_amount = 0;

$sql = "SELECT cart.quantity, products.price
        FROM cart
        INNER JOIN products
        ON cart.product_id = products.id
        WHERE cart.user_id = '$user_id'";

$result = mysqli_query($conn, $sql);

// Check whether cart has items
if (mysqli_num_rows($result) == 0)
{
    echo "<script>
            alert('Your cart is empty.');
            window.location='cart.php';
          </script>";
    exit();
}

// Calculate total price
while ($row = mysqli_fetch_assoc($result))
{
    $total_amount += ($row['price'] * $row['quantity']);
}


// Insert order into database

$insert_query = "INSERT INTO orders
(
user_id,
customer_name,
phone,
address,
payment_method,
total_amount
)

VALUES
(
'$user_id',
'$customer_name',
'$phone',
'$address',
'$payment_method',
'$total_amount'
)";

$order_result = mysqli_query($conn, $insert_query);


// Check whether order is inserted successfully

// Check whether order is inserted successfully

if ($order_result)
{

    // Get the latest order ID

    $order_id = mysqli_insert_id($conn);


    // Get all cart items

    $cart_query = "SELECT product_id, quantity
                   FROM cart
                   WHERE user_id = '$user_id'";

    $cart_result = mysqli_query($conn, $cart_query);


    // Insert each cart item into order_items table

    while ($item = mysqli_fetch_assoc($cart_result))
    {

        $product_id = $item['product_id'];
        $quantity = $item['quantity'];

        $insert_item = "INSERT INTO order_items
                        (order_id, product_id, quantity)

                            VALUES

                        (
                        '$order_id',
                        '$product_id',
                        '$quantity'
                        )";

        mysqli_query($conn, $insert_item);

    }


    // Clear the cart

    mysqli_query($conn,
    "DELETE FROM cart WHERE user_id = '$user_id'");


    // Redirect to success page

    header("Location: order_success.php");
    exit();

}
else
{
    echo "<script>
            alert('Failed to place the order.');
            window.location='checkout.php';
          </script>";
    exit();
}

?>