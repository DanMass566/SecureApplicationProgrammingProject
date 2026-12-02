<?php

//Start session
session_start();

//Check if user is logged in
if(!isset($_SESSION['user_id'])){

    //Redirect to login page if not logged in
    header("Location: ../pages/login.php");
    exit();
}

//Get the logged in users information
$username = $_SESSION['username'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>

<body>
    <h1>Christmas Wishlist Dashboard</h1>
    <p>Welcome, <?php echo $username; ?>!</p>
    <h2>Let's get started on your Christmas wishlist!</h2>

        <p><a href="create-wishlist.php">Create Your Wishlist</a></p>
        <br></br>
        <p><a href="view-wishlist.php">View Your Wishlist</a></p>
        <br></br>
        <p><a href="logout.php">Logout</a></p>
        <br></br>
        <p><a href="add-wishlist-item.php">Add a Gift to a Wishlist</a></p>
        
</body>
</html>
