<?php
    $servername = "localhost";
    $username = "root";
    $password = "";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=registrationform", $username, $password);
        // set the PDO error mode to exception
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // sql to delete a record
        $sql = "DELETE FROM userinfo WHERE id='" . $_POST["delID"] . "'";

        // use exec() because no results are returned
        $conn->exec($sql);

        header('Location: showUsers.php');
        } catch(PDOException $e) {
        echo $sql . "<br>" . $e->getMessage();
        }

    $conn = null;
?>