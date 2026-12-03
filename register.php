<?php
include 'db.php';

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, fullname, email, password) VALUES ('$username', '$fullname', '$email', '$password')";
    if ($conn->query($sql) === TRUE) {
        $msg = "Account created! <a href='login.php'>Login now</a>";
    } else {
        $msg = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
  <head>
   <title>Register - Sally</title>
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
      <h2>Create Account 🌸</h2>
      <?php if(isset($msg)) echo "<div class='msg'>$msg</div>"; ?>
      <form method="POST">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
       <input type="password" name="password" placeholder="Password" required>
       <button type="submit" name="register">Register</button>
     </form>
     <p>Already have account? <a href="login.php">Login</a></p>
  </div>
 </body>
 </html>