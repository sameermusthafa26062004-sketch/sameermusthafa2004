<?php
include 'dbconnection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title> 
     <link rel="stylesheet" href="style.css">
</head>
<body class="main1">
  <center>
    
        <form method="POST" class="form1" action="logincheck.php">
 <h1 class="font">login page<h1>

  <label for="lname" class="h4">email:</label><br>
  <input type="text" class="formcontrol"  name="email" placeholder="email"><br>
   <label for="lname" class="h4">password:</label><br>
  <input type="text" class="formcontrol"  name="password" placeholder="password"><br><br>
  
  <button type="submit" class="login"  name="submit">submit</button>


</form>
</center>
</body>
</html>