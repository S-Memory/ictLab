<?php
	session_start();
	if(!isset($_SESSION['user_id'])){
		echo "<script>alert('This is protected for unauthorized user.');location.href='../index.php';</script>";
	exit;
	}
//  echo $_SESSION['user_id'];
	include('server.php');
?>
<link rel="stylesheet" href="../css/cmxform.css" type="text/css" />

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
<script src="jquery.min.js"></script>
<link rel="stylesheet" href="main.css">


<link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css">
<link href='./assets/jquery-bar-rating-master/dist/themes/fontawesome-stars.css' rel='stylesheet' type='text/css'>


<center>
	<table>
		<tr>
			<td>
				<form action='#' method ='POST' enctype='multipart/form-data'>
					<font style="font: 1.1em Arial, Helvetica, sans-serif; color: #32659C;"> Post Search: </font>
					<input id="query" name="query" value='' style="width:185px; height:22px;" />
					<input class="btn-style" type='submit' value='Search'>
				</form>
				<br/><br/>
			</td>
		</tr>
	</table>
</center>

<?php
include('../database/db_connection.php');

$page= $_GET["page"];
if($page=="" || $page=="1")
  {
	  $page1=0;
  }
else
  {
	  $page1=($page*5)-5;
  }



if(isset($_POST['query'])):
	$query=$_POST['query'];
	$sql="select * from article where title like '%$query%' order by article_id desc";
	$result=mysqli_query($conn, $sql);
else:
	//$sql="SELECT * FROM article ORDER BY LENGTH(article_id) DESC, article_id DESC";
	   //  SELECT * FROM article ORDER BY LENGTH(article_id) DESC, article_id DESC
	$sql="select * from article ORDER BY LENGTH(article_id) DESC, article_id DESC limit $page1, 5";
	$result=mysqli_query($conn, $sql);
endif;

