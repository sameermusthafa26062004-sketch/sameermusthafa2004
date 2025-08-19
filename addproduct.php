<?php
include 'dbconnection.php';
include 'admintemplate/header.php';
include 'admintemplate/sidebar.php';

?>
<main id="main" class="main1">
  

<body style ="background-color:white;">
    <center>
     <div class"card">
        <form method="post" class="form2" action="addproductfunction.php" enctype="multipart/form-data">
          <?php
$sql = "SELECT * FROM category";
$result = mysqli_query($conn, $sql);
?>
 <label for="category">Category</label>
<select name="category" id="category" required>
    <option value="">-- Select Category --</option>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
    <?php } ?>
</select>
  <h1>ADD product </h1>

  <label for="lname">food:</label><br>
  <input type="text" class="formcontrol1"  name="food" placeholder="food"><br>
   <label for="lname"> description:</label><br>
  <input type="text" class="formcontrol1"  name=" description" placeholder=" description"><br><br>
  <label for="lname"> price:</label><br>
  <input type="text" class="formcontrol1"  name=" price" placeholder=" price"><br>
  <label for="uploadfile"> uploadfile:</label><br>
  <input type="file" class="formcontrol1"  name=" uploadfile" placeholder=" uploadfile"><br>


  <button type="submit" class="categorybtn"  name="submit">submit</button>
</center>


</form>
</div>
</body>
</html>
</main>
 