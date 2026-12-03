<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sally Project - Login</title>
    <style>
        body { font-family: Arial; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .box { background: white; padding: 30px; border-radius: 10px; width: 320px; box-shadow: 0 0 10px #ccc; }
        input { width: 100%; padding: 10px; margin: 8px 0; }
        button { width: 100%; padding: 10px; background: #1877f2; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Welcome to Sally Project</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <?php
          if ($_SERVER["REQUEST_METHOD"] == "POST") {

             if ($_POST["username"] == "admin" && $_POST["password"] == "1234") {
               echo
                "<script>window.location.href='dashboard.php';</script>";
            } else {
          echo "<p style='color:red'>Wrong username or password</p>";
           }
          }
        ?>
        
    </div>
</body>
</html>