<?php
include 'dbconnection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <form method="post" action="checkconnection.php">
  <label for="fname">name:</label><br>
  <input type="text"  name="name"><br>

  <label for="lname">email:</label><br>
  <input type="text"  name="email"><br>

  <label for="lname">password:</label><br>
  <input type="text"  name="password"><br>
  
  <button type="submit" name="submit">submit</button>


</form>
</body>
</html>