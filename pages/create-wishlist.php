<?php

//Start session
session_start();

//Connect to the database
require_once '../config/database.php';

//Check if user is logged in
if(!isset($_SESSION['user_id'])){
    //Redirect to login page if not logged in
    header("Location: login.php");
    exit();
}

$message = "";

//Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST"){

    //Get the wishlist information from the form
    $title = $_POST['title'];
    $description = $_POST['description'];

    //Get the logged in user's ID
    $user_id = $_SESSION['user_id'];

    //SECURE: Use a prpared statement to prevent SQL injection
    $sql = "INSERT INTO wishlists (user_id, title, description)
            VALUES (:user_id, :title, :description)";

    try{

        //Prepare the SQL statement 
        $stmt = $pdo->prepare($sql);

        //Execute the statement 
        $stmt->execute([
        ':user_id' => $user_id,
        ':title' => $title,
        ':description' => $description
    ]);

        $message = "Wishlist created successfully!";

    } catch (PDOException $e) {
        $message = "Sorry! Failed to create wishlist, please try again.";
        //Log the error 
        error_log($e->getMessage());
    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create Wishlist</title>
</head>

<body>
    <h1>Create Your Christmas Wishlist!</h1>

    <p>Fill in the details below to create your wishlist!</p>

    <form method ="POST" action="create-wishlist.php">
        <label>Wishlist Title:</label><br>
        <input type="text" name="title" required>
        <br><br>

        <label>Wishlist Description:</label><br>
        <textarea name="description" required></textarea>
        <br><br>

        <button type="submit">Create Wishlist</button>
    </form>

    <p><?php echo $message; ?></p>

    <p><a href="dashboard.php">Back to Dashboard</a></p>

</body>
</html>