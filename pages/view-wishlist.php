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

//Get the logged in user's ID
$user_id = $_SESSION['user_id'];

$message = "";

$search = $_GET['search'] ?? '';

//SECURE: Retrieve wishlists using prepared statement 
$sql = "SELECT * FROM wishlists 
WHERE user_id = :user_id";

try{
    
    //Prepare the SQL statement 
    $stmt = $pdo->prepare($sql);

    //Execute the statement 
    $stmt->execute([
        ':user_id' => $user_id
    ]);

    //Fetch all wishlists for the logged in user
    $wishlists = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $message = "Sorry! Failed to retrieve wishlists, please try again.";
    error_log($e->getMessage());
}

//Purchased-Unpurchased handling
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['item_id']) && isset($_POST['purchased'])) {
    $item_id = $_POST['item_id'];
    $purchased = $_POST['purchased'] === '1' ? 1 : 0;

    //SECURE: Update purchase status using a prepared statement, verification that gift belongs to the user ID currently logged in
    $updateSql = "UPDATE wishlist_items 
                  SET purchased = :purchased 
                  WHERE id = :item_id
                  AND wishlist_id IN (SELECT id FROM wishlists WHERE user_id = :user_id)";

    //Purchased items status update handling            
    try {
        
        //Prepare the SQL statement 
        $updateStmt = $pdo->prepare($updateSql);

        //Execute the statement using the values
        $updateStmt->execute([
            ':purchased' => $purchased,
            ':item_id' => $item_id,
            ':user_id' => $user_id,
        ]);

        $message = "Purchase status updated successfully!";
    } catch (PDOException $e) {
        $message = "Sorry! Failed to update purchase status, please try again.";
        //Log the error 
        error_log($e->getMessage());
    }

   }

    //Delete from wishlist item handling
    if ($_SERVER["REQUEST_METHOD"] == "POST"
    && isset($_POST['delete_item_id'])) {

    $delete_item_id = $_POST['delete_item_id'];

    //SECURE Delete gifts using prepared statement, verification that gift belongs to the user ID currently logged in
    $deleteSql = "DELETE FROM wishlist_items
                  WHERE id = :item_id
                  AND wishlist_id IN (SELECT id FROM wishlists WHERE user_id = :user_id)";

    try {
        //Prepare the SQL statement 
        $deleteStmt = $pdo->prepare($deleteSql);

        //Execute the statement with the values
        $deleteStmt->execute([
            ':item_id' => $delete_item_id,
            ':user_id' => $user_id
        ]);

        $message = "Gift deleted successfully!";

    } catch (PDOException $e) {

        $message = "Sorry! Failed to delete the gift.";
        //Log the error 
        error_log($e->getMessage());
    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>View Wishlists</title>
</head>
<body>
<h1>Christmas Wishlists</h1>

<form method="GET" action="view-wishlist.php"
<label for="search">Search Wishlists:</label>
<input type="text"
           id="search"
           name="search"
           placeholder="Enter wishlist title">

    <button type="submit">Search</button>

</form>

<!-- SECURE: Prevent Reflected XSS by encoding URL input before displaying -->
<?php if (!empty($search)): ?>

    <p>
        Search results for: <?php echo htmlspecialchars ($search, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');  ?>
    </p>

<?php endif; ?>

<?php if (!empty($message)): ?>

    <p><?php echo $message; ?></p>

    <?php endif; ?>

<?php if (empty($wishlists)): ?>

    <p>There are no wishlists yet, Create one to see it here!</p>

    <?php else: ?>

        <?php foreach ($wishlists as $wishlist): ?>
            
            <!--SECURE prevention of Stored XSS by encoding user generated content-->
            <h2><?php echo htmlspecialchars ($wishlist['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h2>
            <p><?php echo htmlspecialchars ($wishlist['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>

            <h3>Gifts in this Wishlist:</h3>

            <?php

            //Get the gifts belonging to this wishlist
            $wishlist_id = $wishlist['id'];

            //SECURE: Retrieve wishlist items using a prepared statement
            $itemSql = "SELECT * FROM wishlist_items
            WHERE wishlist_id = :wishlist_id";

            //Prepare the SQL statement 
            $itemStmt = $pdo->prepare($itemSql);

            //Execute statement with the wishlist ID
            $itemStmt->execute([
                ':wishlist_id' => $wishlist_id
            ]);


            $items = $itemStmt->fetchAll(PDO::FETCH_ASSOC);

            ?>

            <?php if (empty($items)): ?>
                <p>No gifts in this wishlist yet.</p>

            <?php else: ?>

                <?php foreach ($items as $item): ?>
                    <!-- SECURE: Prevention of Stored XSS by encoding gift names and descriptions -->
                    <h4><?php echo htmlspecialchars ($item['gift_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h4>
                    <p><?php echo htmlspecialchars ($item['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
                    <p>Price: <?php echo $item['price'] !== null ? '€' . htmlspecialchars((string)$item['price'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : 'Not specified'; ?></p>

                    <?php if ($item['purchased']): ?>
                        <p>Status: Purchased</p>

                    <form method="POST" action="view-wishlist.php">
                        <input type="hidden" name="item_id"
                                 value="<?php echo $item['id']; ?>">

                        <input type ="hidden" name="purchased" value="0">

                        <button type="submit">Mark as Not Purchased</button>
                </form>

                    <?php else: ?>

                        <p>Status: Not Purchased</p>

                        <form method="POST" action="view-wishlist.php">
                            <input type="hidden" name="item_id"
                                   value="<?php echo $item['id']; ?>">

                            <input type ="hidden" name="purchased" value="1">

                            <button type="submit">Mark as Purchased</button>
                        </form>
                        <br></br>
                        <form method="POST" action="view-wishlist.php">
                            <input type="hidden" name="delete_item_id"
                                   value="<?php echo $item['id']; ?>">

                            <button type="submit">Delete Gift</button>

                        <?php endif; ?>

                    <hr>

                            <?php endforeach; ?>

            <?php endif; ?>

        <?php endforeach; ?>

    <?php endif; ?>

    <p><a href="create-wishlist.php">Create a New Wishlist</a></p>
    <p><a href="add-wishlist-item.php">Add a Gift to a Wishlist</a></p>
    <p><a href="dashboard.php">Back to Dashboard</a></p>

<!-- SECURE: Prevent DOM Based XSS by using textContent instead of innerHTML -->

<div id="welcome-message"></div>

<script>

    //Retrieve and decode the URL fragment
    const userInput = decodeURIComponent(window.location.hash.substring(1));

    //SECURE: Display user input as text rather that interpreting as HTML
    document.getElementById("welcome-message").textContent = userInput;
</script>

</body>
</html>