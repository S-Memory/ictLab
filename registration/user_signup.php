<?php
include('../database/db_connection.php');
if (isset($_GET['p'])):
	$sql="select * from user where user_id='".$_GET['p']."'";
	$result=mysqli_query($conn, $sql);
	$data=mysqli_fetch_assoc($result);
	$action='edit';
	$user_id=$_GET['p'];
//	echo $action;
else:
	$action='add';
	$user_id=0;
//echo $action;
//	echo $user_id;
endif;
?>

<!DOCTYPE>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">

<head>
	<title>Relax</title>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

	<script type="text/javascript" src="../js/jquery-1.5.1.min.js"></script>
	<script src="../js/jquery.js" type="text/javascript" ></script>
		<script src="../js/jquery.ui.core.js"></script>
	<script src="../js/jquery.ui.widget.js"></script>
    <script src="../js/jquery.validate.js" type="text/javascript"></script>
	<script src="../js/jquery.ui.datepicker.js"></script>

	<link rel="stylesheet" type="text/css" href="../css/ui-lightness/jquery-ui-1.8.13.custom.css" />
	<link rel="stylesheet" href="../css/jquery.ui.all.css">
	<link rel="stylesheet" href="../css/mycss.css" type="text/css" />
	<link rel="stylesheet" href="../css/cmxform.css" type="text/css" />

	<style type="text/css">
#signupForm { width: 770px; }
#signupForm label.error {
	margin-left: 10px;
	width: auto;
	display: inline;
}
</style>

<script type="text/javascript">

//http://stackoverflow.com/questions/19840301/jquery-to-validate-phone-number
jQuery.validator.addMethod("phoneBD", function(phone_number, element) {
    phone_number = phone_number.replace(/\s+/g, "");
    return this.optional(element) || phone_number.length > 9 &&
    phone_number.match(/^[\+][0-9]{13}$/);
}, "Please specify a valid phone number");

$().ready(function() {

	// validate the comment form when it is submitted
	$("#commentForm").validate();

	// validate signup form on keyup and submit
	$("#signupForm").validate({
		rules: {
			name: {
				required: true,
				minlength: 2
			},

			password: {
				required: true,
				minlength: 6
			},

			confirm_password: {
				required: true,
				minlength: 6,
				equalTo: "#password"
			},

			birth_date: {
				required: true,
				//minlength: 16
			},

			email: {
				required: true,
				email: true
			},

			cell_phone: {
				required: true,
				minlength: 13,
				phoneBD: true
			},

			hobby: {
				required: true,
			},

		//	home_address: {
			//	required: true,
				//minlength: 10
		//	},
		},
		messages: {

			name: {
				required: "This field is required",
				minlength: "Your username must consist of at least 2 characters"
			},

			password: {
				required: "Please provide a password",
				minlength: "Password must be 6 characters long"
			},

			confirm_password: {
				required: "Please provide a password",
				minlength: "Password must be 6 characters long",
				equalTo: "Please enter the same password as above"
			},

            email: {
				required: 'This field is required',
				email: "Please enter a valid email address"
			},

			cell_phone: {
				required: "This field is required",
				minlength: "Must consist of at least 13 characters e.g. +8801715000000",
				phoneBD:"Please use this format +8801715000000"
			},

			hobby: {
				required: "This field is required",
			},

		//	home_address:{
				//required: "Please enter an home address",
			//	minlength: "Must be 10 characters long",
		//	},
		}
	});
});
</script>

<script type="text/javascript">
	$().ready(function(){
			$("#birth_date").datepicker({						<!--for datepicker-->
				changeMonth:true,
				changeYear:true,
				yearRange:'1970:2014',
				dateFormat: 'yy-mm-dd'
			});
	});
</script>


</head>

