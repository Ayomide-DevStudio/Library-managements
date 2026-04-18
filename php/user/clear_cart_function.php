<?php

// Include necessary files
include "../connection.php"; 
include "../if_login.php"; 

// Function to clear carted books before or after a specific date/time
function clearCartedBooksByDate($clearBefore, $dateTime) {
    global $conn; // Use the global $conn variable from connection.php
    
    // Sanitize input to prevent SQL injection
    $dateTime = mysqli_real_escape_string($conn, $dateTime);

    // Determine the query based on whether the user wants to clear books before or after the date
    if ($clearBefore) {
        // Clear books added before the specified date/time
        $query = "DELETE FROM booklist WHERE createdON < '$dateTime'";
    } else {
        // Clear books added after the specified date/time
        $query = "DELETE FROM booklist WHERE createdON > '$dateTime'";
    }

    // Execute the query
    if (mysqli_query($conn, $query)) {
        $_SESSION['Cmessage'] = "Carted books cleared successfully.!";
        echo '
        <script type="text/javascript">
        window.top.location.href = "success.php";
        </script>
        ';
        exit();
    } else {
        $_SESSION['Cmessage'] = "Error clearing carted books: " . mysqli_error($conn);
        echo '
        <script type="text/javascript">
        window.top.location.href = "error.php";
        </script>
        ';
        exit();
    }

    // Close the connection (optional if the connection persists for other operations)
    // mysqli_close($conn); 
}



?>
