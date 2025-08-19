<?php
include 'dbconnection.php';
include 'admintemplate/header.php';
include 'admintemplate/sidebar.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query the database to get the student details
    $sql = "SELECT * FROM settings WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result); // Fetch the student data
    } else {
        echo "Student not found.";
        exit();
    }
} else {
    echo "No student ID provided.";
    exit();
}
?>

<main id="main" class="main">
  

<body style ="background-color:white;">
     <div class="card">
         <h3>settings</h3>
        <center>
    <form method="post" class="form" action="editupdate.php">
        <input type="hidden" name="id" value="<?php echo $row['id'];?>">


      <label for="fname"> sitesettings:</label><br>
    
  <input type="text" class="formcontrol1" name="sitesettings" value =" <?php if(isset($row['sitesettings'])) { echo $row['sitesettings'];} ?>"> <br> 
      <label for="lname">upload file:</label><br>
  <input type="file" class="formcontrol1"   name="uploadfile" value =" <?php if(isset($row['uploadfile'])) { echo $row['uploadfile'];} ?>"> <br>
 <label for="lname">address:</label><br>
  <input type="text" class="formcontrol1"   name="address" value =" <?php if(isset($row['address'])) { echo $row['address'];} ?>"> <br>
 <label for="lname">contact:</label><br>
  <input type="text" class="formcontrol1"   name="contact" value =" <?php if(isset($row['contact'])) { echo $row['contact'];} ?>"> <br>
<label for="lname">email:</label><br>
  <input type="text" class="formcontrol1"   name="email" value =" <?php if(isset($row['email'])) { echo $row['email'];} ?>"> <br>

 <label for="lname">introimage:</label><br>
  <input type="file" class="formcontrol1"   name="introimage" value =" <?php if(isset($row['introimage'])) { echo $row['introimage'];} ?>"> <br>
   
  <button type="submit" class="login" name="submit"> update</button>
</form>
</div>
</center>
</body>
</html>
</main>