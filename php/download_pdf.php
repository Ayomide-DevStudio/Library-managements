<?php

include 'connection.php'; 
include 'if_login.php'; 

if (isset($_GET['book_name'])) { // Changed book_id to book_name as per your query
    $bookName = $_GET['book_name']; // Capture the book name from the GET request

    // Prepare the query to get the PDF file data
    $sql = "SELECT course FROM pdf_data WHERE bookname = ?"; // Changed to fetch only the required column
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        // Bind the parameter (bookname)
        mysqli_stmt_bind_param($stmt, 's', $bookName);
        
        // Execute the statement
        mysqli_stmt_execute($stmt);
        
        // Bind the result (pdf_data)
        mysqli_stmt_bind_result($stmt, $pdfData);
        
        // Fetch the result
        if (mysqli_stmt_fetch($stmt)) {
            // If pdf data is found, serve it as a file download
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $bookName . '.pdf"'); // Use book name in file name
            echo $pdfData;
        } else {
            echo "Error: No PDF found for this book.";
        }

        // Close the prepared statement
        mysqli_stmt_close($stmt);
    } else {
        echo "Error: SQL statement preparation failed.";
    }
} else {
    echo "Error: No book name provided.";
}

// Close the database connection
mysqli_close($conn);
?>
