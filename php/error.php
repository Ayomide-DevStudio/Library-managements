<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
            background-color: #f2f2f2;
        }
        .message {
            background: #ffdddd;
            color: #d8000c;
            border: 1px solid #d8000c;
            border-radius: 5px;
            padding: 20px;
            display: inline-block;
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
    </style>
    <style>
        /* Responsive design for notifications */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .popup {
            background: white;
            border-radius: 10px;
            padding: 20px;
            width: 90%;
            max-width: 500px;
            margin: 0 auto;
            position: relative;
        }

        .popup h2 {
            margin-top: 0;
        }

        .popup .close {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 24px;
            text-decoration: none;
        }

        .btn-primary-soft {
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
        }

        @media (max-width: 600px) {
            .popup {
                width: 95%;
            }
        }

        @media (min-width: 600px) and (max-width: 900px) {
            .popup {
                width: 80%;
            }
        }

        @media (min-width: 900px) {
            .popup {
                width: 60%;
            }
        }
    </style>
</head>
<body>
<div id="popup1" class="overlay">
        <div class="popup">
            <center>
                <?php
                    if (isset($_SESSION['message'])) {
                        echo '<div class="message">';
                        echo $_SESSION['message'];
                        echo '<br><a href="../html/admin_login.html">Try again</a>'; 
                        echo '</div>';
                        unset($_SESSION['message']);
                    }else{
                        $msg = "Big error";
                        echo $msg.'<br><a href="../html/admin_login.html">Try again</a>'; 
                    }
                    if (isset($_SESSION['message'])) {
                        echo "<script>alert('" . $_SESSION['message'] . "');</script>";
                        unset($_SESSION['message']); 
                    }
                    if (isset($_SESSION['message1'])) {
                        echo "<script>alert('" . $_SESSION['message1'] . "');</script>";
                        echo" <script>window.location.href = '../html/add_book.html' ;</script>";
                        unset($_SESSION['message']); 
                    }
                    if (isset($_SESSION['message2'])) {
                        echo "<script>alert('" . $_SESSION['message2'] . "');</script>";
                        echo" <script>window.location.href = 'account.php';</script>";
                        unset($_SESSION['message']); 
                    }

                ?>
            </center>
        </div>
    </div>
  
    
</body>
</html>
