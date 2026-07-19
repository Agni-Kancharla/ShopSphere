<?php
session_start();
include("../includes/db.php");
?>


<!DOCTYPE html>
<html>

<head>

    <title>ShopSphere Books</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

    <div class="container">

        <h3 class="text-white">
            ShopSphere Books
        </h3>

        <a href="dashboard.php" class="btn btn-danger">
            Dashboard
        </a>

    </div>

</nav>


<div class="container mt-5">

    <h2 class="text-center mb-4">
        Available Books
    </h2>

    <div class="row">

        <!-- Atomic Habits -->
        <div class="col-md-3 mb-4">
            <div class="card shadow">

                <img src="../assets/images/Atomic Habits.jpg"
                     class="card-img-top"
                     height="300">

                <div class="card-body">
                    <h5>Atomic Habits</h5>
                    <p>₹499</p>

                    <a href="../add_to_cart.php?id=1"
                       class="btn btn-success w-100">
                        Add To Cart
                    </a>
                    <a href="../add_to_wishlist.php?id=1"
class="btn btn-warning w-100 mt-2">
    Add To Wishlist
</a>

                </div>

            </div>
        </div>


        <!-- Rich Dad Poor Dad -->
        <div class="col-md-3 mb-4">
            <div class="card shadow">

                <img src="../assets/images/Rich Dad Poor Dad.jpg"
                     class="card-img-top"
                     height="300">

                <div class="card-body">
                    <h5>Rich Dad Poor Dad</h5>
                    <p>₹399</p>

                    <a href="../add_to_cart.php?id=2"
                       class="btn btn-success w-100">
                        Add To Cart
                    </a>
                    <a href="../add_to_wishlist.php?id=2"
class="btn btn-warning w-100 mt-2">
    Add To Wishlist
</a>

                </div>

            </div>
        </div>


        <!-- The Alchemist -->
        <div class="col-md-3 mb-4">
            <div class="card shadow">

                <img src="../assets/images/The Alchemist.jpg"
                     class="card-img-top"
                     height="300">

                <div class="card-body">
                    <h5>The Alchemist</h5>
                    <p>₹349</p>

                    <a href="../add_to_cart.php?id=3"
                       class="btn btn-success w-100">
                        Add To Cart
                    </a>
                    <a href="../add_to_wishlist.php?id=3"
class="btn btn-warning w-100 mt-2">
    Add To Wishlist
</a>

                </div>

            </div>
        </div>


        <!-- Deep Work -->
        <div class="col-md-3 mb-4">
            <div class="card shadow">

                <img src="../assets/images/Deep Work.jpg"
                     class="card-img-top"
                     height="300">

                <div class="card-body">
                    <h5>Deep Work</h5>
                    <p>₹449</p>

                    <a href="../add_to_cart.php?id=4"
                       class="btn btn-success w-100">
                        Add To Cart
                    </a>
                    <a href="../add_to_wishlist.php?id=4"
class="btn btn-warning w-100 mt-2">
    Add To Wishlist
</a>

                </div>

            </div>
        </div>


        <!-- Clean Code -->
        <div class="col-md-3 mb-4">
            <div class="card shadow">

                <img src="../assets/images/Clean Code.jpg"
                     class="card-img-top"
                     height="300">

                <div class="card-body">
                    <h5>Clean Code</h5>
                    <p>₹499</p>

                    <a href="../add_to_cart.php?id=5"
                       class="btn btn-success w-100">
                        Add To Cart
                    </a>
                    <a href="../add_to_wishlist.php?id=5"
class="btn btn-warning w-100 mt-2">
    Add To Wishlist
</a>

                </div>

            </div>
        </div>


        <!-- Sapiens -->
        <div class="col-md-3 mb-4">
            <div class="card shadow">

                <img src="../assets/images/Sapiens.jpg"
                     class="card-img-top"
                     height="300">

                <div class="card-body">
                    <h5>Sapiens</h5>
                    <p>₹399</p>

                    <a href="../add_to_cart.php?id=6"
                       class="btn btn-success w-100">
                        Add To Cart
                    </a>
                    <a href="../add_to_wishlist.php?id=6"
class="btn btn-warning w-100 mt-2">
    Add To Wishlist
</a>

                </div>

            </div>
        </div>


        <!-- Think Like A Monk -->
        <div class="col-md-3 mb-4">
            <div class="card shadow">

                <img src="../assets/images/Think Like A Monk.jpg"
                     class="card-img-top"
                     height="300">

                <div class="card-body">
                    <h5>Think Like A Monk</h5>
                    <p>₹449</p>

                    <a href="../add_to_cart.php?id=7"
                       class="btn btn-success w-100">
                        Add To Cart
                    </a>
                    <a href="../add_to_wishlist.php?id=7"
class="btn btn-warning w-100 mt-2">
    Add To Wishlist
</a>

                </div>

            </div>
        </div>


        <!-- The Pragmatic Programmer -->
        <div class="col-md-3 mb-4">
            <div class="card shadow">

                <img src="../assets/images/The Pragmatic Programmer.jpg"
                     class="card-img-top"
                     height="300">

                <div class="card-body">
                    <h5>The Pragmatic Programmer</h5>
                    <p>₹599</p>

                    <a href="../add_to_cart.php?id=8"
                       class="btn btn-success w-100">
                        Add To Cart
                    </a>
                    <a href="../add_to_wishlist.php?id=8"
class="btn btn-warning w-100 mt-2">
    Add To Wishlist
</a>

                </div>

            </div>
        </div>

    </div>

</div>

</body>
</html>