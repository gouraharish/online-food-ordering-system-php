<?php
session_start();
include("../config/db.php");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">

<h1 class="text-center">Your Cart</h1>

<a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Menu</a>

<table class="table table-bordered">

<tr>
<th>Food</th>
<th>Price</th>
</tr>

<?php

$total = 0;

if(!empty($_SESSION['cart'])){

foreach($_SESSION['cart'] as $id){

$query = mysqli_query($conn,"SELECT * FROM products WHERE id=$id");
$row = mysqli_fetch_assoc($query);

$total += $row['price'];
?>

<tr>
<td><?php echo $row['name']; ?></td>
<td>₹<?php echo $row['price']; ?></td>
</tr>

<?php } } ?>

</table>

<h3>Total: ₹<?php echo $total; ?></h3>

<form method="POST" action="place_order.php">
<button class="btn btn-success">Place Order</button>
</form>

</div>