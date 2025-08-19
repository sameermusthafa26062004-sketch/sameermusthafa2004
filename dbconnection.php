 <?php
 session_start();

$server = "localhost";
$username = "root";
$password = "";
$db ="myproject";

// Create connection
$conn =  mysqli_connect($server, $username, $password, $db);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
echo "";
?>
