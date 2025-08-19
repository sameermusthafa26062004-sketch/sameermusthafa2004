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
<body class="main3">
  <center>
        <form method="post"  class="form1" action="registercheck.php">
  <label for="fname" class="h4" > Name</label><br>
  <input type="text"  name="name" placeholder="name:"><br>

  <label for="lname" class="h4">email:</label><br>
  <input type="text"  name="email" placeholder="email:"><br>
  
  <label for="lname" class="h4">password:</label><br>
  <input type="text"  name="password" placeholder="password:"><br><br>
  <button type="submit" class="h5" name="submit">submit</button>


</form>
</center>
</body>
</html>