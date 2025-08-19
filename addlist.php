<?php
include 'dbconnection.php';
include 'template/header.php';
include 'template/sidebar.php';
?>
<main id="main" class="main">
  

<body style ="background-color:white;">
     <div class"card">
    <form method="post" class="form" action="addsitefun.php">
    <h1>ADD list </h1>

      <label for="fname"> name:</label><br>
    
  <input type="text" class="formcontrol" name="name" ><br>
      <label for="lname">description:</label><br>
  <input type="text" class="formcontrol"   name="description" placeholder="description"><br>
  <label for="lname">price:</label><br>
  <input type="text" class="formcontrol"   name="price" placeholder="price"><br>
  <label for="lname">uploadfile:</label><br>
  <input type="file" class="formcontrol"   name="uploadfile" placeholder="uploadfile"><br>
  
  <button type="submit" class="formcontrol" name="submit"> add value</button>
</form>
</div>

</body>
</html>
</main>