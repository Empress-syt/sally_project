
<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard - Sally</title>
<style>
body { font-family: Arial; background: #ffe8f0; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
.box { background:white; padding:35px; border-radius:15px; width:350px; box-shadow:0 5px 20px rgba(0,0,0,0.15); text-align:center; }
h2 { color:#e91e63; }
p { color:#555; }
.btn { display:block; padding:12px; background:#e91e63; color:white; border-radius:8px; text-decoration:none; margin-top:20px; font-size:16px; }
.btn:hover { background:#c2185b; }
</style>
</head>
<body>
<div class="box">
<h2>Hello, <?php echo $_SESSION['fullname']; ?>! 🌸</h2>
<p>Welcome to your dashboard.</p>
<p>Username: <b><?php echo $_SESSION['username']; ?></b></p>
<p>You are logged in successfully!</p>
<a class="btn" href="logout.php">Logout</a>
</div>
</body>
</html>