<?php

session_start();
sleep(2);


    //  //check if the user is logged in with the right credentials
    //  if (!isset($_SESSION['logged_in']) && $_SESSION['logged_in'] !== TRUE && !isset($_SESSION['staff_id']) && $_SESSION['name']!== $name) {
    //     //admin not logged in redirect to the 404 page
    //     header("HTTP/1.1 404 Not Found");
    //     include('404.php');
    //     exit();
    // }
    include "connection.php";
 
if(isset($_POST['logout'])){
    $name = $_SESSION['name'];
    $inactive = 'in-active';
    $offline = 'offline';
    $updateSql = "UPDATE admin SET status = ?  AND logged_in = ? AND session_token = 0 WHERE name = ?";
                $updateStmt = $conn->prepare($updateSql);
                $updateStmt->bind_param("sss",$inactive, $offline, $name);
                $updateStmt->execute();
    //$update = $conn->query( "UPDATE admin SET status='in-active' , logged_in='offline', session_token = 0 WHERE name='$name'");


   session_unset();
   session_destroy();
   header("LOCATION: ../html/admin_login.html");
   die;
}



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="400000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css//css/animations.css">  
    <link rel="stylesheet" href="../css/css/main.css">  
    <link rel="stylesheet" href="../css/css/admin.css">
    <title>Are you sure you want to logout!</title>
    <style>
         @media screen and (max-width: 600px) {
             .container {
                width: calc(100% - 20px);
            } 
            body {
                padding: 10px;
            }
   
        }
    </style>
</head>
<body>
<div class="container">


<div id="popup1" class="overlay">
                    <div class="popup">
                    <center>
                    <form method="POST"  >
                        <h2>Are you sure?</h2>
                        <a class="close" href="../html/admin_portal.html">&times;</a>
                        <div class="content">
                            You want to log out.
                            <?php echo $name?>
                        </div>
                        <div style="display: flex;justify-content: center;">
                        <a class="non-style-link"><button type="submit" name="logout" class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;background-color: #555;"<font class="tn-in-text">&nbsp;Yes&nbsp;</font></button></a>&nbsp;&nbsp;&nbsp;

                        <a href="admin_portal.html" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px; background-color: #555;"><font class="tn-in-text">&nbsp;&nbsp;No&nbsp;&nbsp;</font></button></a>

                        </div>
                        </form>
                    </center>
            </div>
            </div>

    <!-- <p>Are you sure you want to logout?</p>
    <button >Logout</button>
    <button type="submit" name="no" style="padding: 0;"><a href="" style="border: none; padding: 0; border-radius: 2px;">No</a></button> -->


<!-- <script>
function confirmlogout(){
    return confirm("Are you sure you want to logout?");
}
</script> -->

</div>


</body>
</html>