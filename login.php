<?php
session_start();
$conn = mysqli_connect("localhost","root","","visitor_management_db");

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $result = mysqli_query(
        $conn,
        "SELECT * FROM admin WHERE username='$username' AND password='$password'"
    );

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['admin'] = $row['username'];
        $_SESSION['admin_name'] = $row['full_name'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid login details";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="login-box">
<h2>Admin Login</h2>
<?= isset($error) ? "<p style='color:red'>$error</p>" : "" ?>
<form method="POST">
<input type="text" name="username" required placeholder="Username">
<input type="password" name="password" required placeholder="Password">
<button name="login">Login</button>
</form>
</div>
</body>
</html>
