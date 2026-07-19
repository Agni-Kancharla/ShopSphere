<?php

include("includes/db.php");

echo "<h1>ShopSphere Database Connection Test</h1>";
echo "<hr>";


// Check Database Connection

if ($conn)
{
    echo "<p style='color:green;'>
            Database Connected Successfully!
          </p>";
}
else
{
    die("<p style='color:red;'>
            Database Connection Failed!
         </p>");
}


// Required Tables

$tables = [

    "users",
    "admins",
    "products",
    "cart",
    "orders"

];

echo "<h3>Checking Tables...</h3>";

foreach ($tables as $table)
{
    $query = "SHOW TABLES LIKE '$table'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0)
    {
        echo "<p style='color:green;'>
                $table table exists.
              </p>";
    }
    else
    {
        echo "<p style='color:red;'>
                $table table NOT found.
              </p>";
    }
}


// Count Records

echo "<hr>";
echo "<h3>Database Records</h3>";

foreach ($tables as $table)
{
    $query = "SELECT COUNT(*) AS total FROM $table";
    $result = mysqli_query($conn, $query);

    if ($result)
    {
        $row = mysqli_fetch_assoc($result);

        echo "<p>
                <b>$table :</b>
                " . $row['total'] . " record(s)
              </p>";
    }
}

echo "<hr>";

echo "<h2 style='color:green;'>
        ShopSphere is Working Successfully!
      </h2>";

?>