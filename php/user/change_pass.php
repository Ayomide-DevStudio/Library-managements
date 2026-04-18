<?php 
session_start();
include '../connection.php';
include '../functions.php';
 ini_set('display_errors',1);
if ($_POST){
    $myEmail = mysqli_real_escape_string($conn, htmlspecialchars(test_input($_POST['myEmail'])));
    $myOldpass = mysqli_real_escape_string($conn, htmlspecialchars(test_input($_POST['myOldpass'])));
    $myNewpass = mysqli_real_escape_string($conn, htmlspecialchars(test_input($_POST['myNewpass'])));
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
        // validate password
        $pattern = "/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/"; // Updated to require at least 8 characters, 1 letter, and 1 number

         if (!preg_match($pattern, $myNewpass)){
            $_SESSION['Pmessage'] = "Your new password is invalid, password should be at least 8 characters, 1 letter, and 1 number ";
            echo '
            <script type="text/javascript">
            window.top.location.href = "error.php";
            </script>
            ';
            exit();
          
         } 
         if (!preg_match($pattern, $myOldpass)){
            $_SESSION['Pmessage'] = "Your old password is invalid, try again";
            echo '
            <script type="text/javascript">
            window.top.location.href = "error.php";
            </script>
            ';
            exit();
            
         } 
       
            $Email = $conn->query("SELECT * FROM user_table WHERE email='$myEmail'AND name='$name' ");
            if ($Email->num_rows > 0){

                $emaily = $Email->fetch_assoc()['email'];
                
                if ($emaily === $myEmail){

                    //change password
                    $passy = password_hash($myNewpass, PASSWORD_BCRYPT);

                    $oldpass = $conn->query("SELECT * FROM user_table WHERE email='$myEmail' AND name='$name'");
                    if ($oldpass->num_rows > 0){
                        $Oldpass = $oldpass->fetch_assoc()['password'];

                        if (password_verify($myOldpass, $Oldpass)){  // Use password_verify for hashed passwords
                            $change = $conn->query("UPDATE user_table SET password = '$passy' WHERE email='$myEmail' AND name='$name'");
                            if (!$change){
                                $_SESSION['Pmessage'] = "Network error: Couldn't complete task, try again";
                                echo '
                                <script type="text/javascript">
                                window.top.location.href = "error.php";
                                </script>
                                ';
                                exit();
                            } else {
                                $_SESSION['Smessage'] = "Password was changed successfully";
                                echo '
                                <script type="text/javascript">
                                window.top.location.href = "success.php";
                                </script>
                                ';
                                exit();
                            }
                        } else {
                            $_SESSION['Pmessage'] = "Your old password is incorrect!";
                            echo '
                            <script type="text/javascript">
                            window.top.location.href = "error.php";
                            </script>
                            ';
                            exit();
                             
                        }
                    }
                } else {
                    $_SESSION['Pmessage'] = "Your email is incorrect!";
                    echo '
                    <script type="text/javascript">
                    window.top.location.href = "error.php";
                    </script>
                    ';
                    exit();
                   
                }
            } else {
                $_SESSION['Pmessage'] = "No account exists with the credentials provided";
                echo '
                <script type="text/javascript">
                window.top.location.href = "error.php";
                </script>
                ';
                exit();
              
            }
        
    }
}

?>
