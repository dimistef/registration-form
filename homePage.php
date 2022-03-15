<?php session_start() ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <style>
        .linksDiv {
            text-align: center;
        }
    </style>
</head>
<body>
    <h1 style="text-align: center">Welcome to my site!</h1>
    <div class="linksDiv">
        <h2>Do you have an account ?</h2>
        <a href="logPage.php">Yes</a><br>
        <a href="regProcess.php">No</a><br>
        <a href="showUsers.php">Show Users</a><br>
    </div>
    
    <?php
        if (isset($_SESSION["loginSuccess"])) {
            echo "<p style='color:green; text-align: center'> Login successfull! </p>";
        }   
        unset($_SESSION["loginSuccess"]);  
    ?>
</body>
</html>