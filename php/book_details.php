<?php
include "connection.php";

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get book name from query parameters
$bookName = isset($_GET['name']) ? mysqli_real_escape_string($conn, $_GET['name']) : '';

// Define query to fetch book details
$sql = "
    SELECT Bookname, Authorname, Authorname2, Coursetitle,tags 
    FROM book_library
    WHERE Bookname = '$bookName'
";

// Execute the query
$result = mysqli_query($conn, $sql);

// Check if there is a result
if (mysqli_num_rows($result) > 0) {
    $book = mysqli_fetch_assoc($result);
    // Return the data as a JSON response
    header('Content-Type: application/json');
    echo json_encode($book);
} else {
    // If no book found, return an empty response
    echo json_encode(null);
}

// Close the database connection
mysqli_close($conn);
?>
