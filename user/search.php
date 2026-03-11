<?php
include("../config/db.php");

$search = $_GET['search'];

$query = mysqli_query($conn,"
SELECT products.*, categories.category_name
FROM products
JOIN categories
ON products.category_id = categories.id
WHERE products.name LIKE '%$search%'
");

while($row = mysqli_fetch_assoc($query)){
?>

<div class="card mb-3 p-3">

<h5><?php echo $row['name']; ?></h5>

<p>Category: <?php echo $row['category_name']; ?></p>

<p>Price: ₹<?php echo $row['price']; ?></p>

<a href="?add=<?php echo $row['id']; ?>" class="btn btn-success">
Add to Cart
</a>

</div>

<?php } ?>