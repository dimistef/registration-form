<?php session_start() ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" type="text/css" href="styles/homePage.css">
</head>
<body>
    <div class="home">
        <?php
            echo "<h1> Hello, " . $_SESSION["username"] . "</h1>";
        ?>

        <a href="welcomePage.php">Logout</a>

        <?php
            if (isset($_SESSION["loginSuccess"])) {
                echo "<p style='color:green;'> Login successfull! </p>";
            }   
            unset($_SESSION["loginSuccess"]);  
        ?>
    </div>
</body>
</html>