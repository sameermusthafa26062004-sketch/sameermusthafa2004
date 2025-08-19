<?php
include 'dbconnection.php';
?>
<?php
if (isset($_POST['submit'])) {
    $sitesettings  =$_POST['sitesettings'];
    $logo =$_POST['logo'];
    $address =$_POST['address'];
    $contact =$_POST['contact'];
     $email =$_POST['email'];

}


$sql ="INSERT INTO settings (sitesettings, logo, address, contact, email) VALUES ('$sitesettings', '$logo', '$address', '$contact' '$email')";
$result =mysqli_query($conn, $sql);

if($result) {
    $_SESSION['success'] = "student adminsion successfully";
    header("Location:sitelist.php");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
?>