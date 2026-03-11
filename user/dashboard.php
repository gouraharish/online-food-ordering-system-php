<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

if(isset($_GET['add'])){
    $id = $_GET['add'];
    $_SESSION['cart'][] = $id;
    echo "<div class='alert alert-success'>Item added to cart!</div>";
}
?>

<!DOCTYPE html>
<html>
<head>

<div class="container mt-3">

<input type="text" id="search" class="form-control" placeholder="Search food...">

</div>
<title>Food Menu</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">
<a href="orders.php" class="btn btn-primary">My Orders</a>
<h1 class="text-center mb-4">🍔 Food Menu</h1>

<div class="text-end mb-3">
<a href="cart.php" class="btn btn-primary">🛒 View Cart</a>
</div>

<div class="row">

<div id="productList"></div>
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

<div class="col-md-4 mb-4">

<div class="card shadow">

<div class="card-body">

<h5 class="card-title"><?php echo $row['name']; ?></h5>

<p class="card-text">
Category: <?php echo $row['category_name']; ?>
</p>

<h4 class="text-success">₹<?php echo $row['price']; ?></h4>

<a href="?add=<?php echo $row['id']; ?>" class="btn btn-success">
Add to Cart
</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>
<script>

document.getElementById("search").addEventListener("keyup", function(){

let search = this.value;

let xhr = new XMLHttpRequest();

xhr.open("GET","search.php?search="+search,true);

xhr.onload = function(){

document.getElementById("productList").innerHTML = this.responseText;

};

xhr.send();

});

</script>
</body>
</html>