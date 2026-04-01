<?php
session_start(); 

// Include the database connection file
include('dbconffig.php');

// Check if form is submitted

if ($_SERVER["REQUEST_METHOD"] == "POST") 
    {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // SQL query to check username and password
    $sql = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
   
    $result = $conn->query($sql);

    // Verify login
    if ($result->num_rows > 0) {
        $_SESSION['admin'] = $username; // Set session variable
        header("Location:loginprocess.php"); // Redirect to cropdetails.php
        exit();
    } else {
        echo "<script>alert('Invalid username or password')</script>";
        echo "<meta http-equiv='refresh' content='0;admin.php'/>";
    }

}
?>
