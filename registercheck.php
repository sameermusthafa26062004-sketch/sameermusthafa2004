 <?php
include 'dbconnection.php';
?>
<?php
if (isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
     $password = $_POST['password'];
    


    $sql = "INSERT INTO register (name, email, password) VALUES ('$name',  '$email',  '$password')";
    $result = mysqli_query($conn,$sql);

    if($result){
        echo"Registration sucessfully";
        } else {
            echo "Error:" . mysqli_error($conn);
}

}
?>