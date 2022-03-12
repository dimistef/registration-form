<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-wIDth, initial-scale=1.0">
  <title>Registered Usernames</title>
  <style>
    table, td, th {
      border: 1px solid black;
    }
    table {
      width: 20%;
    }
  </style>
</head>
<body>
<?php
    echo "<pre>";
    $servername = "localhost";
    $username = "root";
    $password = "";
    try {
        $connection = new PDO("mysql:host=$servername;dbname=registrationform",$username,$password);
        $connection -> setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        $PDOstatement = $connection->prepare("SELECT * FROM userinfo");
        $PDOstatement -> execute();

        $PDOstatement -> setFetchMode(PDO::FETCH_ASSOC);
        $data = $PDOstatement->fetchAll();

        $table = "<table>";
        $table .=      "<thead>";
        $table .=           "<tr>";
        $table .=               "<th>Username</th>";
        $table .=               "<th>Email</th>";
        $table .=               "<th>Password</th>";
        $table .=           "</tr>";
        $table .=      "</thead>";
        $table .=      "<tbody>";

        for($i = 0; $i < count($data); $i++) {
          $currentRow = $data[$i];
          $username = $currentRow["username"];
          $email = $currentRow["email"];
          $password = $currentRow["pass"];

          $table .=         "<tr>";
          $table .=             "<td>" . $username . "</td>";
          $table .=             "<td>" . $email . "</td>";
          $table .=             "<td>" . $password . "</td>";
          $table .=         "</tr>";
        }
        
        $table .=     "</tbody>";
        $table .= "</table>";
        echo $table;
    } catch(PDOException $e) {
        echo "Connection failed: ". $e -> getMessAge();
    }
?> 
</body>
</html>