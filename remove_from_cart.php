<?php
session_start();
include("includes/db.php");

if(!isset($_GET['id']))
{
    header("Location: cart.php");
    exit();
}

$id = $_GET['id'];

$sql = "DELETE FROM cart WHERE id='$id'";

mysqli_query($conn,$sql);

header("Location: cart.php");
exit();
?>