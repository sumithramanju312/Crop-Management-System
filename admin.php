<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    
    <title>Admin Login - Crop Management System</title>
   <link rel="stylesheet" href="style.css"/>
</head>
<body>
     <header>
        <h1>Cropify
            
        <img src="icons.jpg" alt="icon" class="header-icon">
        </h1>
       </header>
    <?php 
    include 'navbar.php';
    ?>

<main>
        <section id="admin-section">
            <h2>Admin Login</h2>
            <div class="formcontainer">
            <form id="admin-form" method="post" action="login.php">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" maxlength="200" pattern="[A-Za-z]+" required>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" maxlength="8" required>

                <button type="submit" value="login">Login</button>
                 <p>
  		Not a member? <a href="register.php">Register</a>
  	</p>
            </form>
            </div>
        </section>
</main>
  <footer>
        <p>&copy;2024 Crop Management System</p>
    </footer>   
</body>
</html>
  