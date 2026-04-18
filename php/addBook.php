<?php
include "connection.php";
include "if_login.php";
date_default_timezone_set('Africa/Lagos');
$today = date("Y-m-d");
// to check if browser date is correct
$name = $_SESSION['name'];

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // Sanitize and process the form input
    $bookCode = (float)$_POST['bookCode'];
    $bookName = mysqli_real_escape_string($conn, test_input($_POST['bookName']));
    $authorName = mysqli_real_escape_string($conn, test_input($_POST['authorName']));
    $Authorname = mysqli_real_escape_string($conn, test_input($_POST['Authorname2']));
    $course = mysqli_real_escape_string($conn, test_input($_POST['course']));
    $tags = mysqli_real_escape_string($conn, test_input($_POST['tags']));

    if (empty($bookCode) || empty($bookName) || empty($authorName) || empty($course) || empty($tags)) {
        $_SESSION['message1'] = "Field is empty";
        echo '
        <script type="text/javascript">
        window.top.location.href = "error.php";
        </script>
        ';
        exit();
    }

    // File validation
    if (isset($_FILES["myFile"])) {
        $filepath = $_FILES['myFile']['tmp_name'];
        $fileSize = filesize($filepath);
        $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
        $filetype = finfo_file($fileInfo, $filepath);

        // Check if the file is empty
        if ($fileSize === 0) {
            $_SESSION['message1'] = "This file is empty";
            echo '
            <script type="text/javascript">
            window.top.location.href = "error.php";
            </script>
            ';
            exit();
        }

        // Check if the file is too large
        if ($fileSize > 35145729) {
            $_SESSION['message1'] = "This file is too large";
            echo '
            <script type="text/javascript">
            window.top.location.href = "error.php";
            </script>
            ';
            exit();
        }

        // Allowed MIME types
        $allowedTypes = [
            'application/pdf' => 'pdf',
            'video/mp4' => 'mp4',
            'video/mpeg' => 'mpeg',
            'application/rtf' => 'rtf',
            'application/msword' => 'doc',
            'application/vnd.ms-excel' => 'xls',
            'application/vnd.ms-powerpoint' => 'ppt',
            'application/x-rar-compressed' => 'rar',
        ];

        // Validate file type
        if (!array_key_exists($filetype, $allowedTypes)) {
            $_SESSION['message1'] = "This file type is not allowed";
            echo '
            <script type="text/javascript">
            window.top.location.href = "error.php";
            </script>
            ';
            exit();
        }

        // Read file content into a variable
        $fileContent = file_get_contents($filepath);

        // Insert book details
        $insert = mysqli_query($conn, "INSERT INTO book_library (Bookcode, Bookname, Authorname, Authorname2, Coursetitle, Tags, status) 
        VALUES ('$bookCode', '$bookName', '$authorName', '$Authorname', '$course', '$tags', 'Available')");

        if (!$insert) {
            $_SESSION['message1'] = "Database error: Couldn't save details";
            echo '
            <script type="text/javascript">
            window.top.location.href = "error.php";
            </script>
            ';
            exit();
        }

        // Insert file content into the pdf_data table (as BLOB)
        $insert_module = mysqli_prepare($conn, "INSERT INTO pdf_DATA (bookname, authorname, course, status) VALUES (?, ?, ?, 'Available')");
        mysqli_stmt_bind_param($insert_module, 'sss', $bookName, $authorName, $fileContent);

        if (!mysqli_stmt_execute($insert_module)) {
            $_SESSION['message1'] = "Database error: Couldn't insert file information";
            echo '
            <script type="text/javascript">
            window.top.location.href = "error.php";
            </script>
            ';
            exit();
        }

        // Close statement
        mysqli_stmt_close($insert_module);

        // Remove the temporary file and display success message
        unlink($filepath);
        $_SESSION['message1'] = "File uploaded successfully";
        echo '
        <script type="text/javascript">
        window.top.location.href = "success.php";
        </script>
        ';
        exit();
    }
}

mysqli_close($conn);
?>



?>