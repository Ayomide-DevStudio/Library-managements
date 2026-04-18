<?php
include "../if_login.php"; 
include "../connection.php"; 
date_default_timezone_set('Africa/Lagos');



error_log("Error from Database");
// Turn off error display
ini_set('display_errors', 0);
$name = $_SESSION['name'];
// Start output buffering to prevent accidental output before headers
ob_start();

// Check connection
if (!$conn) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Database connection failed']);
    ob_end_flush();
    exit();
}

// SQL query to fetch available books
$sql = "
    SELECT 
        Bookcode, 
        Bookname, 
        Authorname, 
        Authorname2, 
        Coursetitle, 
        Tags 
    FROM book_library 
    WHERE status = 'available'
";

// Execute the query
$result = mysqli_query($conn, $sql);

// Check if query execution was successful
if (!$result) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Query execution failed']);
    ob_end_flush();
    exit();
}

// Check if any rows were returned
$books = [];
if (mysqli_num_rows($result) > 0) {
    // Fetch all rows as an associative array
    while ($row = mysqli_fetch_assoc($result)) {
        $books[] = [
            'bookCode' => htmlspecialchars($row['Bookcode']),
            'bookName' => htmlspecialchars($row['Bookname']),
            'authorName' => htmlspecialchars($row['Authorname']),
            'authorName2' => htmlspecialchars($row['Authorname2']),
            'tags' => htmlspecialchars($row['Tags']),
        ];
    }
} else {
    echo "No result found";
}

// Close the database connection
mysqli_close($conn);

// Flush output buffer
ob_end_flush();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add to Cart</title>
    <link rel="stylesheet" href="../../css/add.css">
</head>
<body>
    <div class="clear">
            <div style="position: fixed; font-size: 28px;">
                <a class="close" href="../../html/usr_portal.html">&times;</a>
            </div>
            <h1>Books</h1>
        </div>
        <div class="container">
          
        <div class="products">
            <?php if (!empty($books)): ?>
                <?php foreach ($books as $book): ?>
                    <div class="product">
                        <h3><?php echo $book['bookName']; ?></h3>
                        <p>Book code: <?php echo $book['bookCode']; ?></p>
                        <p>Author name:<?php echo $book['authorName']; ?></p>
                        <p>Tags: <?php echo $book['tags']; ?></p>
                        <button class="add-to-cart" 
                                data-id="<?php echo $book['bookCode']; ?>" 
                                data-name="<?php echo $book['bookName']; ?>">
                            Add to Cart
                        </button>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No books available.</p>
            <?php endif; ?>
        </div><br><br>
        <a href="view-cart.php">Click to view Cart</a>
        <h2>Book Cart</h2>
        <div id="cart">
            <p>Your cart is empty.</p>
        </div>

        <form id="checkout-form" action="checkout.php" method="POST">
            <input type="hidden" name="cart" id="cart-input">
            <button type="submit" id="checkout-btn" disabled>Save to booklist</button>
        </form>
    </div>

    <script src="../../js/add.js"></script>
</body>
</html>
