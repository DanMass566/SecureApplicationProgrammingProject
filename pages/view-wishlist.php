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

//DELIBERATELY INSECURE: REFLECTED XSS VULNERABILITY: Get search input from URL 
$search = $_GET['search'] ?? '';

//DELIBERATELY INSECURE: SQL INJECTION VULNERABILITY: User input is directly included in SQL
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

//Purchased-Unpurchased handling
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['item_id']) && isset($_POST['purchased'])) {
    $item_id = $_POST['item_id'];
    $purchased = $_POST['purchased'] === '1' ? 1 : 0;

    //DELIBERATELY INSECURE: SQL INJECTION VULNERABILITY: User input is directly included in SQL
    $updateSql = "UPDATE wishlist_items 
                  SET purchased = '$purchased' 
                  WHERE id = '$item_id'";

    //Purchased items status update handling            
    try {
        $pdo->exec($updateSql);
        $message = "Purchase status updated successfully!";
    } catch (PDOException $e) {
        $message = "Sorry! Failed to update purchase status, please try again.";
        error_log($e->getMessage());
    }

   }

       //Delete from wishlist item handling
    if ($_SERVER["REQUEST_METHOD"] == "POST"
    && isset($_POST['delete_item_id'])) {

    $delete_item_id = $_POST['delete_item_id'];

    // DELIBERATELY INSECURE: Direct SQL interpolation
    $deleteSql = "DELETE FROM wishlist_items
                  WHERE id = '$delete_item_id'";

    try {

        $pdo->exec($deleteSql);

        $message = "Gift deleted successfully!";

    } catch (PDOException $e) {

        $message = "Sorry! Failed to delete the gift.";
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

<!-- DELIBERATELY INSECURE: REFLECTED XSS VULNERABILITY: $search is deliberately unencoded -->
<?php if (!empty($search)): ?>

    <p>
        Search results for: <?php echo $search; ?>
    </p>

<?php endif; ?>

<?php if (!empty($message)): ?>

    <p><?php echo $message; ?></p>

    <?php endif; ?>

<?php if (empty($wishlists)): ?>

    <p>There are no wishlists yet, Create one to see it here!</p>

    <?php else: ?>

        <?php foreach ($wishlists as $wishlist): ?>
            
            <!--DELIBERATELY INSECURE: STORED XSS VULNERABILITY: Information retrieved from the database is directly echoed to the page without encoding -->
            <h2><?php echo $wishlist['title']; ?></h2>
            <p><?php echo $wishlist['description']; ?></p>

            <h3>Gifts in this Wishlist:</h3>

            <?php

            //Get the gifts belonging to this wishlist
            $wishlist_id = $wishlist['id'];

            //DELIBERATELY INSECURE
            $itemSql = "SELECT * FROM wishlist_items
            WHERE wishlist_id = '$wishlist_id'";

            $itemResult = $pdo->query($itemSql);

            $items = $itemResult->fetchAll(PDO::FETCH_ASSOC);

            ?>

            <?php if (empty($items)): ?>
                <p>No gifts in this wishlist yet.</p>

            <?php else: ?>

                <?php foreach ($items as $item): ?>
                    <!-- DELIBERATELY INSECURE -->
                    <h4><?php echo $item['gift_name']; ?></h4>
                    <p><?php echo $item['description']; ?></p>
                    <p>Price: <?php echo $item['price'] ? '€' . $item['price'] : 'Not specified'; ?></p>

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

<!-- DELIBERATELY INSECURE: DOM-BASED XSS -->

<div id="welcome-message"></div>

<script>
    // Retrieve and decode the URL fragment
    const userInput = decodeURIComponent(window.location.hash.substring(1));
    console.log("URL input received:", userInput);

    // DELIBERATELY INSECURE: DOM-based XSS
    document.getElementById("welcome-message").innerHTML = userInput;
</script>

</body>
</html>