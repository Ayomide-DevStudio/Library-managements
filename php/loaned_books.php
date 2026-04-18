<?php
// Simulating data from a database query
$loanedBooks = [
    [
        'bookName' => 'JavaScript: The Good Parts',
        'bookCode' => 'JS123',
        'cover' => 'images/js_book.jpg',
        'loanedTo' => 'John Doe',
        'loanedOn' => '2024-09-20',
        'returnDate' => '2024-09-30',
        'tags' => 'JavaScript, Programming',
    ],
    [
        'bookName' => 'PHP for Beginners',
        'bookCode' => 'PHP456',
        'cover' => 'images/php_book.jpg',
        'loanedTo' => 'Jane Smith',
        'loanedOn' => '2024-09-25',
        'returnDate' => '2024-10-05',
        'tags' => 'PHP, Web Development',
    ],
    // Add more loaned books as needed
];

// Send JSON response
header('Content-Type: application/json');
echo json_encode($loanedBooks);
