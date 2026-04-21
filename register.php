<?php
include("config.php");

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $role = $_POST['role'];

    mysqli_query($conn,"INSERT INTO users (name,email,password,role)
                        VALUES ('$name','$email','$password','$role')");
    $success = "Registered Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
<h2>Register</h2>

<?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>

<form method="POST">
<input type="text" name="name" placeholder="Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>

<select name="role">
<option value="admin">Admin</option>
<option value="manager">Manager</option>
<option value="employee">Employee</option>
</select>

<button name="register">Register</button>
</form>

<p><a href="login.php">Login Here</a></p>
</div>

</body>
</html>