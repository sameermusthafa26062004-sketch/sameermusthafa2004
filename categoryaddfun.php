<?php
include 'dbconnection.php';
?>
<?php
if (isset($_POST['submit'])) {
    $name =$_POST['name'];
    $description =$_POST['description'];
}

$sql ="INSERT INTO category ( name, description) VALUES ('$name', '$description')";
$result =mysqli_query($conn, $sql);

if($result) {
    $_SESSION['success'] = "student adminsion successfully";
    header("Location:category.php");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
?>