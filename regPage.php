<?php session_start() ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Page</title>
    <link rel="stylesheet" type="text/css" href="styles/regPage.css">
</head>
<body>
    <div class="register">
        <h1>Register</h1>
        <h2>Welcome my friend!</h2>
        <form method="get" action="regProcess.php" autocomplete="off">
            <label for="username">Username</label><br>
            <input type="text" name="username" >
            <br><br>
            <label for="email">Email</label><br>
            <input type="text" name="email" >
            <br><br>
            <label for="password">Password</label><br>
            <input type="password" name="password" >
            <br><br>
            <label for="confirmPassword">Confirm Password</label><br>
            <input type="password" name="confirmPassword" >
            <br><br>
            <input type="submit" value="Register">
        </form>
        <h2>You already have an account? Don't lie to me, my friend!</h2>
        <a style="text-decoration:none" href="logPage.php">Login</a><br><br>

        <?php
        if(isset($_SESSION["registerErrors"])) {
            for($i = 0; $i < count($_SESSION["registerErrors"]); $i++) {
                $currentError = $_SESSION["registerErrors"][$i];
                echo "<p style='color: red'>" . $currentError . "</p>";
            }
        }

        unset($_SESSION["registerErrors"]);     
        
        ?>
    </div>
</body>
</html>