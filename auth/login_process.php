<?php
session_start();

include("../includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Check if email exists
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        // Verify password
        if (password_verify($password, $user['password'])) {

            // Store session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];

            // Redirect to dashboard
            header("Location: ../user/dashboard.php");
            exit();

        } else {

            echo "<script>
                    alert('Incorrect Password!');
                    window.location.href='login.php';
                  </script>";
        }

    } else {

        echo "<script>
                alert('Email not found!');
                window.location.href='login.php';
              </script>";
    }

} else {

    header("Location: login.php");
    exit();

}
?>