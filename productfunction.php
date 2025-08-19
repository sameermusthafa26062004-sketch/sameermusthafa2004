<?php
include 'dbconnection.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $name =$_POST['name'];
    $description =$_POST['description'];
    $price =$_POST['price'];
    $image =$_POST['image'];
     
    $sql = "UPDATE  product SET name='$name',description='$description',price='$price',image='$image',age=' WHERE id=$id";
    $result = mysqli_query($conn, $sql);
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
