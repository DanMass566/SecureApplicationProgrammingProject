<?php

//Database connection settings
$host = "localhost";
$dbname = "christmas_wishlist";
$username = "root";
$password = "";

//Create MySQL connection
try{

$pdo = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $username,
    $password
);

//Set PDO error mode
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


}catch (PDOException $e){
    
    error_log ($e->getMessage());

    echo "Database connection unsuccessful.";

}

?>