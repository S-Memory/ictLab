<?php
$servername = "localhost";
$username = "root";
$password = "";
$database="relax2.0";

// Create connection
$conn = new mysqli($servername, $username, $password, $database,);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

//echo "Connected successfully";
//$sql="select * from user";
//$result=mysqli_query($conn, $sql);
//$data=mysqli_fetch_assoc($result);
//echo $data['name'];

?>
