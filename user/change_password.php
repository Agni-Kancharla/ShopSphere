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

// Change Password Logic
if (isset($_POST['change_password']))
{
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Fetch user's current password
    $sql = "SELECT password FROM users WHERE id='$user_id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    // Check current password
    if ($current_password != $row['password'])
    {
        echo "<script>
                alert('Current password is incorrect!');
              </script>";
    }

    // Check new and confirm password
    elseif ($new_password != $confirm_password)
    {
        echo "<script>
                alert('New passwords do not match!');
              </script>";
    }

    else
    {
        // Update password
        $update_sql = "UPDATE users
                       SET password='$new_password'
                       WHERE id='$user_id'";

        if (mysqli_query($conn, $update_sql))
        {
            echo "<script>
                    alert('Password changed successfully!');
                    window.location='dashboard.php';
                  </script>";
        }
        else
        {
            echo "<script>
                    alert('Something went wrong!');
                  </script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Change Password</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>Change Password</h3>

</div>

<div class="card-body">

<form method="POST">

    <!-- Current Password -->
    <div class="mb-3">
        <label>Current Password</label>
        <input type="password"
               name="current_password"
               class="form-control"
               required>
    </div>

    <!-- New Password -->
    <div class="mb-3">
        <label>New Password</label>
        <input type="password"
               name="new_password"
               class="form-control"
               required>
    </div>

    <!-- Confirm Password -->
    <div class="mb-3">
        <label>Confirm New Password</label>
        <input type="password"
               name="confirm_password"
               class="form-control"
               required>
    </div>

    <button type="submit"
            name="change_password"
            class="btn btn-success w-100">
        Change Password
    </button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>