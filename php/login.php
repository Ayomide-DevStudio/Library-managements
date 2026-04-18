<?php 
session_start();
include "functions.php";
include "connection.php";


if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $name = test_input($_POST['name']);
    //$staff_id = test_input($_POST['staff_id']);
    $password = test_input($_POST['password']);
   
   
    $namer = mysqli_real_escape_string($conn, $name);
    //$staffId = mysqli_real_escape_string($conn, $staff_id);
    $pass = mysqli_real_escape_string($conn, $password);
  
    if (!$conn){
        echo "Connection lost<br> try again later..." .mysqli_error();
        die;
    }
    if (!preg_match("/(.|\s)*\S(.|\s)*/", $password)) {

        echo "Error: Password cannot have blank or white spaces.";

        die();
        if (empty($pass) && empty($pass1)){
            echo "password empty!";
            die();
        }
    }
                   
    date_default_timezone_set('Africa/Lagos');
    $today = date("Y-m-d");
      //verify if staffid exist... using ajax
    if (!empty($namer)  && !empty($pass)){
        
        //cant login twice
            $runs = $conn-> query ("SELECT * FROM admin WHERE name = '$namer'");
                if ($runs-> num_rows > 0){

                    $roqs = $runs -> fetch_assoc();
                     $_SESSION['count'] = 0;
                          if ($roqs['status'] == 'active' && $roqs['logged_in'] == 'online'){
                                $_SESSION['message'] = "You have logged in from another device.<br>NO MORE SESSION IS ALLOWED FOR $name";
                                $_SESSION['count'] = $_SESSION['message'];
                                echo '
                                <script type="text/javascript">
                                window.top.location.href = "error.php";
                                </script>
                                ';
                            }
                            $_SESSION['count']++;
                            if ($_SESSION['count'] >=3){
                                    //check if user is valid but didnt logged out well
                                if ($roqs['logged_in'] == 'online'){
                        
                                    $_SESSION['message'] = "Didn't logout last time!!!<br><hr><a href='logout.php'>Click to Logout successfully<hr><br><br></a>";
                                    header("Location: error.php");
                                    exit();
                        
                                }
                            }
                }
              
        echo $_SESSION['count'];

          //check if admin exist 
          $checker = $conn->query("SELECT * FROM admin WHERE name = '$namer' ");
          if ($checker -> num_rows > 0){
            $passworded = $checker-> fetch_assoc()['password'];

                        //verify password
                        $passy =  password_verify($pass, $passworded);

                            $_SESSION['name'] = $namer;
                // //check using session token to see if user wants to login twice
                //         $session = $conn ->query("SELECT session_token FROM admin WHERE name = '$namer'");
                //         if ($session -> num_rows > 0){
                //             $sessions = $session->fetch_assoc();
                //             if ($sessions['session_token'] == 0){
                //                     // Update the session identifier and increment the login count in the database
                //                         $session_id = session_id();
                //                         $_SESSION['login_time'] = time();
                //                         $update = query("INSERT INTO admin(session_token) VALUES('$session_id')");
                //             } else{
                //                 // if (isset($_SESSION['name'])) {
                //                 //     $current_session_id = session_id();
                //                 //     $names = $_SESSION['name'];
                                    
                //                 //     // Query to check for existing sessions in the database
                //                 //     $query = "SELECT session_token FROM admin WHERE name = ? AND session_token  != ?";
                //                 //     $stmt = mysqli_prepare($conn, $query);
                //                 //     mysqli_stmt_bind_param($stmt, "ss", $names, $current_session_id);
                //                 //     mysqli_stmt_execute($stmt);
                //                 //     $result = mysqli_stmt_get_result($stmt);
                                
                //                 //     if (mysqli_num_rows($result) > 0) {
                //                 //         $_SESSION['message'] = "You have already logged in from another device. No more sessions allowed for now!";
                //                 //         header("Location: error.php");
                //                 //         exit();
                //                 //     }
                //                 // }
                //             }
                //         }
                        
                 //set session 
            //    else{

            //     }

                        if ($passy == $password){

                            //check if admin exist 
                                       $check = $conn->query("SELECT * FROM admin WHERE name = '$namer' ");
                                     
                                       $session_id = session_id();
                                        $_SESSION['session_id'] = $session_id;
                                        $_SESSION['role'] = 'Admin';
                                        
                               if (($check-> num_rows === 1)){
                           $update = $conn->query( "UPDATE admin SET status='active' , logged_in='online', session_token = '$session_id' WHERE name='$namer'");
                                   echo "<script>alert('Login successful! Today is $today');</script>";
                                   echo "<script>window.location.href='../html/admin_portal.html';</script>";
           
                                   
                               }
                         } else{
                                    echo "<script>alert('Incorrect password!');</script>";
                                    echo "<script>window.location.href='../html/admin_login.html';</script>";
                         }
          } else {
            echo "<script>alert('Account with name($namer) does not exist!');</script>";
            echo "<script>window.location.href='../html/admin_login.html';</script>";
          }
    


      
       
       
    } else{
        echo "<script>alert('Input cannot be blank!');</script>";
        echo "<script>window.location.href='../html/admin_login.html';</script>";
    }


}


?>