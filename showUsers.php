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
      margin-left: auto;
      margin-right: auto;
    }
    table {
      width: 30%;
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
        $table .=               "<th>ID</th>";
        $table .=               "<th>Username</th>";
        $table .=               "<th>Email</th>";
        $table .=               "<th>Password</th>";
        $table .=               "<th>Delete</th>";
        $table .=           "</tr>";
        $table .=      "</thead>";
        $table .=      "<tbody>";      

      for($i = 0; $i < count($data); $i++) {
          $currentRow = $data[$i];
          $id = $currentRow["id"];
          $username = $currentRow["username"];
          $email = $currentRow["email"];
          $password = $currentRow["pass"];
          $delButton = "<form method='post' action='delProcess.php'><input type='submit' value='Delete' name=delButton>
          <input type='hidden' id='delID' name='delID' value=". $id ."></input></form>";

          $table .=         "<tr>";
          $table .=             "<td style='text-align: center'>" . $id . "</td>";
          $table .=             "<td>" . $username . "</td>";
          $table .=             "<td>" . $email . "</td>";
          $table .=             "<td>" . $password . "</td>";
          $table .=             "<td>" . $delButton . "</td>";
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