<?php 
session_start();
include "../functions.php";
include "../connection.php";


if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $name = test_input($_POST['name']);
    $student_id = test_input($_POST['student_id']);
    $password = test_input($_POST['password']);
    $email = test_input($_POST['email']);
    
    $namer = mysqli_real_escape_string($conn, $name);
    $studentId = mysqli_real_escape_string($conn, $student_id);
    $pass = mysqli_real_escape_string($conn, $password);
    $emaily = mysqli_real_escape_string($conn, $email);

    //hash password
    $passy = password_hash($pass, PASSWORD_BCRYPT);


    date_default_timezone_set('Africa/Lagos');
    $today = date("Y-m-d");
      //verify if staffid exist... using ajax
    if (!empty($namer) && !empty($studentId) && !empty($pass) && !empty($emaily)){


        //check if admin exist 
        $check = $conn->query("SELECT * FROM user_table WHERE name = '$namer' || student_id ='$studentId' || email = '$emaily'  ");
        if (mysqli_num_rows($check) === 1){
            echo "<script>alert('Account exist with this provided credentials, check credentials and try again!');</script>";
            echo "<script>window.location.href='../../html/usr_signup.html';</script>";
        }else{
                  //save into db
            $save =  "INSERT INTO user_table (student_id, name, email, password, status, logged_in) VALUES ('$student_id', '$namer', '$emaily', '$passy', 'inactive', 'offline')";
            
            if (mysqli_query($conn, $save)) {
            echo "<script>alert('Account created successfully! ');</script>";
            echo "<script>window.location.href='../../html/usr_login.html';</script>";
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        }
      

  
    }else{
        echo "<script>alert('Input cannot be blank!');</script>";
        echo "<script>window.location.href='../../html/usr_signup.html';</script>";
    }


}







?>