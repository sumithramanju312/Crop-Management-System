<!DOCTYPE html>
<html>
<head>
  <title></title>
  <link rel="stylesheet"  href="style.css">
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
  <div class="header">
  	<h2>Register</h2>
  </div>
                <div class="formcontainer">

	
  <form method="post" action="checkreg.php">
  	
  	<div class="input-group">
  	  <label>Username</label>
  	  <input type="text" name="username"  pattern="[A-Za-z]+" 
                 title="should contain only letters" required>
  	</div>
  	
  	<div class="input-group">
  	  <label>Password</label>
  	  <input type="password" name="password" maxlength="8"  required>
  	</div>
  	<div class="input-group">
  	  <label>Confirm password</label>
  	  <input type="password" name="repass" maxlength="8" required>
  	</div>
      
                  

  	<div class="input-group">
  	  <button type="submit" class="btn" name="reg">Register</button>
  	</div>
  	<p>
  		Already a member? <a href="admin.php">login</a>
  	</p>
  </form>
       </div>
 
</body>
</html>
