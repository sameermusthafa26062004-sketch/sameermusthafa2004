<?php
include 'dbconnection.php';
?>



<?php
if (isset($_POST['submit'])) {
    $food = $_POST['food'];
    $description = $_POST['description'];
    $price = $_POST['price'];
      $category_id = $_POST['category'];

    $filename = $_FILES["uploadfile"]["name"];
$tempname = $_FILES["uploadfile"]["tmp_name"];
}





// Define allowed file types

$allowedtypes=["png","jpg","jpeg","pdf"];

$uploadFileType = strtolower(pathinfo($filename,PATHINFO_EXTENSION));


if (!in_array($uploadFileType, $allowedtypes)) {
echo "Sorry, only JPG, JPEG, PNG & PDF files are allowed.";
exit();

}  elseif($_FILES['uploadfile']['size'] >= 51200){
echo "your File size is large";
exit();

}
else{
$filenew=strtotime(date('Y-m-d H:i:s')).'.'. $uploadFileType;

move_uploaded_file($tempname,"upload/".$filenew);



$sql = "INSERT INTO product (food, description, price, image, category_id) VALUES ('$food', '$description', '$price', '$filenew', '$category_id')";
$result = mysqli_query($conn, $sql);

if ($result) {
    $_SESSION['success'] = "Category added successfully.";
    header("Location: productlist.php");
    exit();  // Ensure the script stops after redirection
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
}


?>