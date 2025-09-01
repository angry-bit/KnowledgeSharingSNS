<?PHP 
//Include connection to database
include('connect.php');

//Get posted values from form
$status=$_POST['status'];
$date=$_POST['date'];

//Strip slashes
$status = stripslashes($status);
$date = stripslashes($date);
 
//Strip tags 
$status = strip_tags($status);
$date = strip_tags($date);

//Inset into database
$insert_status=mysql_query("INSERT INTO status ('status, date') VALUES ('$status','$date')") or die (mysql_error());
while($row=mysql_fetch_array($insert_status)){
$status=$row['status'];
$date=$row['date'];
}


//Line break after every 80
$status = wordwrap($status, 80, "\n", true);

//Line breaks
$status=nl2br($status);

//Display status from data base
echo '<div class="load_status">
<div class="status_img"><img src="blankSilhouette.png" /></div>
<div class="status_text"><a href="#" class="blue">Test Name</a><p class="text">'.$status.'</p>
<div class="date">'.$date.' &middot; <a href="#" class="light_blue">Like</a> &middot; <a href="#" class="light_blue">Comment</a></div>
</div>
<div class="clear"></div>
</div>';
?>