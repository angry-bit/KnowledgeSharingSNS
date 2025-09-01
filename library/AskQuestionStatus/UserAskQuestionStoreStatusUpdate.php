<?php include("../../dll/logoutRestrictUser.php"); ?>
<?php require_once('../../Connections/CqnaConnection.php'); ?>
<?php include("../../dll/RelativeTime.php"); ?>
<?php
if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  if (PHP_VERSION < 6) {
    $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;
  }
  $theValue = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($theValue) : mysql_escape_string($theValue);

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? doubleval($theValue) : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
}
 
$QuestionTitle = addslashes($_POST['QuestionTitle']);
$QuestionDetails = addslashes($_POST['QuestionDetails']);

$IdSubject = trim($_POST['IdSubject']);
$IdChapter = trim($_POST['IdChapter']);
$IdTopic = trim($_POST['IdTopic']);

if(isset($IdSubject) && $IdChapter == "-1" && $IdTopic == "-1")
{
	$IdChapter = ""; //trim($_POST['IdChapter']);
	$IdTopic = ""; //trim($_POST['IdTopic']);
	//echo $IdSubject . " | ". $IdChapter . " | ". $IdTopic;
}
elseif(isset($IdSubject) && $IdChapter != "-1" && $IdTopic == "-1")
{
	$IdTopic = "";//trim($_POST['IdTopic']);
	//echo $IdSubject . " | ". $IdChapter . " | ". $IdTopic;
}
elseif(isset($IdSubject) && $IdChapter != "-1" && $IdTopic != "-1")
{
	//echo "Topic Level questions";
}
else
{
	exit();
}

///////////////////////////////////////////////////////////

if ($IdSubject != "" or $IdChapter != "" or $IdTopic != "" && $QuestionTitle != "") 
{
//Time Stemp
$date = date_create();
$QuestionDate = date_format($date, 'Y-m-d H:i:s');


$insertSQL = sprintf("INSERT INTO questions (IdQuestion, IdSubject, IdChapter, IdTopic, QuestionTitle, QuestionDetails, userId, IPAddress, QuestionDate) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, '$QuestionDate')",
                       GetSQLValueString($_POST['IdQuestion'], "int"),
                       GetSQLValueString($IdSubject, "int"),
                       GetSQLValueString($IdChapter, "int"),
                       GetSQLValueString($IdTopic, "int"),
                       GetSQLValueString($QuestionTitle, "text"),
                       GetSQLValueString($QuestionDetails, "text"),
                       GetSQLValueString($_SESSION['MM_UserId'], "int"),
                       GetSQLValueString( $_SERVER["REMOTE_ADDR"], "text"));
  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  $Result1 = mysql_query($insertSQL, $CqnaConnection) or die(mysql_error());
}

///////////////////////////////////////////////////////////
$userId = $_SESSION['MM_UserId'];
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rQuestionAsk = "SELECT user.userId, profile_pictures.ThumbData
						FROM user, profile_pictures
						WHERE user.userId=profile_pictures.userId 
							AND user.userId='$userId' 
							AND IsDefault='1'
						LIMIT 1";
							
$rQuestionAsk = mysql_query($query_rQuestionAsk, $CqnaConnection) or die(mysql_error());
$row_rQuestionAsk = mysql_fetch_assoc($rQuestionAsk);
$totalRows_rQuestionAsk = mysql_num_rows($rQuestionAsk);

?>

<link href="status.css" rel="stylesheet" type="text/css" />

<div class="load_status">
  <table width="480" border="0" cellspacing="0" cellpadding="0" class ="userWallSingleQuestion" >
    <tr>
      <td width="52" align="left" valign="top">
      
      <div class="status_img">
      	<?php 	
			$ImageData = stripslashes($row_rQuestionAsk['ThumbData']); 
			if($ImageData != "")
			{
				echo "<a href=profile.php?id=" . $$row_rQuestionAsk['userId'] . ">"; 
				echo '<img width="50" height="50" src="data:image/jpg;base64,'.$ImageData.'" class=picture_border />';
				echo "</a>";
			}
			else
			{
				echo "<img src=\"library/AskQuestionStatus/blankSilhouette.png\" alt=\"\" />";
			}
	?>
      	<!--
     	   <img src="library/AskQuestionStatus/blankSilhouette.png" alt="" />
     	-->
      </div>
      
      </td>
      <td width="523">
     
      <div class="status_text">
      <a href="profile.php?id=<?php echo $_SESSION['MM_UserId']; ?>" class="actorName">
	  		<?php echo $_SESSION['MM_DisplayName']; ?>
       </a>
       <div class="textofQuestionTitle">
			<a href="javascript:;" class="actorQustion"> 
				<?php echo stripslashes($QuestionTitle) ?>
            </a>
       </div>
       
        <div class="textOfQuestionDetails more">
           <?php echo stripslashes(nl2br($QuestionDetails)); ?>
        </div>
       
        <div class="date">
		<?php 
			$timestamp = "2012-03-07 22:54:33" //$row_rQuestionAsk['QuestionDate']; echo RelativeTime($timestamp); 
		?> 
       
       
       <!--
        &middot; 
        
        	<a href="#" class="light_blue">Like</a> &middot; <a href="#" class="light_blue">Answer</a>
        -->
        </div>
      </div>
      
      </td>
    </tr>
  </table>
 </div>
 
  <?php 
mysql_free_result($rQuestionAsk);
?>

