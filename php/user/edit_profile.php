<?php 
session_start();
include '../connection.php';
include '../functions.php';
 ini_set('display_errors',1);
if ($_POST){
    $myEmail = mysqli_real_escape_string($conn, htmlspecialchars(test_input($_POST['Email'])));
    $myName = mysqli_real_escape_string($conn, htmlspecialchars(test_input($_POST['Name'])));
    $name = $_SESSION['name'];
   

    //validate email
    if (!filter_var($myEmail, FILTER_VALIDATE_EMAIL)){
        $_SESSION['Pmessage'] = "Invalid email, try again";
        echo '
        <script type="text/javascript">
        window.top.location.href = "error.php";
        </script>
        ';
        exit();
    } else {
     if (empty($myEmail) && empty($myName)){
        $_SESSION['Pmessage'] = "Error: failed to proceed....<br> Input cannot be empty!";
        echo '
        <script type="text/javascript">
        window.top.location.href = "error.php";
        </script>
        ';
        exit();
     }
     if (is_numeric($myName)){
        $_SESSION['Pmessage'] = "Only letters are allowed!";
        echo '
        <script type="text/javascript">
        window.top.location.href = "error.php";
        </script>
        ';
        exit();
     }
       
         

                            $change = $conn->query("UPDATE user_table SET email='$myEmail', name='$myName' WHERE email='$myEmail' AND name='$name'");
                            if (!$change){
                                $_SESSION['Pmessage'] = "Network error: Couldn't complete task, try again";
                                echo '
                                <script type="text/javascript">
                                window.top.location.href = "error.php";
                                </script>
                                ';
                                exit();
                            } else {
                                $_SESSION['Smessage'] = "Changes was made successfully";
                                echo '
                                <script type="text/javascript">
                                window.top.location.href = "success.php";
                                </script>
                                ';
                                exit();
                            }
                        
                    
               
      
        
    }
}

?>
