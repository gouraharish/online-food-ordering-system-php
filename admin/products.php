<?php
include("../config/db.php");

/* ADD PRODUCT */
if(isset($_POST['add'])){

$name = $_POST['name'];
$price = $_POST['price'];
$category = $_POST['category'];

mysqli_query($conn,"INSERT INTO products(name,price,category_id)
VALUES('$name','$price','$category')");

header("Location: products.php");
}

/* DELETE PRODUCT */

if(isset($_GET['delete'])){
$id = $_GET['delete'];

mysqli_query($conn,"DELETE FROM products WHERE id=$id");

header("Location: products.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Products</title>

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
<a href="orders.php" class="btn btn-light btn-sm">Orders</a>
<a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>

</div>
</nav>

<div class="container mt-5">

<h2 class="mb-4">Manage Products</h2>

<!-- ADD PRODUCT CARD -->

<div class="card shadow mb-4">

<div class="card-body">

<h5>Add New Product</h5>

<form method="POST">

<div class="row g-3">

<div class="col-md-4">
<input type="text" name="name" class="form-control" placeholder="Food Name" required>
</div>

<div class="col-md-3">
<input type="number" name="price" class="form-control" placeholder="Price" required>
</div>

<div class="col-md-3">

<select name="category" class="form-select" required>

<option value="">Select Category</option>

<?php

$categories = mysqli_query($conn,"SELECT * FROM categories");

while($cat = mysqli_fetch_assoc($categories)){
?>

<option value="<?php echo $cat['id']; ?>">
<?php echo $cat['category_name']; ?>
</option>

<?php } ?>

</select>

</div>

<div class="col-md-2">
<button class="btn btn-success w-100" name="add">Add Product</button>
</div>

</div>

</form>

</div>

</div>

<!-- PRODUCT LIST -->

<div class="card shadow">

<div class="card-body">

<h5 class="mb-3">Product List</h5>

<table class="table table-bordered table-hover">

<tr>
<th>ID</th>
<th>Food Name</th>
<th>Category</th>
<th>Price</th>
<th>Action</th>
</tr>

<?php

$query = "
SELECT products.*, categories.category_name
FROM products
JOIN categories
ON products.category_id = categories.id
";

$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['category_name']; ?></td>

<td>₹<?php echo $row['price']; ?></td>

<td>

<a href="?delete=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this product?')">
Delete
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