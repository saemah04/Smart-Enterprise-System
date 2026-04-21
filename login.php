<?php
session_start();
include("config.php");

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);

    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $res = mysqli_query($conn, $query);

    if(mysqli_num_rows($res) > 0){

        $row = mysqli_fetch_assoc($res);

        // ✅ STORE ONLY ID (IMPORTANT)
        $_SESSION['user_id'] = $row['id'];   
        $_SESSION['role']    = $row['role'];

        header("Location: dashboard.php");
        exit();

    } else {
        $error = "Wrong Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>Login</title>
</head>
<body>

<div class="form-container">
<h2>Login</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="login">Login</button>
</form>

<a href="register.php">Register Here</a>
</div>

</body>
</html>