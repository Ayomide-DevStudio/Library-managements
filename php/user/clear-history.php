

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/clear.css">
    <title>Clear Carted Books</title>
</head>
<body>

<div class="clear">
    <h2 >Clear Carted Books</h2>
    <a class="close" href="../../html/usr_portal.html">&times;</a>
</div>

    <form method="post" action="">
        <label for="datetime">Choose a date and time:</label>
        <input type="datetime-local" id="datetime" name="datetime" required><br><br>

        <label for="clearBefore">Clear books:</label>
        <select id="clearBefore" name="clearBefore" required>
            <option value="1">Before the selected date/time</option>
            <option value="0">After the selected date/time</option>
        </select><br><br>

        <input type="submit" name="clearCart" value="Clear Cart">
    </form>

    <?php
    if (isset($_POST['clearCart'])) {
        // Include the function file
        include 'clear_cart_function.php'; // Make sure the function is saved in this file
        
        // Get the input values from the form
        $dateTime = $_POST['datetime'];
        $clearBefore = $_POST['clearBefore'];

        // Call the function to clear the carted books
        clearCartedBooksByDate($clearBefore, $dateTime);
    }
    ?>

</body>
</html>
