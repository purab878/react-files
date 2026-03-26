<?php
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "loja_prey";
 
$con = mysqli_connect($db_host, $db_user, $db_pass, $db_name);


if(!$con){
    die("Connection failed: " . mysqli_connect_error());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/x-icon" href="img/fav.png">
</head>
<body>
    
</body>
</html>
 