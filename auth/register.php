<?php
include("../config/db.php");

if(isset($_POST['register'])){

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$query = "INSERT INTO users(name,email,password,role)
VALUES('$name','$email','$password','user')";

mysqli_query($conn,$query);

echo "<div style='color:green'>Registration successful! <a href='login.php'>Login here</a></div>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>User Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow">

<div class="card-body">

<h3 class="text-center mb-4">User Registration</h3>

<form method="POST">

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button class="btn btn-success w-100" name="register">
Register
</button>

</form>

<p class="mt-3 text-center">
Already have an account?
<a href="login.php">Login</a>
</p>

</div>

</div>

</div>

</div>

</div>

</body>
</html>