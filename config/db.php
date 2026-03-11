<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "food_ordering";

$conn = mysqli_connect(
"sql308.infinityfree.com",
"if0_41356602",
"YOUR_VISTAPANEL_PASSWORD",
"if0_41356602_food_ordering"
);

if(!$conn){
die("Database connection failed: " . mysqli_connect_error());
}

if(!$conn){
    die("Database Connection Failed");
}

?>
