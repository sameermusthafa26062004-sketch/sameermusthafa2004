<?php
include 'dbconnection.php';

if (isset($_POST['submit'])) {
    $sitesettings = $_POST['sitesettings'];
    $uploadfile = $_POST['uploadfile'];

    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];

      $sql = "UPDATE  category SET name='$name',description='$description'  WHERE id=$id";
    $result = mysqli_query($conn, $sql);
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
?>