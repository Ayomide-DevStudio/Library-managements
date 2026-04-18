<?php
// // Simulated book and student data (In real case, you would fetch this from a database)
// $books = [
//     ["title" => "Book 1", "author" => "Author 1", "coverUrl" => "images/book1.jpg"],
//     ["title" => "Book 2", "author" => "Author 2", "coverUrl" => "images/book2.jpg"],
//     // Add more books here
// ];

// $students = [
//     ["name" => "Student 1", "registrationNumber" => "STU001"],
//     ["name" => "Student 2", "registrationNumber" => "STU002"],
//     // Add more students here
// ];

// // Respond with JSON data
// header('Content-Type: application/json');
// echo json_encode([
//     'books' => $books,
//     'students' => $students
// ]);

include "connection.php";
include "if_login.php";

$select =$conn->query("SELECT * FROM user_table ");
 // Check if query execution was successful
if (!$select) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Query execution failed']);
    exit();
}
if ($select-> num_rows > 0 ){

    $students = [];

        while ($row = $select->fetch_assoc()) {
            $name = test_input(htmlspecialchars($row['name']));
            $email = test_input(htmlspecialchars($row['email']));
            $stuID = test_input(htmlspecialchars($row['student_id']));
           
            $students[] = [
               [ 'name' => $name],
                ['email' => $email],
                ['Studentid' => $stuID],
            ];
        }


}


$selecter =$conn->query("SELECT * FROM book_library ");
 // Check if query execution was successful
if (!$selecter) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Query execution failed']);
    exit();
}
if ($selecter-> num_rows > 0 ){

    $books = [];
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


}




        // Respond with JSON data
        header('Content-Type: application/json');
        echo json_encode([
            'books' => $books,
            'students' => $students
        ]);