while($data=mysqli_fetch_assoc($result)){?>
	<center><table border='0' cellspacing='3' cellpadding='3' style='align:center;'>
		<tr style="align:center;">
			<td  width="520px" style="text-align:justify;">

				<?php
				$sqlp="SELECT * FROM user WHERE user_id IN (SELECT user_id FROM post WHERE article_id ='".$data['article_id']."')";
				$resultp=mysqli_query($conn, $sqlp);
				$datap=mysqli_fetch_assoc($resultp);
				?>

				<font style="font: italic 1em Trebuchet MS, Arial, Helvetica, sans-serif; color: #32659C;"><?=isset($datap['name'])?$datap['name']:'';?></font><br/>
				<font style="font: italic 0.9em Trebuchet MS, Arial, Helvetica, sans-serif; color: #64676a;"><?php echo "<b>".$data["title"].": </b>".$data['article_text'];?> </font><br/>
			</td>
		</tr>
		<tr>


			<td align="right">

    <div class="post-info">

				<font style="font: italic 0.9em Trebuchet MS, Arial, Helvetica, sans-serif; color: #32659C;">
				<a href='blog.php?p=blog&q=<?=$data['article_id']?>&page=<?php echo $page;?>'>Comment</a></font>

				<?php
				if($datap['user_id']==$_SESSION['user_id']):
					echo"	<font style='font: italic 0.9em Trebuchet MS, Arial, Helvetica, sans-serif; color: #32659C;'>
					<a href='blog.php?p=post&q=".$data['article_id']."'>&nbsp;| Edit</a>&nbsp;|</font>";
				endif;
				?>

				<i <?php if (userLiked(substr($data['article_id'], 2))): ?>
      		  class="fa fa-thumbs-up like-btn"
      	  <?php else: ?>
      		  class="fa fa-thumbs-o-up like-btn"
      	  <?php endif ?>
      	  data-id="<?php echo substr($data['article_id'], 2) ?>"></i>
      	<span class="likes"><?php echo getLikes(substr($data['article_id'], 2)); ?></span>
			&nbsp;&nbsp;&nbsp;&nbsp;

		<!-- if user dislikes article, style button differently -->
		      	<i
      	  <?php if (userDisliked(substr($data['article_id'], 2))): ?>
      		  class="fa fa-thumbs-down dislike-btn"
      	  <?php else: ?>
      		  class="fa fa-thumbs-o-down dislike-btn"
      	  <?php endif ?>
      	  data-id="<?php echo substr($data['article_id'], 2) ?>"></i>
      	<span class="dislikes"><?php echo getDislikes(substr($data['article_id'], 2)); ?></span>
		</div>
		<?php
		$product_id = substr($data['article_id'], 2);
		$user_id = substr($_SESSION['user_id'], 1);

		 // Star rating
        $query = "SELECT * FROM product_rating WHERE product_id = " . $product_id . " and user_id = " . $user_id;
        $productResult = mysqli_query($conn, $query);
        $getRating = mysqli_fetch_array($productResult);
        $rating = $getRating['rating'];

        // Rating
        $query = "SELECT ROUND(AVG(rating), 1) as numRating FROM product_rating WHERE product_id=".$product_id;
        $avgresult = mysqli_query($conn, $query);
        $fetchAverage = mysqli_fetch_array($avgresult);
        $numRating = $fetchAverage['numRating'];

        if($numRating <= 0){
            $numRating = "Not ratings given.";
        }
?>
        <!-- 5 Star Rating -->
        <select name="star_rating_option" class="rating" id='star_rating_<?php echo $product_id; ?>'
            data-id='rating_<?php echo $product_id; ?>'>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
        </select>

        Rating : <span id='numeric_rating_<?php echo $product_id; ?>'><?php echo $numRating; ?></span>


				<br/><br/>
			</td>
		</tr>
	</table>
	</center>



	<!-- Comment Posts-->

	<?php if(isset($_GET['q'])):
			if($_GET['q']==$data['article_id']):
			$sqlcm="SELECT * FROM comments WHERE cmnt_id IN (SELECT cmnt_id FROM article_comment WHERE article_id ='".$data['article_id']."')";
			$resultcm=mysqli_query($conn, $sqlcm);

		while($datacm=mysqli_fetch_assoc($resultcm)){?>
			<center>
				<table border='0' cellspacing='3' cellpadding='3' style='align:center;' bgcolor="#E5E7E9">
					<tr style="align:center;">
						<td  width="520px" style="text-align:justify;">
						<?php
							$sqlcp="SELECT * FROM user WHERE user_id IN (SELECT user_id FROM replied_by WHERE cmnt_id ='".$datacm['cmnt_id']."')";
							$resultcp=mysqli_query($conn, $sqlcp);
							$datacp=mysqli_fetch_assoc($resultcp);
						?>
							<font style="font: italic 1em Trebuchet MS, Arial, Helvetica, sans-serif; color: black;"><?=isset($datacp['name'])?$datacp['name']:'';?></font><br/>
							<font style="font: italic 0.9em Trebuchet MS, Arial, Helvetica, sans-serif; color: #64676a;"><?=isset($datacm['comments'])?$datacm['comments']:'';?> </font><br/>
						</td>
					</tr>
					<tr>
						<td align="right">
						<?php
							if($datacp['user_id']==$_SESSION['user_id']):
								echo" <font style='font: italic 0.9em Trebuchet MS, Arial, Helvetica, sans-serif; color: #32659C;'>	<a href='blog.php?p=blog&cedit=".$datacm['cmnt_id']."&q=".$data['article_id']."&page=".$page."'>Edit</a></font>";
							endif;
						?>
							<br/>
							<hr/>
						</td>
					</tr>
				</table>
			</center>
		<?php } ?>

		<?php
		if (isset($_GET['cedit'])):
			$sql="select * from comments where cmnt_id='".$_GET['cedit']."'";
			$result=mysqli_query($conn, $sql);
			$data=mysqli_fetch_assoc($result);
			$action='edit';
			$comment_id=$_GET['cedit'];
		else:
			$action='add';
		endif;
		?>
		<center>
		<form action="comment_submit.php" id="signupForm" method="POST" enctype='multipart/form-data'>

			<table border='0' cellspacing='3' cellpadding='3' >
				<tr>
					<p>
				<input type='hidden' name='user_id' id='user_id' value='<?=isset($_SESSION['user_id'])?$_SESSION['user_id']:'';?>'>
				<input type='hidden' name='action' id='action' value='<?=$action?>'>
				<input type='hidden' name='cmnt_id' id='cmnt_id' value='<?=isset($cmnt_id)?$cmnt_id:'';?>'>
				<input type='hidden' name='article_id' id='article_id' value='<?=isset($data['article_id'])?$data['article_id']:'';?>'>
				<input type='hidden' name='posttmp_id' id='posttmp_id' value='<?=isset($_GET['q'])?$_GET['q']:'';?>'>
				<input type='hidden' name='page_no' id='page_no' value='<?=isset($_GET['page'])?$_GET['page']:'';?>'>
			</p>
					<td ><br/> <textarea id='comments' name='comments' cols='50' rows='3'><?=isset($data['comments'])?$data['comments']:'';?> </textarea></td>
					<td><br/><input style="width:65px;height:25px;background:#8CB3FF" class="button" type="submit" value="Submit"></td>
				</tr>
			</table>

		</form>
		</center>
		<br/><br/>
	<?php endif; ?>
	<?php endif; ?>
<?php }?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="./assets/jquery-bar-rating-master/dist/jquery.barrating.min.js"></script>
<script type='text/javascript'>
    $(document).ready(function(){
        $('#star_rating_<?php echo $product_id; ?>').barrating('set',<?php echo $rating; ?>);
    });

    $(function () {
        $('.rating').barrating({
            theme: 'fontawesome-stars',
            onSelect: function (value, text, event) {

                var el = this;
                var el_id = el.$elem.data('id');

                if (typeof (event) !== 'undefined') {
                    var split_id = el_id.split("_");
                    var product_id = split_id[1];
                    $.ajax({
                        url: 'ajax_star_rating.php',
                        type: 'post',
                        data: {
                            product_id: product_id,
                            rating: value
                        },
                        dataType: 'json',
                        success: function (data) {
                            var average = data['numRating'];
                            $('#numeric_rating_' + product_id).text(average);
                        }
                    });
                }
            }
        });
    });
</script>
<?php
$res1 = mysqli_query($conn, "select * from article");
$cou = mysqli_num_rows($res1);

$a=$cou/5;
$a=ceil($a);
echo "<br/>";echo"<br/>";
for($b=1;$b<=$a;$b++)
 {
  ?>

  <a href="blog.php?p=blog&page=<?php echo $b; ?>" style="text-decoration:none"> <?php echo $b.""; ?> </a>
<script src="scripts.js"></script>


<?php
		  }

?>
