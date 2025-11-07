<?php
session_start();
 	if(!isset($_SESSION['user_id'])){
		echo "<script>alert('This is protected for unauthorized user.');location.href='../index.php';</script>";
	exit;
	}

include('../database/db_connection.php');

if (isset($_GET['q'])):
	$sql="select * from article where article_id='".$_GET['q']."'";
	$result=mysqli_query($conn,$sql);
	$data=mysqli_fetch_assoc($result);
	$action='edit';
	$article_id=$_GET['q'];
else:
	$action='add';
endif;
?>




  		<div style="text-align:;">
		<br/><br/>
				<form class="cmxform" action="article_submit.php" id="signupForm" method="POST" enctype='multipart/form-data'>
					<table style="width: auto; height: auto; margin: 0 auto;"  border="0">

						<tr>
							<td><label>Article Title :</label></td>
							<td><input id="title" name="title" value="<?=isset($data['title'])?$data['title']:'';?>" style="width:348px;height:23px;" />
						</tr>
						<tr><td></td></tr>
						<tr>
							<td><label>Content :</label></td>
							<td>  	<textarea id='article_text' name='article_text' cols='36' rows='7'><?=isset($data['article_text'])?$data['article_text']:'';?> </textarea>
							</td>
						</tr>

					</table>
						<p>
							<input type='hidden' name='user_id' id='user_id' value='<?=$_SESSION['user_id']?>'>
							<input type='hidden' name='action' id='action' value='<?=$action?>'>
							<input type='hidden' name='article_id' id='article_id' value='<?=$article_id?>'>

						</p>
					<div align="center"> <br/><input style="width:100px;height:30px;background:#8CB3FF" class="button" type="submit" value="Submit"></div>
				</form>
			</div>
