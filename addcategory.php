 <?php
include 'dbconnection.php';
include 'admintemplate/header.php';
include 'admintemplate/sidebar.php';

?>
<main id="main" class="main3">
   
  

<body>
  
    <center>
     <div class"card">
        <form method="post" class="form2" action="categoryaddfun.php" enctype="multipart/form-data">
  
    

        <h1 class="font">Addproduct </h1>
        
  

  <label for="lname">name:</label><br>
  <input type="text" class="formcontrol"  name="name" placeholder="name"><br>
   <label for="lname"> description:</label><br>
  <input type="text" class="formcontrol"  name=" description" placeholder=" description"><br><br>
   
<button type="submit" class="categorybtn" name="submit">submit</button>
</center>


</form>
</div>
</body>
</html>
</main>
 