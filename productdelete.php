<?php
 include 'dbconnection.php'; // Database connection

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM product WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $_SESSION['success'] = "Record deleted successfully.";
    } else {
        $_SESSION['error'] = "Delete failed: " . mysqli_error($conn);
    }

    echo "<script>window.location='productlist.php';</script>";
} else {
    $_SESSION['error'] = "No ID specified.";
    echo "<script>window.location='productlist.php';</script>";
}

mysqli_close($conn);
?>
