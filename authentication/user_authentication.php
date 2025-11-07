<?php
session_start();

/**
 * Returns an encrypted & utf8-encoded
 */
function encrypt($password_string){
	$encrypted_pass = password_hash($password_string, PASSWORD_DEFAULT);
    return $encrypted_pass;
}

include('../database/db_connection.php');

$sql="select * from user where email='".$_POST['email']."'";

$result=mysqli_query($conn, $sql);
//echo encrypt($_POST['password']);

if(mysqli_num_rows($result)>0):
	$data=mysqli_fetch_assoc($result);
	//echo $data['user_id'];
	if(password_verify($_POST['password'], $data['password'])):
		$_SESSION['user_id']=$data['user_id'];
		echo"<script>location.href='../article/blog.php'; </script>";
	else:
		echo"<script> location.href='../index.php'; </script>";
	endif;
endif;
?>
