<?php
include 'dbconnection.php';
include 'admintemplate/header.php';
include 'admintemplate/sidebar.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query the database to get the student details
    $sql = "SELECT * FROM category WHERE id = $id";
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
     
        
    <form method="post" class="form" action="category.php">
        <input type="hidden" name="id" value="<?php echo $row['id'];?>">
    <h1>Edit product </h1>

      <label for="fname"> name:</label><br>
    
  <input type="text" class="formcontrol" name="name" value =" <?php if(isset($row['name'])) { echo $row['name'];} ?>"> <br> 
      <label for="lname">description:</label><br>
  <input type="text" class="formcontrol"   name="description" value =" <?php if(isset($row['descrpition'])) { echo $row['description'];} ?>"> <br>

   
  <button type="submit" class="formcontrol" name="submit"> update</button>
</form>
</div>

</body>
</html>
</main>