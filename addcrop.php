<!DOCTYPE html><!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->

<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Crop Details - Crop Management System</title>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
    <header>
        <h1>Cropify
            
        <img src="icons.jpg" alt="icon" class="header-icon">
        </h1>
       </header>
    <?php 
    include 'navcrop.php'; 
    ?>
    
        <section id="crop-details-section">
            <h2>Crop Details</h2>
            <div class="formcontainer">
                <form id="crop-form" method="post" action="save.php" enctype="multipart/form-data">
                
                <label for="name"> Crop Name:</label>
                <input type="text" id="name" name="name" maxlength="200" required>

                <label for="soil-type">Soil Type:</label>
                <input type="text" id="soil-type" name="soiltype" maxlength="200" required>

                <label for="season">Season:</label>
                <input type="text" id="season" name="season" maxlength="50" required>

                <label for="water">Water:</label>
                <input type="text" id="water" name="water" maxlength="20" required>

                <label for="diseases">Diseases:</label>
                <input type="text" id="diseases" name="diseases" maxlength="200" required>

                <label for="fertilizer">Fertilizer:</label>
                <input type="text" id="fertilizer" name="fertilizer" maxlength="200" required>

                <label for="medicines">Medicines:</label>
                <input type="text" id="medicines" name="medicines" maxlength="200" required>
                
                 <label for="images">Image:</label>
                <input type="file" id="images" name="image" required/>
                
                

                <button type="submit" class="btn" name='save'>Save</button>
            </form>
            </div>
        </section>
     <footer>
        <p>&copy;2024 Crop Management System</p>
    </footer> 
   
</body>
</html>