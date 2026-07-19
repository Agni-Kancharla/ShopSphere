<?php
session_start();
include("../includes/db.php");
$user_id = $_SESSION['user_id'];

$query = mysqli_query(
$conn,
"SELECT * FROM users WHERE id='$user_id'"
);

$user = mysqli_fetch_assoc($query);

$full_name = $user['full_name'];

$email = $user['email'];

$phone = $user['phone'];

$profile_image = $user['profile_image'];

// Uncomment these lines later when you connect the database
// include("../includes/db.php");

// Uncomment later if you want login protection

if (!isset($_SESSION['user_id']))
{
    header("Location: ../auth/login.php");
    exit();
}

// Temporary user details (replace with database values later)
$full_name = "Agni Kancharla";
$email = "agni@gmail.com";
$phone = "7095096385";

$total_orders = 0;
$total_wishlist = 0;
$total_books = 0;
if(isset($_POST['upload_photo']))
{

$file_name = $_FILES['profile_photo']['name'];

$tmp_name = $_FILES['profile_photo']['tmp_name'];

$extension = strtolower(
pathinfo(
$file_name,
PATHINFO_EXTENSION
));

$allowed = array(
"jpg",
"jpeg",
"png"
);


if(in_array($extension,$allowed))
{

$new_name =
"user_".$user_id.".".$extension;


move_uploaded_file(

$tmp_name,

"../uploads/profile_images/".$new_name

);


mysqli_query(

$conn,

"UPDATE users

SET profile_image='$new_name'

WHERE id='$user_id'"

);


header("Location: profile.php");

exit();

}

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Profile - ShopSphere</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<style>

body{
    background-color:#f5f5f5;
}

.profile-card{
    border-radius:20px;
    box-shadow:0px 0px 15px rgba(0,0,0,0.1);
}

.profile-image{
    width:150px;
    height:150px;
    border-radius:50%;
    object-fit:cover;
}

.section-card{
    border-radius:15px;
    box-shadow:0px 0px 10px rgba(0,0,0,0.1);
}

</style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<h2 class="text-white">
ShopSphere
</h2>

<a href="dashboard.php" class="btn btn-primary">
Dashboard
</a>

</div>

</nav>


<div class="container mt-5">


<!-- PROFILE CARD -->

<div class="card profile-card p-4">

<div class="text-center">

<form method="POST"
enctype="multipart/form-data">


<label for="profile">

<?php

if(empty($profile_image))
{

?>

<img src="https://cdn-icons-png.flaticon.com/512/847/847969.png"
class="profile-image"
style="cursor:pointer;">


<?php

}
else
{

?>

<img src="../uploads/profile_images/<?php echo $profile_image; ?>"
class="profile-image"
style="cursor:pointer;">


<?php

}

?>

</label>



<input type="file"
id="profile"
name="profile_photo"
hidden
onchange="this.form.submit();">


<input type="hidden"
name="upload_photo">


</form>

<h2 class="mt-3">
Welcome Back!
</h2>

<h4>
<?php echo $full_name; ?>
</h4>

</div>

</div>



<!-- PERSONAL INFORMATION -->

<div class="card section-card p-4 mt-4">

<h3>Personal Information</h3>

<hr>

<p><strong>Full Name :</strong>
<?php echo $full_name; ?>
</p>

<p><strong>Email :</strong>
<?php echo $email; ?>
</p>

<p><strong>Phone Number :</strong>
<?php echo $phone; ?>
</p>

</div>



<!-- SHOPPING INFORMATION -->

<div class="card section-card p-4 mt-4">

<h3>Shopping Information</h3>

<hr>

<p><strong>Total Orders :</strong>
<?php echo $total_orders; ?>
</p>

<p><strong>Wishlist Items :</strong>
<?php echo $total_wishlist; ?>
</p>

<p><strong>Books Purchased :</strong>
<?php echo $total_books; ?>
</p>

</div>



<!-- ACCOUNT SETTINGS -->

<div class="card section-card p-4 mt-4">

<h3>Account Settings</h3>

<hr>

<a href="edit_profile.php"
class="btn btn-primary mb-2">

Edit Profile

</a>


<a href="change_password.php"
class="btn btn-warning">

Change Password

</a>

</div>



<!-- MY ACTIVITIES -->

<div class="card section-card p-4 mt-4">

<h3>My Activities</h3>

<hr>

<a href="my_orders.php"
class="btn btn-success mb-2">

My Orders

</a>


<a href="../wishlist.php"
class="btn btn-info mb-2">

Wishlist

</a>


<a href="../books.php"
class="btn btn-secondary mb-2">

Browse Books

</a>


<a href="../cart.php"
class="btn btn-dark">

Shopping Cart

</a>

</div>



<!-- QUICK ACCESS -->

<div class="card section-card p-4 mt-4 mb-5">

<h3>Quick Access</h3>

<hr>

<a href="dashboard.php"
class="btn btn-primary mb-2">

Dashboard

</a>


<a href="../auth/logout.php"
class="btn btn-danger">

Logout

</a>

</div>


</div>

</body>
</html>