<?php
session_start();

include("../includes/db.php");

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    // Get form data
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check for empty fields
    if (empty($fullname) || empty($email) || empty($phone) ||
        empty($password) || empty($confirm_password))
    {
        echo "<script>
                alert('All fields are required.');
                window.location='register.php';
              </script>";
        exit();
    }

    // Check if passwords match
    if ($password != $confirm_password)
    {
        echo "<script>
                alert('Passwords do not match.');
                window.location='register.php';
              </script>";
        exit();
    }

    // Check if email already exists
    $check_query = "SELECT * FROM users WHERE email='$email'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0)
    {
        echo "<script>
                alert('Email already exists.');
                window.location='register.php';
              </script>";
        exit();
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user into the database
    $insert_query = "INSERT INTO users
                    (full_name, email, phone, password)
                    VALUES
                    ('$fullname', '$email', '$phone', '$hashed_password')";

    if (mysqli_query($conn, $insert_query))
    {
        echo "<script>
                alert('Registration Successful! Please login.');
                window.location='login.php';
              </script>";
        exit();
    }
    else
    {
        echo "<script>
                alert('Registration Failed. Please try again.');
                window.location='register.php';
              </script>";
        exit();
    }
}
else
{
    header("Location: register.php");
    exit();
}
?>