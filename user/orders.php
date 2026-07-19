<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Orders - ShopSphere</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-dark bg-dark">
    <div class="container">

        <h3 class="text-white">
            ShopSphere - My Orders
        </h3>

        <a href="../user/dashboard.php"
           class="btn btn-primary">
            Dashboard
        </a>

    </div>
</nav>


<!-- Main Content -->

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2>My Orders</h2>

        <hr>

        <h5 class="text-success">
            No Orders Found.
        </h5>

        <p>
            You have not purchased any books yet.
        </p>

        <a href="../books.php"
           class="btn btn-success mt-3">
            Browse Books
        </a>

    </div>

</div>

</body>
</html>