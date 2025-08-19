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
<body class="main2">
  <center>
        <form method="post" class="form1" action="registerlogincheck.php">
 

  <label for="lname" class="h2">Email:</label>
  <input type="text" class="formcontrol"  name="email" placeholder="email"><br>
   <label for="lname " class="h2">password:</label><br>
  <input type="text" class="formcontrol"  name="password" placeholder="password"><br><br>
  
  <button type="submit" class="login"  name="submit">login</button>


</form>
</center>
</body>
</html>