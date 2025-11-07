
<!DOCTYPE>

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">

<head>
	<title>MyProject</title>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<link rel="stylesheet" href="../css/mycss.css" type="text/css" />
	<link rel="stylesheet" href="../css/slideshow.css" type="text/css">
	<link rel="stylesheet" href="../css/loginstyle.css">
	<link rel="stylesheet" href="../css/dcaccordion.css" type="text/css" />
	 <script src="pagination.js"></script>

<link href="../css/skins/grey.css" rel="stylesheet" type="text/css" />
<style>
* {
  box-sizing: border-box;
}

/* Create two equal columns that floats next to each other */
.column1 {
  float: left;
  width: 30%;
  padding: 10px;
  height: 100%;


}

.column2 {
  float: left;
  width: 70%;
  padding: 10px;
/*margin-left: 30%; */
	 /*height: fit-content;*/
}
/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;
}
</style>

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
      <li id="current"><a href="../index.php">Home</a></li>
      <li><a href="#">Articles</a></li>
      <li><a href="#">Team</a></li>
      <li><a href="#">Contact Us</a></li>
      <li><a href="#">Support</a></li>
      <li><a href="#">About</a></li>
    </ul>
  </div>

  <div id="ebody">

<div class="row">
  <div class="column1" style="background-color:#98AFC7;">
  <?php
		include_once('user_panel.php');
	?>

  </div>
  <div class="column2" style="background-color:#F8F9F9;">
  <?php
	$getvalue=isset($_GET['p'])?$_GET['p']:'';

		if($getvalue=='blog'):
			include('index.php');
		elseif($getvalue=='post'):
			include_once('article_update.php');
		endif;
	?>

  </div>
</div>




  </div>

  <br/>

	<div id="footer">
  <div id="footer-content">
    <div id="footer-right"> <a href="#">Home</a> | <a href="#">Site Map</a> | <a href="#">RSS Feed</a> </div>
    <div id="footer-left"> &copy; Copyright 2021 <strong>Relax</strong>&nbsp; Designed by: <a href="http://www.relax.com/">Just Chill</a> | <a href="">External Link</a> </div>
  </div>
</div>
</div>
</body>

</html>
