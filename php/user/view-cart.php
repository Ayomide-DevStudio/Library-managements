<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carted Books</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f0f0f0;
        }
        .book-list {
            width: 60%;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .book-item {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #ccc;
        }
        .book-item:last-child {
            border-bottom: none;
        }
        .book-name {
            font-size: 1.2em;
        }
        .added-on {
            font-size: 0.9em;
            color: #888;
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>
<a class="close" href="../../html/usr_portal.html">&times;</a>
<a href="clear-history.php">Clear History</a>
    <div class="book-list">
        <h2>Your Carted Books</h2>
        <?php include 'display_cart.php'; ?>
    </div>
    

</body>
</html>
