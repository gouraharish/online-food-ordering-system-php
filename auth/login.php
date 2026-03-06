<?php
session_start();
include("../config/db.php");

if(isset($_POST['login'])){

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result) == 1){

$user = mysqli_fetch_assoc($result);

if($password == $user['password']){

$_SESSION['user_id'] = $user['id'];
$_SESSION['role'] = $user['role'];

if($user['role'] == 'admin'){
header("Location: ../admin/dashboard.php");
}else{
header("Location: ../user/dashboard.php");
}

}else{
$error = "Wrong Password";
}

}else{
$error = "User not found";
}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

<div class="row justify-content-center align-items-center" style="height:100vh">

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h3 class="text-center mb-4">🍔 Food Ordering Login</h3>

<?php if(isset($error)){ ?>
<div class="alert alert-danger">
<?php echo $error; ?>
</div>
<?php } ?>

<form method="POST">

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button class="btn btn-success w-100" name="login">
Login
</button>

</form>

<p class="text-center mt-3">
Don't have an account?
<a href="register.php">Register</a>
</p>

</div>

</div>

</div>

</div>

</div>

</body>
</html>