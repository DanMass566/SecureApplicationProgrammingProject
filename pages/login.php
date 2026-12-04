<?php 

//Start session
session_start();

//Database connection
require_once '../config/database.php';

//Message to display to user
$message = "";

//Check if form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){

    //Get the information from the form
    $username = $_POST['username'];
    $password = $_POST['password'];

    //SECURE: Retrieve the user using a prepared statement 
    $sql = "SELECT * FROM users
    WHERE username = :username";

    //Prepare SQL statement 
    $stmt = $pdo->prepare($sql);

    //Execute the statement with user input
    $stmt->execute([
        ':username' => $username,
    ]);

    //Fetch the user data
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    //SECURE: Verifying the submitted password against stored hash
    if($user && password_verify($password, $user['password_hash'])){

        //Store user information in session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        //Upon successful login, redirect to dashboard
        header("Location: dashboard.php");
        exit;

    } else {
        $message = "Wrong username or password, Login unsuccessful, try again later.";

        //Log the failed login attempt
        error_log("Failed login attempt for username: " . $username);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login </title>
</head>
<body>

<h1>Login To Your Christmas Wishlist Account</h1>

<p>Login below!</p>

<form method="POST" action="login.php">

<label>Username:</label><br>
        <input type="text" name="username" required>
        <br><br>

<label>Password:</label><br>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit">Login</button>
</form>

<p><?php echo $message; ?></p>

<p>Don't have an account? <a href="register.php">Register here</a></p>
<p>Return to <a href="../index.php">Home</a></p>

</body>
</html>