<?php

include('../database/db_connection.php');

require 'SentimentDimension/vendor/autoload.php';
Use Sentiment\Analyzer;
$analyzer = new Analyzer();


echo $_POST['comments'];
echo $_POST['user_id'];
echo $_POST['cmnt_id'];


$comments = $_POST['comments'];
$user_id = $_POST['user_id'];
$article_id = $_POST['article_id'];
$posttmp_id = $_POST['posttmp_id'];
$page = $_POST['page_no'];


$output_score = $analyzer->getSentiment($comments);
unset($output_score['compound']);
$sentiment_dimension = array_search(max($output_score),$output_score);


if($_POST['action']=='add'):
	$sqlc="SELECT * FROM comments ORDER BY LENGTH(cmnt_id)DESC, cmnt_id DESC LIMIT 0,1";
	$resultc=mysqli_query($conn, $sqlc);
	if(mysqli_num_rows($resultc)>0):
		$datac=mysqli_fetch_assoc($resultc);
		$temp2= substr($datac['cmnt_id'],1)+1;
		$cmnt_id= 'c'.$temp2;
	else:
		$temp2= 1;
		$cmnt_id= 'c'.$temp2;
	endif;
else:
	$cmnt_id=$_POST['cmnt_id'];
endif;

if($_POST['action']=='add'):
	$sql="insert into comments(cmnt_id,comments,sentiment_dimension) values('$cmnt_id','$comments','$sentiment_dimension')";
	mysqli_query($conn, $sql);

	$sqlpt="insert into replied_by(user_id,cmnt_id) values('$user_id','$cmnt_id')";
	mysqli_query($conn, $sqlpt);

	$sqlpt="insert into article_comment(cmnt_id,article_id) values('$cmnt_id','$article_id')";
	mysqli_query($conn, $sqlpt);
	echo "<script>location.href='../article/blog.php?p=blog&q=$article_id&page=$page';</script>";
else:
	$sql="update comments SET comments='$comments' where cmnt_id='".$_POST['cmnt_id']."'";
	mysqli_query($conn, $sql);
	echo "<script>location.href='../article/blog.php?p=blog&q=$posttmp_id&page=$page';</script>";
endif;




?>
