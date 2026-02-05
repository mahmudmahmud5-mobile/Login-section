<?php
session_start();
include "db.php";

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE email='$email'");
    $u = $res->fetch_assoc();

    if ($u && password_verify($pass, $u['password'])) {
        if ($u['status'] == 'blocked') {
            $error = "Account blocked!";
        } else {
            $_SESSION['user_id'] = $u['id'];
            $conn->query("UPDATE users SET last_login=NOW() WHERE id={$u['id']}");
            header("Location: dashboard.php");
            exit;
        }
    } else {
        $error = "Invalid login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>
<body>

<h2>Login</h2>
<?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<form method="post">
    Email: <input name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button name="login">Login</button>
</form>

<p>
    Don’t have an account?
    <a href="register.php">Register</a>
</p>

</body>
</html>
