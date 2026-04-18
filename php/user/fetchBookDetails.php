<?php
// Example of fetching book details from the database
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bookId = $_POST['bookId'];

    // Connect to the database
    $conn = new mysqli('localhost', 'root', '', 'your_database');
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT title, author, description FROM books WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $bookId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $book = $result->fetch_assoc();
        echo json_encode($book);
    } else {
        echo json_encode(['error' => 'Book not found']);
    }

    $stmt->close();
    $conn->close();
}
?>
