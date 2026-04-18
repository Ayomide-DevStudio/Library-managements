<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
            background-color: #f2f2f2;
        }
        .message {
            background: #ffdddd;
            color: green;
            border: 1px solid green;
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
                    if (isset($_SESSION['Smessage'])) {
                        echo '<div class="message">';
                        echo $_SESSION['Smessage'];
                        //echo "<br><script>window.location.href = 'profile.php';</script>";
                        echo "<br><script>  setTimeout(function() {
                                window.location.href = 'profile.php';
                                }, 15000);</script>";
                        echo '</div>';
                        unset($_SESSION['Smessage']);
                    }
                    if (isset($_SESSION['Smessage'])) {
                        echo "<script>alert('" . $_SESSION['Smessage'] . "');</script>";
                        unset($_SESSION['Smessage']); 
                    }


                    //booklist saved
                    if (isset($_SESSION['Bmessage'])) {
                        echo '<div class="message">';
                        echo $_SESSION['Bmessage'];
                        echo "<br><script>  setTimeout(function() {
                                window.location.href = '../../html/usr_portal.html';
                                }, 15000);</script>";
                        echo '</div>';
                        unset($_SESSION['Bmessage']);
                    }
                    if (isset($_SESSION['Bmessage'])) {
                        echo "<script>alert('" . $_SESSION['Bmessage'] . "');</script>";
                        unset($_SESSION['Bmessage']); 
                    }


                    //cart cleared
                    if (isset($_SESSION['Cmessage'])) {
                        echo '<div class="message">';
                        echo $_SESSION['Cmessage'];
                        echo "<br><script>  setTimeout(function() {
                                window.location.href = 'view-cart.php';
                                }, 15000);</script>";
                        echo '</div>';
                        unset($_SESSION['Cmessage']);
                    }
                    if (isset($_SESSION['Cmessage'])) {
                        echo "<script>alert('" . $_SESSION['Cmessage'] . "');</script>";
                        unset($_SESSION['Cmessage']); 
                    }
                ?>
            </center>
        </div>
    </div>
</body>
</html>
