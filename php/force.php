<?php 
include 'connection.php';
include 'functions.php';

if ($_POST){
    $name =  mysqli_real_escape_string($conn, htmlspecialchars(test_input($_POST['name'])));
    $secret =  mysqli_real_escape_string($conn, htmlspecialchars(test_input($_POST['secret'])));

if (empty($name) && empty($secret)){
    echo "<script>alert('Field cannot be empty');</script>";
}
if (is_numeric($name) && is_numeric($secret)){
    echo "<script>alert('Invalid format numbers are not allowed');</script>";
}


$verify = $conn->query("SELECT secret_question FROM secret WHERE name = '$name' OR email = '$name' AND userType = 'Admin' ");
if ($verify->num_rows > 0){

    $inactive = 'in-active';
    $offline = 'offline';
    $updateSql = "UPDATE admin SET status = ?  AND logged_in = ? AND session_token = 0 WHERE name = ?";
                $updateStmt = $conn->prepare($updateSql);
                $updateStmt->bind_param("sss",$inactive, $offline, $name);
                $updateStmt->execute();
    //$update = $conn->query( "UPDATE admin SET status='in-active' , logged_in='offline', session_token = 0 WHERE name='$name'");
    echo "<script>alert('Reset Successfully, proceed to login in');</script>";
    
    session_unset();
    session_destroy();
    header("LOCATION: ../html/admin_login.html");
    die;
    }  else{
        echo "<script>alert('Your secret question is incorrect');</script>";
    }
    
    mysqli_close();
    
}






?>





<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="../css/admin_login.css">
    <title>Reset Login</title>
    <script src="../js/usr_login.js" defer></script>
  </head>

  <body>
    <h1 id="portal">Reset Login</h1>
    <hr>
    <button id="back_button" onclick="location.href='index.html'">Back</button>
    <div class="login-page">
      <div class="form">
        <hr>
        <h3>Verification</h3>
        <hr>
        <br>

        <!-- login  -->
        <form class="login-form" method="POST">
          <input type="text" placeholder="What is your Name" name="name" id="username" required>
          <input type="password" placeholder="What is your secret question" name="secret" id="password" required>
          <button type="submit" id="submit_data">Reset</button>
        </form>
      </div>
    </div>
  </body>
</html>