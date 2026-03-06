<?php
include("../config/db.php");

/* COUNT CATEGORIES */
$cat_query = mysqli_query($conn,"SELECT * FROM categories");
$total_categories = mysqli_num_rows($cat_query);

/* COUNT PRODUCTS */
$product_query = mysqli_query($conn,"SELECT * FROM products");
$total_products = mysqli_num_rows($product_query);

/* COUNT ORDERS */
$order_query = mysqli_query($conn,"SELECT * FROM orders");
$total_orders = mysqli_num_rows($order_query);

?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<!-- NAVBAR -->

<nav class="navbar navbar-dark bg-dark">
<div class="container">

<span class="navbar-brand">🍔 Food Ordering Admin</span>

<div>
<a href="categories.php" class="btn btn-light btn-sm">Categories</a>
<a href="products.php" class="btn btn-light btn-sm">Products</a>
<a href="orders.php" class="btn btn-light btn-sm">Orders</a>
<a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>

</div>
</nav>

<div class="container mt-5">

<h2 class="mb-4">Admin Dashboard</h2>

<div class="row">

<!-- Categories Card -->

<div class="col-md-4 mb-4">

<div class="card text-white bg-primary shadow">

<div class="card-body text-center">

<h4>Total Categories</h4>

<h2><?php echo $total_categories; ?></h2>

<a href="categories.php" class="btn btn-light btn-sm mt-2">
Manage Categories
</a>

</div>

</div>

</div>

<!-- Products Card -->

<div class="col-md-4 mb-4">

<div class="card text-white bg-success shadow">

<div class="card-body text-center">

<h4>Total Products</h4>

<h2><?php echo $total_products; ?></h2>

<a href="products.php" class="btn btn-light btn-sm mt-2">
Manage Products
</a>

</div>

</div>

</div>

<!-- Orders Card -->

<div class="col-md-4 mb-4">

<div class="card text-white bg-warning shadow">

<div class="card-body text-center">

<h4>Total Orders</h4>

<h2><?php echo $total_orders; ?></h2>

<a href="orders.php" class="btn btn-light btn-sm mt-2">
View Orders
</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>