<?php
include("../config/db.php");

# ADD CATEGORY
if(isset($_POST['add'])){
    $category = $_POST['category'];

    mysqli_query($conn,"INSERT INTO categories(category_name) VALUES('$category')");
    header("Location: categories.php");
}

# DELETE CATEGORY
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    mysqli_query($conn,"DELETE FROM categories WHERE id=$id");
    header("Location: categories.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Categories</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-dark bg-dark">
<div class="container">

<span class="navbar-brand">🍔 Admin Panel</span>

<div>
<a href="dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
<a href="products.php" class="btn btn-light btn-sm">Products</a>
<a href="orders.php" class="btn btn-light btn-sm">Orders</a>
<a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>

</div>
</nav>

<div class="container mt-4">

<h2 class="mb-4">Manage Categories</h2>

<!-- Add Category -->

<div class="card mb-4 shadow">

<div class="card-body">

<h5>Add New Category</h5>

<form method="POST">

<div class="row">

<div class="col-md-6">

<input type="text" name="category" class="form-control" placeholder="Enter Category Name" required>

</div>

<div class="col-md-2">

<button class="btn btn-success" name="add">Add Category</button>

</div>

</div>

</form>

</div>

</div>

<!-- Category List -->

<div class="card shadow">

<div class="card-body">

<h5>Category List</h5>

<table class="table table-bordered table-striped">

<tr>
<th>ID</th>
<th>Category Name</th>
<th>Action</th>
</tr>

<?php

$result = mysqli_query($conn,"SELECT * FROM categories");

while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['category_name']; ?></td>

<td>
<a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">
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