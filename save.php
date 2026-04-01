<?php
if(isset($_POST['save'])) {
    // Retrieve other form data
    $name = $_POST['name'];
    $soiltype = $_POST['soiltype'];
    $season = $_POST['season'];
    $water = $_POST['water'];
    $diseases = $_POST['diseases'];
    $fertilizer = $_POST['fertilizer'];
    $medicines = $_POST['medicines'];

    // File upload handling
    $target_dir = "cropimg/";
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if($check !== false) {
        $uploadOk = 1;
    } else {
        echo "<script>alert('File is not an image.')</script>";
        $uploadOk = 0;
    }

    // Check if file already exists
    if (file_exists($target_file)) {
        echo "<script>alert('Sorry, file already exists.')</script>";
        $uploadOk = 0;
    }

    // Check file size (adjust as necessary)
    if ($_FILES["image"]["size"] > 500000) {
        echo "<script>alert('Sorry, your file is too large.')</script>";
        $uploadOk = 0;
    }

    // Allow certain file formats (you can add more if needed)
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
    && $imageFileType != "gif" ) {
        echo "<script>alert('Sorry, only JPG, JPEG, PNG & GIF files are allowed.')</script>";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "<script>alert('Sorry, your file was not uploaded.')</script>";
    // if everything is ok, try to upload file
    } else {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // File uploaded successfully, now insert into database
            include "dbconffig.php";
            $image = $target_file;
            $sql = "INSERT INTO details (id, name, soiltype, season, water, diseases, fertilizer, medicines, images) 
                    VALUES (null, '$name', '$soiltype', '$season', '$water', '$diseases', '$fertilizer', '$medicines', '$image')";

            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('Saved successfully.')</script>";
            } else {
                echo "<script>alert('Error: " . $sql . "<br>" . $conn->error . "')</script>";
            }

            $conn->close();
        } else {
            echo "<script>alert('Sorry, there was an error uploading your file.')</script>";
        }
    }

    echo "<meta http-equiv='refresh' content='0;addcrop.php'/>"; // Redirect after processing
} else {
    header("location:addcrop.php"); // Redirect if save button not pressed
}
?>
