<?php
include 'dbconnection.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $food = $_POST['food'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $oldfile = $_POST['oldfile'];

    // Check if new file is uploaded
    if (!empty($_FILES['uploadfile']['name'])) {
        $filename = $_FILES["uploadfile"]["name"];
        $tempname = $_FILES["uploadfile"]["tmp_name"];
        $newfile = time() . '_' . $filename;

        // Delete old file
        if (file_exists("upload/$oldfile")) {
            unlink("upload/$oldfile");
        }

        move_uploaded_file($tempname, "uploads/$newfile");
    } else {
        $newfile = $oldfile; // keep old file
    }

    // Update the database
    $sql = "UPDATE product 
            SET food='$food', description='$description', price='$price', image='$newfile' 
            WHERE id = $id";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: productlist.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
