<?php
session_start();
include 'connection.php';
include 'functions.php';
//reset 
if ($_POST){
    $stu_Pass = mysqli_real_escape_string($conn,test_input($_POST['stu_Pass']));
    $stu_Id = mysqli_real_escape_string($conn,test_input($_POST['stu_Id']));
    $stu_Email = mysqli_real_escape_string($conn,test_input($_POST['stu_Email']));

    if (!$conn){
        $_SESSION['message2'] = "Connection lost<br> try again later..." .mysqli_error();
        echo '
        <script type="text/javascript">
        window.top.location.href = "error.php";
        </script>
        ';
        exit();
    }

    //verifications
    if(!filter_var($stu_Email, FILTER_VALIDATE_EMAIL)){
        $_SESSION['message2'] = "Invalid Email";
        echo '
        <script type="text/javascript">
        window.top.location.href = "error.php";
        </script>
        ';
        exit();
        if (!preg_match("/(.|\s)*\S(.|\s)*/", $stu_Pass)) {

            echo "Error: Password cannot have blank or white spaces.";
    
            die();
            if (empty($stu_Pass)){
                echo "password empty!";
                die();
            }
        }
    }
     //hash password
     $passy = password_hash($stu_Pass, PASSWORD_BCRYPT);
    //check if this student exist yet!
    $confirm = $conn->query("SELECT * FROM user_table WHERE email='$stu_Email' AND student_id='$stu_Id'");
    if ($confirm->num_rows > 0){
        $update = $conn->query( "UPDATE user_table SET password='$passy'  WHERE  email='$stu_Email' AND student_id='$stu_Id' ");

        if (!$update){
            $_SESSION['message2'] = "Error: Couldn't complete task!.....";
            echo '
            <script type="text/javascript">
            window.top.location.href = "error.php";
            </script>
            ';
            exit();
        }else{
            $msg1 = "$stu_Email's password reset was successfully";
        }
    } else{
        $msg = "Invalid Account, check credentials and try again";
    }


}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset student password</title>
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
            border-radius: 5px;
            padding: 20px;
            display: inline-block;
        }
        .message1 {
            background: #ffdddd;
            color: green;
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
        width: 40%;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.5);
        }

        form label {
        font-size: 16px;
        margin-top: 10px;
        }

        form input, form textarea {
        width: 100%;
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
        }
        .toggle{
            display: inline-block;
            cursor: pointer;
            /* margin-left: 5px; */
        }
    </style>
</head>
<body>
<div id="popup1" class="overlay">
        <div class="popup">
            <center>
                       <!-- Form  -->
                       <a class="close" href="../html/admin_portal.html">&times;</a>
                        <h1 id="title">Reset student password</h1>
                        <form id="book-form" method="POST" enctype="multipart/form-data">
                        <p>Fill the details of the Student</p>
                        
                       
                        <label id="name-label" for="book_name">Student Id</label>
                        <input id="book_name" name="stu_Id" type="text" placeholder="Enter student id" required>

                        
                        <label id="name-label" for="author1">Student Email</label>
                        <input id="author1" type="text" name="stu_Email" placeholder="Enter student email" required>

                        <label id="name-label" for="author1">Student New-password</label>
                        <input id="author1" id="stu_Pass" type="password" name="stu_Pass" placeholder="Enter student new password" required>
                        <label id="name-label" for="author1">Show password</label>
                        <input type="checkbox" class="toggle" onclick="togglePassword()">
                

                        <!-- Submit Button -->
                        <button id="submit" type="submit">Reset</button>
                        </form>
            </center><br><br><hr>
            <div class="message">
                <?php if (isset($msg)){echo $msg;} ?>
            </div>
            <div class="message1">
                <?php if (isset($msg1)){echo $msg1;} ?>
            </div>
        </div>
    </div>
    <script>
        // setTimeout(function() {
        //     window.location.href = 'account.php';
        // }, 25000);

        function togglePassword() {
        const passwordField = document.getElementById("stu_Pass");
        const toggleText = document.getElementById("name-label"); 

        if (passwordField.Type === "password") {
            passwordField.Type = "text";
            toggleText.textContent = "Hide password"; 
        } else {
            passwordField.Type = "password";
            toggleText.textContent = "Show password"; 
        }
    }
    </script>
    
</body>
</html>
