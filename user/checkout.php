<?php
session_start();
include("includes/db.php");

// User must be logged in
if (!isset($_SESSION['user_id']))
{
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Calculate cart total
$total_amount = 0;

$sql = "SELECT cart.quantity,
               products.price
        FROM cart
        INNER JOIN products
        ON cart.product_id = products.id
        WHERE cart.user_id='$user_id'";

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result))
{
    $total_amount += ($row['price'] * $row['quantity']);
}

// Prevent checkout with an empty cart
if ($total_amount == 0)
{
    echo "<script>
            alert('Your cart is empty.');
            window.location='cart.php';
          </script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Checkout - ShopSphere</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

</head>

<body class="bg-light">


<!-- Navbar -->

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="index.php">
    ShopSphere
</a>

</div>

</nav>


<!-- Checkout Form -->

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-7">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>Checkout</h3>

</div>

<div class="card-body">

<form action="place_order.php" method="POST">

    <!-- Customer Name -->

    <div class="mb-3">

        <label class="form-label">
            Full Name
        </label>

        <input type="text"
               name="customer_name"
               class="form-control"
               required>

    </div>


    <!-- Phone Number -->

    <div class="mb-3">

        <label class="form-label">
            Phone Number
        </label>

        <input type="text"
               name="phone"
               class="form-control"
               required>

    </div>


    <!-- Address -->

    <div class="mb-3">

        <label class="form-label">
            Delivery Address
        </label>

        <textarea name="address"
                  class="form-control"
                  rows="4"
                  required></textarea>

    </div>


    <!-- Payment Method -->

    <div class="mb-3">

        <label class="form-label">
            Payment Method
        </label>

        <select name="payment_method"
                class="form-select"
                required>

            <option value="">
                Select Payment Method
            </option>

            <option value="Cash On Delivery">
                Cash On Delivery
            </option>

            <option value="UPI">
                UPI
            </option>

            <option value="Debit Card">
                Debit Card
            </option>

            <option value="Credit Card">
                Credit Card
            </option>

        </select>

    </div>


    <!-- Total Amount -->

    <div class="alert alert-info">

        <h5>
            Total Amount :
            ₹<?php echo number_format($total_amount, 2); ?>
        </h5>

    </div>


    <!-- Hidden Total Amount -->

    <input type="hidden"
           name="total_amount"
           value="<?php echo $total_amount; ?>">


    <!-- Place Order Button -->

    <button type="submit"
            class="btn btn-success w-100">

        Place Order

    </button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>