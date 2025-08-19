 <?php
include 'dbconnection.php';

if($_SERVER['REQUEST_METHOD'] =='POST'){
    $email =$_POST['email'];
    
    $password =$_POST['password'];

    $sql ="SELECT * FROM  register WHERE email = '$email' AND password ='$password'";
    $result =mysqli_query($conn,$sql);
     
 if ($result) {
        if (mysqli_num_rows($result) > 0) {
            $_SESSION['row'] = $row; // Set session variable for the username
            header("Location: index1.php");
            exit(); // Stop further script execution after redirect
        } else {
            echo "Invalid Username or Password";
        }
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>