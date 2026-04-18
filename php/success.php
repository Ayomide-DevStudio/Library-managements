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
//         $success_type = $_GET['type'];
//         //generate appropriate success msg
//         switch ($success_type) {
//             case 'appointment';
//                 $message = "Appointment Request For Patients Has Been Submitted Successfully!, <p>Weldone Nurse!</p> ";
//                 break;
//             case 'update';
//                 $message = "Patient's Profile Updated successfully !";
//                 break;
//             case 'discharge';
//                 $message = "Patient discharged successfully!";
//                 break;
//             case 'admit';
//                 $message = "<h1>Patient has been Admitted successfully!</h1>";
//                 break;
//             case 'treatment';
//                 $message = "<h1>Treatment appointment successfully scheduled!</h1>";
//                 break;
//             case 'treatment_appointment';
//                 $message = "<h1>Patient treatment appointment has been submitted successfully!</h1>";
//                 break;
//             case 'suspended';
//                 $message = "<h1>Your account has been temporarily suspended!</h2>,<h3>due to failed attempt to select appropriate designation.</h3> <p>click to <a href='../staff_login.php'>login</a></p>";
//             default;
//     $message = "Successfully done";
//     break;
// }
                
                    if (isset($_SESSION['message1'])) {
                        echo "<script>alert('" . $_SESSION['message1'] . "');</script>";
                        echo" <script>window.location.href = '../html/add_book.html' ;</script>";
                        unset($_SESSION['message']); // Clear the message after displaying
                    }

                ?>
            </center>
        </div>
    </div>
  
    
</body>
</html>
