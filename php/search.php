<?php
include "connection.php"; 
include "if_login.php";

// Check if a search term is provided
if (isset($_GET['query']) && isset($_GET['type'])) {
    $query = mysqli_real_escape_string($conn, (test_input($_GET['query'])));
    $type = $_GET['type'];

    if (!$conn){
        echo "Connection lost try again later...<br>" .mysqli_error();
        die;
    }
    if ($type === 'students') {
        $sql = "SELECT name FROM students WHERE name LIKE '%$query%'";
    } else if ($type === 'books') {
        $sql = "SELECT Bookname FROM book_library WHERE Bookname LIKE '%$query%'";
    } else {
        echo json_encode([]);
        exit();
    }

    $result = mysqli_query($conn, $sql);

    if ($result) {
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        echo json_encode($data);
    } else {
        echo json_encode([]);
    }
} else {
    echo json_encode([]);
}

mysqli_close($conn);
?>
