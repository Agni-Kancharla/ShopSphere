<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
    <title>User Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-dark bg-dark">
    <div class="container">

        <h3 class="text-white">
            ShopSphere Dashboard
        </h3>

        <a href="../auth/logout.php"
           class="btn btn-danger">
            Logout
        </a>

    </div>
</nav>


<!-- Dashboard Content -->

<div class="container mt-5">

    <h2>Welcome to ShopSphere!</h2>

    <hr>

    <div class="row">

        <!-- Browse Books -->

        <div class="col-md-4">

            <div class="card p-3 shadow">

                <h4>Browse Books</h4>

                <a href="books.php"
                   class="btn btn-primary mt-3">

                    View Books

                </a>

            </div>

        </div>


        <!-- My Orders -->

        <div class="col-md-4">

            <div class="card p-3 shadow">

                <h4>My Orders</h4>

                <a href="orders.php"
                   class="btn btn-success mt-3">

                    My Orders

                </a>

            </div>

        </div>


        <!-- My Profile -->

        <div class="col-md-4">

            <div class="card p-3 shadow">

                <h4>My Profile</h4>

                <a href="profile.php"
                   class="btn btn-warning mt-3">

                    My Profile

                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>