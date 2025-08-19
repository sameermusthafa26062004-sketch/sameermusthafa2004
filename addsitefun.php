<?php
include 'dbconnection.php';

if (isset($_POST['submit'])) {
    $sitesettings = $_POST['sitesettings'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];

    // File handling for main image
    $upload = $_FILES["uploadfile"];
    $uploadName = $upload["name"];
    $uploadTmp = $upload["tmp_name"];
    $uploadSize = $upload["size"];
    $uploadExt = strtolower(pathinfo($uploadName, PATHINFO_EXTENSION));

    // File handling for intro image
    $intro = $_FILES["introimage"];
    $introName = $intro["name"];
    $introTmp = $intro["tmp_name"];
    $introSize = $intro["size"];
    $introExt = strtolower(pathinfo($introName, PATHINFO_EXTENSION));

    $allowedtypes = ["png", "jpg", "jpeg", "pdf"];
    $maxSize = 2097152; // 2MB

    // Validation
    if (!in_array($uploadExt, $allowedtypes) || !in_array($introExt, $allowedtypes)) {
        echo "Only JPG, JPEG, PNG & PDF files are allowed.";
        exit();
    }

    if ($uploadSize > $maxSize || $introSize > $maxSize) {
        echo "File size must be under 2MB.";
        exit();
    }

    // Create folder if needed
    if (!is_dir('siteupload')) {
        mkdir('siteupload', 0777, true);
    }

    $filenew = time() . "_main." . $uploadExt;
    $introfilenew = time() . "_intro." . $introExt;

    $mainPath = "siteupload/" . $filenew;
    $introPath = "siteupload/" . $introfilenew;

    if (move_uploaded_file($uploadTmp, $mainPath) && move_uploaded_file($introTmp, $introPath)) {
        // ✅ Fixed: use correct column name `image` instead of `uploadfile`
        $sql = "INSERT INTO settings (sitesettings, image, address, contact, email, introimage) 
                VALUES ('$sitesettings', '$filenew', '$address', '$contact', '$email', '$introfilenew')";

        $result = mysqli_query($conn, $sql);

        if ($result) {
            session_start();
            $_SESSION['success'] = "Settings added successfully.";
            header("Location: sitelist.php");
            exit();
        } else {
            echo "Database error: " . mysqli_error($conn);
        }
    } else {
        echo "Failed to upload one or both files.";
    }
}
?>
