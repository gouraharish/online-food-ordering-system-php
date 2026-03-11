<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
die("User not logged in");
}
$user_id = $_SESSION['user_id'];

$total = 0;

foreach($_SESSION['cart'] as $id){

$query = mysqli_query($conn,"SELECT * FROM products WHERE id=$id");
$row = mysqli_fetch_assoc($query);

$total += $row['price'];

}

mysqli_query($conn,"INSERT INTO orders(user_id,total_amount,status)
VALUES('$user_id','$total','Pending')");

$order_id = mysqli_insert_id($conn);

foreach($_SESSION['cart'] as $id){

$query = mysqli_query($conn,"SELECT * FROM products WHERE id=$id");
$row = mysqli_fetch_assoc($query);

mysqli_query($conn,"INSERT INTO order_items(order_id,product_id,quantity,price)
VALUES('$order_id','$id','1','".$row['price']."')");

}

unset($_SESSION['cart']);
?>

<!DOCTYPE html>
<html>
<head>

<title>Order Success</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container text-center mt-5">

<div class="card shadow p-5">

<h1 class="text-success">✅ Order Placed Successfully!</h1>

<p class="mt-3">Your food order has been placed.</p>

<h4>Total Paid: ₹<?php echo $total; ?></h4>

<a href="dashboard.php" class="btn btn-primary mt-4">
Order More Food
</a>

</div>

</div>

</body>
</html>