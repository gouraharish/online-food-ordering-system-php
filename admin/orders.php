<?php
include("../config/db.php");

/* UPDATE ORDER STATUS */

if(isset($_GET['status'])){

$id = $_GET['id'];
$status = $_GET['status'];

mysqli_query($conn,"UPDATE orders SET status='$status' WHERE id=$id");

header("Location: orders.php");

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Orders</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<!-- NAVBAR -->

<nav class="navbar navbar-dark bg-dark">
<div class="container">

<span class="navbar-brand">🍔 Food Ordering Admin</span>

<div>
<a href="dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
<a href="categories.php" class="btn btn-light btn-sm">Categories</a>
<a href="products.php" class="btn btn-light btn-sm">Products</a>
<a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>

</div>
</nav>

<div class="container mt-5">

<h2 class="mb-4">All Orders</h2>

<div class="card shadow">

<div class="card-body">

<table class="table table-bordered table-hover">

<tr>
<th>Order ID</th>
<th>User ID</th>
<th>Total Amount</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php

$result = mysqli_query($conn,"SELECT * FROM orders");

while($row = mysqli_fetch_assoc($result)){

$status = $row['status'];

if($status == "Pending"){
$badge = "bg-warning";
}

elseif($status == "Preparing"){
$badge = "bg-primary";
}

else{
$badge = "bg-success";
}

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['user_id']; ?></td>

<td>₹<?php echo $row['total_amount']; ?></td>

<td>
<span class="badge <?php echo $badge; ?>">
<?php echo $status; ?>
</span>
</td>

<td><?php echo $row['created_at']; ?></td>

<td>

<a href="?id=<?php echo $row['id']; ?>&status=Preparing"
class="btn btn-primary btn-sm">
Preparing
</a>

<a href="?id=<?php echo $row['id']; ?>&status=Delivered"
class="btn btn-success btn-sm">
Delivered
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</body>
</html>