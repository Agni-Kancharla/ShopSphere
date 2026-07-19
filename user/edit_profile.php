<?php
session_start();
include("../includes/db.php");

// Check if user is logged in
if (!isset($_SESSION['user_id']))
{
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$sql = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);


// Update Profile
if (isset($_POST['update_profile']))
{
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $update_sql = "UPDATE users SET
                    name='$name',
                    email='$email',
                    phone='$phone'
                    WHERE id='$user_id'";

    if (mysqli_query($conn, $update_sql))
    {
        echo "<script>
                alert('Profile Updated Successfully!');
                window.location='dashboard.php';
              </script>";
    }
    else
    {
        echo "<script>
                alert('Failed to Update Profile!');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Edit Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>Edit Profile</h3>

</div>

<div class="card-body">

<form method="POST">

    <!-- Name -->

    <div class="mb-3">

        <label class="form-label">
            Full Name
        </label>

        <input type="text"
               name="name"
               class="form-control"
               value="<?php echo $user['name']; ?>"
               required>

    </div>


    <!-- Email -->

    <div class="mb-3">

        <label class="form-label">
            Email Address
        </label>

        <input type="email"
               name="email"
               class="form-control"
               value="<?php echo $user['email']; ?>"
               required>

    </div>


    <!-- Phone -->

    <div class="mb-3">

        <label class="form-label">
            Phone Number
        </label>

        <input type="text"
               name="phone"
               class="form-control"
               value="<?php echo $user['phone']; ?>"
               required>

    </div>


    <!-- Buttons -->

    <button type="submit"
            name="update_profile"
            class="btn btn-success">

        Update Profile

    </button>

    <a href="dashboard.php"
       class="btn btn-secondary">

       Cancel

    </a>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>