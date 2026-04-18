<?php 
session_start();
include "functions.php";
include "connection.php";
date_default_timezone_set('Africa/Lagos');
$today = date("Y-m-d");
// to check if browser date is correct
$name = $_SESSION['name'];
//check if user is loggedin or active and exist
$run = $conn-> query ("SELECT * FROM admin WHERE name = 'name' AND status != 'active' AND logged_in != 'online' ");
if ($run->num_rows > 0){
    $roq = $run->fetch_assoc();

    $_SESSION['message'] = "Invalid Account!!!";
    header("Location: error.php");
    exit();

}

$runs = $conn-> query ("SELECT * FROM admin WHERE name = '$name'");
if ($runs-> num_rows > 0){

    $roqs = $runs -> fetch_assoc();
        //check if the user is logged in with the right credentials
        if ( $_SESSION['role'] !== 'Admin') {
            echo '
            <script type="text/javascript">
            window.top.location.href = "404.php";
            </script>
            ';
            exit();
        }
        if ( $roqs['logged_in'] == 'offline') {
            //admin not logged in redirect to the 404 page
            echo '
            <script type="text/javascript">
            window.top.location.href = "error.php";
            </script>
            ';
            exit();
        }
        if ($roqs['status'] == 'in-active'){
            $_SESSION['message'] = "Your account is not active, pls try re-login / contact your Admin.";
            echo '
            <script type="text/javascript">
            window.top.location.href = "error.php";
            </script>
            ';
            exit();
        }
        if ($_SESSION['session_id'] !== $roqs['session_token'] ){
            if ($roqs['status'] == 'active' && $roqs['logged_in'] == 'online'){
                $_SESSION['message'] = "You have logged in from another device.<br>No more session allowed for $name<br><hr><a href='logout.php'>Click to Logout successfully</a>";
                // header("Location: error.php");
                // exit();
                echo '
                <script type="text/javascript">
                 window.top.location.href = "error.php";
                </script>
                ';
            }
        }
  

}


if (!isset($_SESSION['name'])) {
    $_SESSION['message'] = "Please login properly. cannot access page right now..". mysqli_error($conn);
 
    echo '
    <script type="text/javascript">
     window.top.location.href = "error.php";
    </script>
    ';;
}
if ($_SESSION['count'] >=3){
            //check if user is valid but didnt logged out well
        $runer = $conn-> query ("SELECT logged_in FROM admin WHERE name = 'name'  AND logged_in == 'online' ");
        if ($runer->num_rows > 0){
            $roqer = $runner->fetch_assoc();

            $_SESSION['message'] = "Didn\'t logout lasttime!!!<a href='logout.php'>Click to Logout successfully</a>";
            header("Location: error.php");
            exit();

        }
}
echo $_SESSION['count'];

?>
