<?php
session_start();
include "db.php";

if (isset($_POST['register'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if ($conn->query(
        "INSERT INTO users (name,email,password) VALUES ('$name','$email','$pass')"
    )) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Email already exists!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
</head>
<body>

<h2>Register</h2>
<?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<form method="post">
    Name: <input name="name" required><br><br>
    Email: <input name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button name="register">Register</button>
</form>

<p>
    Already registered?
    <a href="index.php">Login</a>
</p>

</body>
</html>
