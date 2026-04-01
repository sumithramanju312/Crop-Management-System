<?php
// newpage.php
session_start();
include('header.php'); // Include the header
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Page</title>
    <link rel="stylesheet" href="styles.css"> <!-- Link to your CSS file -->
</head>
<body>
    <div class="container">
        <h1>Welcome to the New Page</h1>
        <p>This is the content of your new page.</p>
        <!-- Add more content as needed -->
    </div>

    <?php include('footer.php'); // Include the footer ?>
</body>
</html>
