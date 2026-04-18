<?php 
session_start();
include "../functions.php";
include "../connection.php";


if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $name = test_input($_POST['name']);
    //$staff_id = test_input($_POST['staff_id']);
    $password = test_input($_POST['password']);
   
   
    $namer = mysqli_real_escape_string($conn, $name);
    //$staffId = mysqli_real_escape_string($conn, $staff_id);
    $pass = mysqli_real_escape_string($conn, $password);

    $_SESSION['name'] = $namer;
  
    if (!$conn){
        echo "Connection lost<br> try again later..." .mysqli_error();
        die;
    }
    if (!preg_match("/(.|\s)*\S(.|\s)*/", $password)) {

        echo "Error: Password cannot have blank or white spaces.";

        die();
        if (empty($pass)){
            echo "password empty!";
            die();
        }
    }
                   
    date_default_timezone_set('Africa/Lagos');
    $today = date("Y-m-d");
    
    //   //verify if student exist  exist... using ajax
    //   $verify = $conn-> query("SELECT * FROM user_table WHERE name = '$namer'");
    //   if (mysqli_num_rows($verify) == 0){
    //     $result = mysqli_fetch_assoc();
    //     header('Content-Type: application/json');
    //     echo json_encode([
    //         'results' => $result
    //     ]);
    //   }



    if (!empty($namer)  && !empty($pass)){
        
        //cant login twice
            $runs = $conn-> query ("SELECT * FROM user_table WHERE name = '$namer'");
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
              

          //check if admin exist 
          $checker = $conn->query("SELECT * FROM user_table WHERE name = '$namer' ");
          if ($checker -> num_rows > 0){
            $passworded = $checker-> fetch_assoc()['password'];

                        //verify password
                        $passy =  password_verify($pass, $passworded);

                           
                         

                        if ($passy == $password){

                            //check if admin exist 
                                       $check = $conn->query("SELECT * FROM user_table WHERE name = '$namer' ");
                                     
                                       $session_id = session_id();
                                        $_SESSION['session_id'] = $session_id;
                               if (($check-> num_rows === 1)){
                                         $update = $conn->query( "UPDATE user_table SET status='active' , logged_in='online', session_token = '$session_id' WHERE name='$namer'");
                                             echo "<script>alert('Login successful! Today is $today');</script>";
                                            echo "<script>window.location.href='../../html/usr_portal.html';</script>";
           
                                   
                               }
                         } else{
                                    echo "<script>alert('Incorrect password!');</script>";
                                    echo "<script>window.location.href='../../html/usr_login.html';</script>";
                         }
          } else {
            echo "<script>alert('Account with name($namer) does not exist!');</script>";
            echo "<script>window.location.href='../../html/usr_login.html';</script>";
          }
    


      
       
       
    } else{
        echo "<script>alert('Input cannot be blank!');</script>";
        echo "<script>window.location.href='../../html/usr_login.html';</script>";
    }


}


?>