<?php
session_start();
include("../config/db.php");

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn,"SELECT * FROM orders WHERE user_id=$user_id");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">

<h2>My Orders</h2>

<table class="table table-bordered">

<tr>
<th>Order ID</th>
<th>Total</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>₹<?php echo $row['total_amount']; ?></td>

<td>
<?php
if($row['status']=="Pending"){
echo "<span class='badge bg-warning'>Pending</span>";
}
elseif($row['status']=="Preparing"){
echo "<span class='badge bg-primary'>Preparing</span>";
}
else{
echo "<span class='badge bg-success'>Delivered</span>";
}
?>
</td>

<td><?php echo $row['created_at']; ?></td>

</tr>

<?php } ?>

</table>

</div>