<?php
include "../if_login.php"; 
include "../connection.php"; 

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$name = $_SESSION['name'];

// Fetch carted books for the logged-in user
$query = "SELECT * FROM booklist WHERE name = '$name' ORDER BY createdON DESC";
$result = mysqli_query($conn, $query);

// Check if the user has any carted books
if (mysqli_num_rows($result) > 0) {
    // Output data for each row
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='book-item'>";
        echo "<span class='book-name'>" . htmlspecialchars($row['book_name']) . "</span>";
        echo "<span class='added-on'>Added on: " . htmlspecialchars($row['createdON']) . "</span>";
        echo "</div>";
    }
} else {
    echo "<p>No books in your cart.</p>";
}

// Close the connection
mysqli_close($conn);
?>
