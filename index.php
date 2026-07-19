<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ShopSphere</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav class="navbar navbar-expand-lg navbar-dark custom-navbar">

    <div class="container">

        <a class="navbar-brand fw-bold fs-3" href="index.php">
            ShopSphere
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbar">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="categories.php">Categories</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="contact.php">Contact</a>
                </li>

            </ul>

            <!-- Search -->

            <form class="d-flex ms-4">

                <input class="form-control me-2 search-box"
                    type="search"
                    placeholder="Search books...">

                <button class="btn btn-success" type="submit">
                    Search
                </button>

            </form>

            <!-- Login Register Buttons -->

            <div class="ms-3">

                <a href="auth/login.php" class="btn btn-outline-light me-2">
                    Login
                </a>

                <a href="auth/register.php" class="btn btn-success">
                    Register
                </a>

            </div>

        </div>

    </div>

</nav>

<!-- ================= HERO ================= -->

<section class="hero">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <h5 class="text-success fw-bold">
                    Welcome to ShopSphere
                </h5>

                <h1 class="display-3 fw-bold mt-3">
                    Discover Your <br>
                    Next Favorite Book
                </h1>

                <p class="text-muted mt-4">
                    Explore thousands of books from different categories.
                    Read, learn, and enjoy shopping with the best online bookstore.
                </p>

                <a href="books.php" class="btn btn-success btn-lg mt-3">
                    Shop Now
                </a>

            </div>

            <div class="col-lg-6 text-center">

                <img src="assets/images/hero.png"
                    class="img-fluid hero-image"
                    alt="Books">

            </div>

        </div>

    </div>

</section>

<!-- ================= CATEGORIES ================= -->

<section class="categories py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">Featured Categories</h2>

            <p class="text-muted">
                Browse books by category
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4 col-lg-3">
                <div class="category-card">
                    <div class="category-icon">📚</div>
                    <h4>Fiction</h4>
                </div>
            </div>

            <div class="col-md-4 col-lg-3">
                <div class="category-card">
                    <div class="category-icon">💻</div>
                    <h4>Technology</h4>
                </div>
            </div>

            <div class="col-md-4 col-lg-3">
                <div class="category-card">
                    <div class="category-icon">📖</div>
                    <h4>Education</h4>
                </div>
            </div>

            <div class="col-md-4 col-lg-3">
                <div class="category-card">
                    <div class="category-icon">❤️</div>
                    <h4>Romance</h4>
                </div>
            </div>

        </div>

    </div>

</section>

<!-- ================= FEATURED BOOKS ================= -->

<section class="products py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">Featured Books</h2>

            <p class="text-muted">
                Explore our latest collection
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-3">
                <div class="card product-card">
                    <img src="assets/images/book1.jpg" class="card-img-top">
                    <div class="card-body text-center">
                        <h5>Atomic Habits</h5>
                        <p class="text-muted">James Clear</p>
                        <h4 class="text-success">₹499</h4>
                        <div>⭐⭐⭐⭐⭐</div>
                        <button class="btn btn-success w-100 mt-3">Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card product-card">
                    <img src="assets/images/book2.jpg" class="card-img-top">
                    <div class="card-body text-center">
                        <h5>Rich Dad Poor Dad</h5>
                        <p class="text-muted">Robert Kiyosaki</p>
                        <h4 class="text-success">₹399</h4>
                        <div>⭐⭐⭐⭐☆</div>
                        <button class="btn btn-success w-100 mt-3">Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card product-card">
                    <img src="assets/images/book3.jpg" class="card-img-top">
                    <div class="card-body text-center">
                        <h5>The Alchemist</h5>
                        <p class="text-muted">Paulo Coelho</p>
                        <h4 class="text-success">₹350</h4>
                        <div>⭐⭐⭐⭐⭐</div>
                        <button class="btn btn-success w-100 mt-3">Add to Cart</button>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card product-card">
                    <img src="assets/images/book4.jpg" class="card-img-top">
                    <div class="card-body text-center">
                        <h5>Deep Work</h5>
                        <p class="text-muted">Cal Newport</p>
                        <h4 class="text-success">₹450</h4>
                        <div>⭐⭐⭐⭐☆</div>
                        <button class="btn btn-success w-100 mt-3">Add to Cart</button>
                    </div>
                </div>
            </div>

        </div>

    </div>

</section>

<!-- ================= FOOTER ================= -->

<footer class="footer">

    <div class="container">

        <div class="row">

            <div class="col-lg-4">
                <h3>ShopSphere</h3>
                <p>Your one-stop online bookstore.</p>
            </div>

            <div class="col-lg-2">
                <h5>Quick Links</h5>

                <ul class="list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="books.php">Books</a></li>
                    <li><a href="categories.php">Categories</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>

            </div>

            <div class="col-lg-3">

                <h5>Categories</h5>

                <ul class="list-unstyled">
                    <li>Technology</li>
                    <li>Business</li>
                    <li>Self Help</li>
                    <li>Fiction</li>
                </ul>

            </div>

            <div class="col-lg-3">

                <h5>Contact</h5>

                <p>Email : support@shopsphere.com</p>
                <p>Phone : +91 9876543210</p>

            </div>

        </div>

        <hr>

        <div class="text-center">
            © 2026 ShopSphere. All Rights Reserved.
        </div>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>