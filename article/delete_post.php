<?php
include('../database/db_connection.php');

$sql="delete FROM article where article_id = '".$_GET['q']."'";
mysql_query($sql);

$sqld="delete FROM post where article_id = '".$_GET['q']."'";
mysql_query($sqld);


echo "<script>alert('Post Deleted Successfully');location.href='../article/blog.php?p=blog';</script>";

?>