<body>
<div id="wrap">
  <div id="header">
    <form method="post" class="search" action="#">
      <p>
        <input name="search_query" class="textbox" type="text" />
        <input name="search" class="button" value="Search" type="submit" />
      </p>
    </form>


   <h1 id="logo">Have A<span> Relax</span></h1>
    <h2 id="slogan">Express your feelings with your words ...</h2>
	</div>

  <div id="menu">
    <ul>
      <li><a href="../index.php">Home</a></li>
			<li><a href="article.php">Articles</a></li>
			<li><a href="#">Team</a></li>
			<li><a href="#">Contact Us</a></li>
      <li><a href="#">Support</a></li>
      <li><a href="#">About</a></li>
    </ul>
  </div>

  <div id="ebody">
  <br/>
  <br/>
  <h2 align='center' style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#32659C;"> Create Your User Account </h2>
  <br/>
			<div style="text-align:;">
				<form class="cmxform" action="signup_submit.php" id="signupForm" method="POST" enctype='multipart/form-data'>
					<table style="width: auto; height: auto; margin: 0 auto;" border="0">

						<tr>
							<td><label>Full Name :</label></td>
							<td><input id="name" name="name" value="<?=isset($data['name'])?$data['name']:'';?>" style="width:300px" /></td>
						</tr>

						<tr>
							<td><label> Password :</label></td>
							<td><input type="password" name="password" id="password" style="width:300px" /></td>
						</tr>

						<tr>
							<td><label>Confirm Password :</label></td>
							<td><input type="password" name="confirm_password" id="confirm_password" style="width:300px" /></td>
						</tr>

						<tr>
							<td><label>Birth Date :</label></td>
							<td><input type="text" name="birth_date" id="birth_date" value="<?=isset($data['birth_date'])?$data['birth_date']:'';?>" style="width:300px" /></td>
						</tr>

						<tr>
							<td><label>Email :</label></td>
							<td><input type="text" name="email" id="email" value="<?=isset($data['email'])?$data['email']:'';?>" style="width:300px" /></td>
						</tr>

						<tr>
							<td><label>Cell Phone :</label></td>
							<td><input type="text" name="cell_phone" id="cell_phone" value="<?=isset($data['cell_phone'])?$data['cell_phone']:'';?>" style="width:300px" /></td>
						</tr>

						<tr>
							<td><label>Gender :</label></td>
							<td><input type="radio" name="gender" id="gender" size="35" value ="male" <?=isset($data['gender'])?($data['gender']=="male"?"checked":""):""?>> Male &nbsp;
								<input type="radio" name="gender" id="gender" size="35" value ="female" <?=isset($data['gender'])?($data['gender']=="female"?"checked":""):""?>> Female</td>
						</tr>


						<tr>
							<td><label>Hobby :</label></td>
							<td><select name="hobby" id="hobby" style="width:300px">
									<option >Selec From the List</option>
									<option value ='Programming' <?=isset($data['hobby'])?($data['hobby']=="Programming"?"selected":""):""?>>Programming</option>
									<option value ='Travelling' <?=isset($data['hobby'])?($data['hobby']=="Travelling"?"selected":""):""?>>Travelling</option>
									<option value ='Reading Books' <?=isset($data['hobby'])?($data['hobby']=="Reading Books"?"selected":""):""?>>Reading Books</option>
									<option value ='Swimming' <?=isset($data['hobby'])?($data['hobby']=="Swimming"?"selected":""):""?>>Swimming</option>
								</select>
							</td>
						</tr>

				<!--		<tr>
							<td><label>Home Address :</label></td>
							<td><textarea style="width:300px" rows="4" cols="40" name="home_address" id="home_address"> <?=isset($data['home_address'])?$data['home_address']:'';?>
			</textarea></td>
						</tr>  -->

						<tr>
							<td><label>Image :</label></td>
							<td><input type = "file" name ='image' style="width:185px" ></td>
						</tr>
					</table>
						<p>
							<input type="hidden" name="action" id="action" value="<?=$action?>">
							<input type="hidden" name="user_id" id="user_id" value="<?=$user_id?>">
						</p>
						<br />
					<div align="center"><input style="width:100px;height:30px;background:#8CB3FF" class="button" type="submit" value="Submit"></div>

				</form>
			</div>

			<br/><br/>

  </div>
  <div id="footer">
  <div id="footer-content">
    <div id="footer-right"> <a href="#">Home</a> | <a href="#">Site Map</a> | <a href="#">RSS Feed</a> </div>
    <div id="footer-left"> &copy; Copyright 2021 <strong>Relax</strong>&nbsp; Designed by: <a href="http://www.relax.com/">Just Chill</a> | <a href="">External Link</a> </div>
  </div>

</div>

</body>

</html>
