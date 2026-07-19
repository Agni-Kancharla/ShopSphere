<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - ShopSphere</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

    <div class="row justify-content-center align-items-center vh-100">

        <div class="col-md-6">

            <div class="card shadow-lg border-0 p-4">

                <h2 class="text-center mb-4">
                    Create Account
                </h2>

                <form action="register_process.php" method="POST">

                    <div class="mb-3">
                        <label>Full Name</label>
                        <input
                            type="text"
                            name="fullname"
                            class="form-control"
                            required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            required>
                    </div>

                    <div class="mb-3">
                        <label>Phone</label>
                        <input
                            type="text"
                            name="phone"
                            class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            required>
                    </div>

                    <div class="mb-3">
                        <label>Confirm Password</label>
                        <input
                            type="password"
                            name="confirm_password"
                            class="form-control"
                            required>
                    </div>

                    <button class="btn btn-success w-100">
                        Register
                    </button>

                </form>

                <div class="text-center mt-3">

                    Already have an account?

                    <a href="login.php">
                        Login
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>