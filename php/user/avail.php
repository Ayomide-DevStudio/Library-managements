<?php
include "if_login.php"; 
include "../connection.php"; 
date_default_timezone_set('Africa/Lagos');


error_log("Error from Database");
// Turn off error display
ini_set('display_errors', 0);

// Start output buffering to prevent accidental output before headers
ob_start();

// Assuming you have already established a connection `$conn`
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
if (mysqli_num_rows($result) > 0) {
    $books = [];

    // Fetch all rows as an associative array
    while ($row = mysqli_fetch_assoc($result)) {
        $bookcode = test_input(htmlspecialchars($row['Bookcode']));
        $bookname = test_input(htmlspecialchars($row['Bookname']));
        $authorname = test_input(htmlspecialchars($row['Authorname']));
        $authorname2 = test_input(htmlspecialchars($row['Authorname2']));
        $tags = test_input(htmlspecialchars($row['Tags']));

        $books[] = [
           [ 'bookCode' => $bookcode],
            ['bookName' => $bookname],
            ['authorName' => $authorname],
            ['authorName2' =>  $authorname2],
            ['tags' =>  $tags],
        ];
    }

    // Return the result as JSON
    header('Content-Type: application/json');
    //echo json_encode($books);
    echo json_encode([
        'books' => $books,
    ]);
} else {
    // If no books found, return an empty array
    header('Content-Type: application/json');
    echo json_encode([]);
}

// Close the database connection
mysqli_close($conn);

// Flush output buffer
ob_end_flush();