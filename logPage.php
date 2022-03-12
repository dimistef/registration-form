<?php session_start() ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-wIDth, initial-scale=1.0">
  <title>Login Page</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Goldman&family=Press+Start+2P&family=Quicksand:wght@300;400&display=swap');

    .login {
      text-align: center;
      font-family: 'Quicksand', sans-serif;
    }
    
    input[type="text"], input[type="password"], input[type="submit"]{
        text-align: center;
        font-family: 'Quicksand', sans-serif;
    }
  </style>
</head>
<body>
    <div class="login">
      <h1>Login</h1>
      <form method="get" action="logProcess.php">
        <label for="username">Username</label><br>
        <input type="text" name="username"><br><br>
              
        <label for="email">Email</label><br>
        <input type="text" name="email"><br><br>
            
        <label for="password">Password</label><br>
        <input type="password" name="password"><br><br>
              
        <input type="submit" value="Login">
      </form>
      <h2>Sooo you don't have an account? Don't liet to me, my friend!</h2>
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