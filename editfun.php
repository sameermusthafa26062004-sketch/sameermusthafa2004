<?php
include 'dbconnection.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $name =$_POST['name'];
    $email =$_POST['email'];
    $standard=$_POST['standard'];
    $address =$_POST['address'];
    $age =$_POST['age'];
    $dob =$_POST['dob'];
    $contact =$_POST['contact'];

    $sql = "UPDATE  studentadmission SET name='$name',email='$email',standard='$standard',address='$address',age='$age',dob='$dob',contact='$contact' WHERE id=$id";
    $result = mysqli_query($conn, $sql);
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
