<?php
include("../config/db.php");

/* TOTAL CATEGORIES */
$cat_query = mysqli_query($conn,"SELECT COUNT(*) as total FROM categories");
$cat_data = mysqli_fetch_assoc($cat_query);
$total_categories = $cat_data['total'];

/* TOTAL PRODUCTS */
$product_query = mysqli_query($conn,"SELECT COUNT(*) as total FROM products");
$product_data = mysqli_fetch_assoc($product_query);
$total_products = $product_data['total'];

/* TOTAL ORDERS */
$order_query = mysqli_query($conn,"SELECT COUNT(*) as total FROM orders");
$order_data = mysqli_fetch_assoc($order_query);
$total_orders = $order_data['total'];

/* TOTAL REVENUE */
$revenue_query = mysqli_query($conn,"SELECT SUM(total_amount) as revenue FROM orders");
$revenue_data = mysqli_fetch_assoc($revenue_query);
$total_revenue = $revenue_data['revenue'] ?? 0;

/* ORDERS PER DAY */
$chart_query = mysqli_query($conn,"
SELECT DATE(created_at) as order_date, COUNT(*) as total
FROM orders
GROUP BY DATE(created_at)
");

$dates = [];
$counts = [];

while($row = mysqli_fetch_assoc($chart_query)){
$dates[] = $row['order_date'];
$counts[] = $row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

<!-- STATISTICS CARDS -->

<div class="row">

<div class="col-md-3 mb-4">
<div class="card bg-primary text-white shadow text-center p-3">
<h5>Total Categories</h5>
<h2><?php echo $total_categories; ?></h2>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card bg-success text-white shadow text-center p-3">
<h5>Total Products</h5>
<h2><?php echo $total_products; ?></h2>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card bg-warning text-dark shadow text-center p-3">
<h5>Total Orders</h5>
<h2><?php echo $total_orders; ?></h2>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card bg-danger text-white shadow text-center p-3">
<h5>Total Revenue</h5>
<h2>₹<?php echo $total_revenue; ?></h2>
</div>
</div>

</div>

<!-- CHART -->

<div class="card shadow p-4 mt-4">

<h4>Orders Per Day</h4>

<canvas id="ordersChart"></canvas>

</div>

</div>

<script>

var ctx = document.getElementById('ordersChart').getContext('2d');

var ordersChart = new Chart(ctx, {

type: 'bar',

data: {
labels: <?php echo json_encode($dates); ?>,
datasets: [{
label: 'Orders',
data: <?php echo json_encode($counts); ?>,
backgroundColor: 'rgba(54, 162, 235, 0.7)'
}]
},

options: {
responsive: true,
scales: {
y: {
beginAtZero: true
}
}
}

});

</script>

</body>
</html>