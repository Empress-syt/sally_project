<?php
include 'db.php';
session_start();

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE username='$username'");
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $username;
            $_SESSION['fullname'] = $row['fullname'];
            header("Location: dashboard.php");
            exit();
        }
        else {
            $msg = "Wrong password!";
        }
     } else {
        $msg = "User not found!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login - Sally</title>
<style>
body { font-family: Arial; background: #ffe8f0; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
.box { background:white; padding:30px; border-radius:15px; width:320px; box-shadow:0 5px 20px rgba(0,0,0,0.15); text-align:center; }
h2 { color:#e91e63; }
input { width:100%; padding:12px; margin:8px 0; border:1px solid #ddd; border-radius:8px; box-sizing:border-box; }
button { width:100%; padding:12px; background:#e91e63; color:white; border:none; border-radius:8px; font-size:16px; cursor:pointer; }
button:hover { background:#c2185b; }
a { color:#e91e63; text-decoration:none; }
.msg { background:#e8f5e9; padding:10px; border-radius:8px; margin-bottom:10px; }
</style>
</head>
<body>
<div class="box">
<h2>Welcome Back 💖</h2>
<?php if(isset($msg)) echo "<div class='msg'>$msg</div>"; ?>
<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="login">Login</button>
</form>
<p>No account? <a href="register.php">Register</a></p>
</div>
</body>
</html>