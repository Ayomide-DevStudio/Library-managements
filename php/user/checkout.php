<?php
include "../if_login.php"; 
include "../connection.php"; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get cart data from POST
    $cartData = json_decode($_POST['cart'], true);

    if (is_array($cartData) && !empty($cartData)) {
        // Process the cart items
        foreach ($cartData as $item) {
            echo 'Book: ' . htmlspecialchars($item['name']) . ' - $' . number_format($item['price'], 2) . '<br>';
            // You can add logic to update the database or proceed with the checkout
           $name = $_SESSION['name'];
           $book = $item['name'];
           $booker = [$book];
           $sel =$conn->query("SELECT * FROM user_table WHERE name = '$name'");
           $email = $sel->fetch_assoc()["email"];
           foreach($booker as $books){
            $save = "INSERT INTO booklist (name, email,book_name) VALUES('$name','$email','$books')";
            mysqli_query($conn, $save);
            if ( mysqli_query($conn, $save)){
                $_SESSION['Bmessage'] = "Booklist saved successfully";
                echo '
                <script type="text/javascript">
                window.top.location.href = "success.php";
                </script>
                ';
                exit();
            }
           }
       

        }
    } else {
        echo "Cart is empty!";
    }
} else {
    echo "Invalid request!";
}
?>
