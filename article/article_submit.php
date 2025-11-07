<?php

include('../database/db_connection.php');


//echo $_POST['title'];
//echo $_POST['user_id'];
//echo $_POST['content'];


$title = $_POST['title'];
$user_id = $_POST['user_id'];
$article_text = $_POST['article_text'];

if($_POST['action']=='add'):
	$sqlc="SELECT * FROM article ORDER BY LENGTH(article_id) DESC, article_id DESC LIMIT 0,1";
	$resultc=mysqli_query($conn, $sqlc);
	if(mysqli_num_rows($resultc)>0):
		$datac=mysqli_fetch_assoc($resultc);
		$temp2= substr($datac['article_id'], 2)+1;
		$article_id= 'At'.$temp2;
		//echo $article_id;
	else:
		$temp2= 1;
		$article_id= 'At'.$temp2;
	endif;
else:
	$article_id=$_POST['article_id'];
endif;


if($_POST['action']=='add'):
	$sql="insert into article (article_id,title,article_text) values('$article_id','$title','$article_text')";
	mysqli_query($conn, $sql);

	$sqlpt="insert into post (user_id,article_id) values('$user_id','$article_id')";
	mysqli_query($conn, $sqlpt);
else:
	$sql="update article SET article_id='$article_id',title='$title',article_text='$article_text' where article_id='".$_POST['article_id']."'";
	mysqli_query($conn, $sql);
endif;

echo "<script>location.href='../article/blog.php?p=blog';</script>";


?>
