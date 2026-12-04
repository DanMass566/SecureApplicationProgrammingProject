<?php

//Connect to database
require_once '../config/database.php';

//Message to display to user
$message = "";

//Check if form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){

//Get the information from the form
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

//Check if the passwords match
if($password !== $confirm_password){
    $message = "Passwords do not match.";
} else {

//SECURE: Hashing of password before storing 
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

//SECURE: Use a prepared statement to prevent SQL Injection 
$sql = "INSERT INTO users (username, email, password_hash)
VALUES (:username, :email , :password_hash)";

try{
    //Prepare the SQL statement 
    $stmt = $pdo->prepare($sql);

    //Execute the statement 
    $stmt->execute([
        ':username' => $username,
        ':email' => $email,
        ':password_hash' => $passwordHash
    ]);


    $message = "Account created successfully!";

            } catch (PDOException $e) {
            $message = "Registration unsuccessful.";
            error_log($e->getMessage());
        }

    } 

} 

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create An Account</title>
</head>
<body>
<h1>Create A Christmas Wishlist Account</h1>

<p>Register below!</p>

<form method="POST" action="">
  <label>Username:</label><br>
        <input type="text" name="username" required>
        <br><br>

        <label>Email Address:</label><br>
        <input type="email" name="email" required>
        <br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required>
        <br><br>

        <label>Confirm Password:</label><br>
        <input type="password" name="confirm_password" required>
        <br><br>

        <button type="submit">Register</button>

    </form>

    <p><?php echo $message; ?></p>

    <p>Already have an account? <a href="login.php">Login here</a></p>
    <p>Return to <a href="../index.php">Home</a></p>
</body>

</html>