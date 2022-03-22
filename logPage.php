<?php session_start() ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-wIDth, initial-scale=1.0">
  <title>Login Page</title>
  <link rel="stylesheet" type="text/css" href="styles/logPage.css">
</head>
<body>
    <div class="login">
      <h1>Login</h1>
      <form method="get" action="logProcess.php" autocomplete="off">
        <label for="username">Username</label><br>
        <input type="text" name="username"><br><br>
              
        <label for="email">Email</label><br>
        <input type="text" name="email"><br><br>
            
        <label for="password">Password</label><br>
        <input type="password" name="password"><br><br>
              
        <input type="submit" value="Login">
      </form>
      <h2>Sooo you don't have an account? Don't lie to me, my friend!</h2>
      <a style="text-decoration:none" href="regPage.php">Register</a><br><br>
      <?php
        if (isset($_SESSION["loginError"])) {
          echo "<p style='color:red'> Invalid input! </p>";
        }   
        unset($_SESSION["loginError"]);      
      ?>
    </div> 
</body>
</html>