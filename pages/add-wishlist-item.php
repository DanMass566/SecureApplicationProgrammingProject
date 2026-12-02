<?php 

//Start the session 
session_start();

//Connect to the database
require_once '../config/database.php';

//Check if user is logged in
if(!isset($_SESSION['user_id'])){
    //Redirect to login page if not logged in
    header("Location: login.php");
    exit();
}

//get the logged in user's ID
$user_id = $_SESSION['user_id'];

$message = "";

//Retrieve the existing wishlists for the logged in user
$sql = "SELECT * FROM wishlists 
WHERE user_id = '$user_id'";

try{
    
    //Execute SQL query
    $result = $pdo->query($sql);

    //Fetch all wishlists for the logged in user
    $wishlists = $result->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $message = "Sorry! Failed to retrieve wishlists, please try again.";
    error_log($e->getMessage());
}

//Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST"){

    //Get the details from the form 
    $wishlist_id = $_POST['wishlist_id'];
    $gift_name = $_POST['gift_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    //Check that the selected wishlist belongs to the logged in user
    $checkSql = "SELECT * FROM wishlists 
    WHERE id = '$wishlist_id' 
    AND user_id = '$user_id'";

    try{
        $checkResult = $pdo->query($checkSql);
        $selectedWishList = $checkResult->fetch(PDO::FETCH_ASSOC);

        if($selectedWishList){
            //Allow optional price 
            $priceValue = ($price == '') ? NULL : $price;

            //DELIBERATELY INSECURE: SQL INJECTION VULNERABILITY: User input is directly included in SQL
            $insertSql = "INSERT INTO wishlist_items (wishlist_id, gift_name, description, price)
            VALUES ('$wishlist_id', '$gift_name', '$description', '$priceValue')";

            $pdo->exec($insertSql);
            $message = "Gift added to wishlist successfully!";

        } else {
            $message = "Invalid wishlist selection.";
        }

    } catch (PDOException $e) {
        $message = "Sorry! Failed to add gift to wishlist, please try again.";
        error_log($e->getMessage());
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Gift to Wishlist</title>
</head>

<body>

<h1>Add a Christmas Gift to Your Wishlist</h1>

<p>Fill in the details below to add a gift to your wishlist!</p>

<?php if (!empty($message)): ?>

    <p><?php echo $message; ?></p>

<?php endif; ?>

<?php if (empty($wishlists)): ?>
    <p>You need to create a wishlist first before adding gifts. <a href="create-wishlist.php">Create a Wishlist</a></p>

<?php else: ?>

    <form method = "POST" action="add-wishlist-item.php">
        <label>Select Wishlist:</label><br>
        <select name="wishlist_id" required>
            <?php foreach ($wishlists as $wishlist): ?>
                <option value="<?php echo $wishlist['id']; ?>"><?php echo $wishlist['title']; ?></option>
                </option>
            <?php endforeach; ?>

        </select>
        <br><br>
        <label>Gift Name:</label><br>
        <input type="text" name="gift_name" required>
        <br><br>
        <label>Gift Description:</label><br>
        <textarea name="description" required></textarea>
        <br><br>
        <label>Gift Price(€) (optional):</label><br>
        <input type="number" name="price" step="0.01">
        <br><br>

        <button type="submit">Add Gift</button>

    </form>

<?php endif; ?>

<p><a href="dashboard.php">Back to Dashboard</a></p>
<p><a href="view-wishlist.php">View Your Wishlists</a></p>

</body>
</html>