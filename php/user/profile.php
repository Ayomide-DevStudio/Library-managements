<?php
include "../connection.php";
include "if_login.php";

if($_POST){
    $change = $_POST['change'];
    switch ($change){
            case 'change':
                    echo'
                    <div id="popup1" class="overlay">
                    <div class="popup">
                        <center>
                                <!-- Form  -->
                                <a class="close" href="profile.php">&times;</a>
                                    <h1 id="title">Change Password</h1>
                                    <form id="book-form" method="POST" action="change_pass.php" enctype="multipart/form-data">
                                    <p>Fill your details </p>

                                    <input id="email" name="myEmail" type="email" placeholder="Email" required>
                                    
                                    <input id="pass1" name="myOldpass" type="password" placeholder="Prev. password" required>

                                    <input id="pass2" type="password" name="myNewpass" placeholder="New password" required>
                            
                                    <!-- Submit Button -->
                                    <button id="submit" type="submit">Change</button>
                                    </form>
                        </center>
                        <br><br>';
                   
                    echo '
                    </div>
                    </div>
                    ';
                break;
                case 'edit':
                    echo '
                    <div id="popup1" class="overlay">
                    <div class="popup">
                        <center>
                            <!-- Form  -->
                            <a class="close" href="profile.php">&times;</a>
                            <h1 id="title">Edit My Profile</h1>
                            <form id="book-form" method="POST" action="edit_profile.php" enctype="multipart/form-data">
                                <p>Fill your details</p>
            
                                <input id="email" name="Email" type="email" placeholder="Change Email" required>
            
                                <input id="pass1" name="Name" type="text" placeholder="Change Name" required>
            
                                <!-- Submit Button -->
                                <button id="submit" type="submit">Change</button>
                            </form>
                        </center>
                        <br><br>
                    ';
            
                                       
                                        
                    echo '
                    </div>
                    </div>
                    ';
                    break;
                    
    }
    if (isset($_SESSION['msg1'])) {
        $msg1 = urlencode($_SESSION['msg1']);
        echo "<script>alert('" . $msg1. "');</script>";
    }
}






?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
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
            /* Form styling */
        form {
        background-color: rgba(255, 255, 255, 0.1);
        padding: 30px;
        border-radius: 10px;
        width: 45%;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.5);
        }

        form label {
        font-size: 16px;
        margin-top: 10px;
        }

        form input, form select {
        width: 70%;
        padding: 12px;
        margin: 8px 0;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 16px;
        }

        form textarea {
        resize: vertical;
        height: 100px;
        }

        form button#submit {
        background-color: #2980b9;
        color: white;
        padding: 14px 20px;
        margin-top: 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 18px;
        }

        form button#submit:hover {
        background-color: #e67e22;
        transition: background-color 0.7s;
        }
        form button#submit:active{
            opacity: 0.5;
        }
    </style>
</head>
<body>
   
    <div style="position: fixed; font-size: 28px;">
        <a class="close" href="../../html/usr_portal.html">&times;</a>
    </div>
<?php ?>
<img src="../../html/user2.png">
<h1>My Profile</h1>
            <center>
                <form method="POST">
                    <label for="sel ">Select Action:</label>
                    <select id="sel" name="change">
                        <option value="change">Change My Password</option>
                        <option value="edit">Edit My Profile</option>
                    </select>
                    <button id="submit" type="submit">Go</button>
                </form>
            </center>
  <?php 

  ?>
    
</body>
</html>
