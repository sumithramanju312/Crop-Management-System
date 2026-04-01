<?php
if(isset($_POST['reg']))
{

$username = $_POST['username'];

$password =$_POST['password'];
$repass=$_POST['repass'];
    include "dbconffig.php";
    if($password==$repass)
    {
// Insert data into database
        $sql = "insert into admin(username, password) VALUES ('$username','$password')";

        if ($conn->query($sql))
         {
            echo "Registration successful. You can now <a href='admin.php'>login</a>.";
        }
        else 
            {
            echo "Error: " . $sql . "<br>" . $conn->error;
            }
    }
    else{
        echo "<script> alert('passwords do not match.');
        window.location.href='register.php';</script>";
    }
  
}
else{
    header("location:register.php");
}

$conn->close();
?>