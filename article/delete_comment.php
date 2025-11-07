<?php
include('../database/db_connection.php');

$sql="delete FROM comments where cmnt_id = '".$_GET['q']."'";
mysql_query($sql);

$sqld="delete FROM replied_by where cmnt_id = '".$_GET['q']."'";
mysql_query($sqld);

$sqld="delete FROM article_comment where cmnt_id = '".$_GET['q']."'";
mysql_query($sqld);


echo "<script>location.href='../article/blog.php?p=blog&q=".$_GET['p']."';</script>";

?>
