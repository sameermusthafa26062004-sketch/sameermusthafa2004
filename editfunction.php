<?php
include 'dbconnection.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $name =$_POST['name'];
    $description =$_POST['description'];
    
      
    $sql = "UPDATE  category SET name='$name',description='$description'  WHERE id=$id";
    $result = mysqli_query($conn, $sql);
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
