<?php //include("../dll/logoutRestrictuser.php"); ?>
<?php //require_once('../Connections/CqnaConnection.php'); ?>
<?php include("RelativeTime.php"); ?>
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


/*$userId = $_SESSION['MM_UserId'];
////////////////////////////////////////////////////////////////////////////////////////////////////////////
// Select list of frineds (Network)
	mysql_select_db($database_CqnaConnection, $CqnaConnection);
	$query_rMatesNW = "SELECT user.userId FROM user
						JOIN subject_mates
							ON subject_mates.userId=user.userId
							OR subject_mates.userIdMate=user.userId
						WHERE (subject_mates.userId='$userId' OR subject_mates.userIdMate='$userId')
							AND user.userId <> '$userId'
							AND subject_mates.IsConfirm='1'";
	$rMatesNW = mysql_query($query_rMatesNW, $CqnaConnection) or die(mysql_error());
	$row_rMatesNW = mysql_fetch_assoc($rMatesNW);
	$totalRows_rMatesNW = mysql_num_rows($rMatesNW);

$mateNW[] = $userId;
do
{
	$mateNW[] .= $row_rMatesNW['userId'];
}
while($row_rMatesNW = mysql_fetch_assoc($rMatesNW));
//print_r($mateNW);
$mateNW = implode("," , $mateNW);
//echo $mateNW;
*/

require_once("dll/UserMatesNetwork.php");
////////////////////////////////////////////////////////////////////////////////////////////////////////////
$IdSubject=$_GET['IdSubject'];
$IdChapter = $_GET['IdChapter'];
$IdTopic = $_GET['IdTopic'];
$QuestionDifficulyValue = "";

////////////////////////////////////////////////////////////////////////////////////////////////////////////
//Subject Level questions
if(isset($IdSubject) && !isset($IdChapter) && !isset($IdTopic) && !isset($_GET['q']) && !isset($_GET['a']))
{
	mysql_select_db($database_CqnaConnection, $CqnaConnection);
	$query_rMySubjectWall = "SELECT questions.IdQuestion, QuestionTitle, QuestionDetails,QuestionDate, user.userId, user.firstName, 
								user.lastName, profile_pictures.IdPicture, profile_pictures.ThumbData, SerialNumber,
								COUNT(DISTINCT question_boosts.IdQB) as boosts, 
								COUNT(DISTINCT answers.IdAnswer) as TotalAnswers, 
								QB.userId AS IsY0uBoost
							FROM questions
							JOIN user	
								ON IdSubject='$IdSubject' 
								AND IdChapter IS NULL
								AND questions.userId IN ($mateNW)	
								AND Questions.userId = user.userId
								AND questions.IsQuestionResolved != '1'
							LEFT JOIN profile_pictures ON user.userId = profile_pictures.userId 
								AND profile_pictures.IsDefault = '1'
							LEFT JOIN question_boosts ON questions.IdQuestion=question_boosts.IdQuestion
							LEFT JOIN subjects ON questions.IdSubject = subjects.IdSubject
							LEFT JOIN answers ON questions.IdQuestion = answers.IdQuestion
							LEFT JOIN question_boosts AS QB ON questions.IdQuestion=QB.IdQuestion and QB.userId='$userId'
							GROUP BY questions.IdQuestion 
							ORDER BY questions.QuestionDate desc";
	
	$rMySubjectWall = mysql_query($query_rMySubjectWall, $CqnaConnection) or die(mysql_error());
	$row_rMySubjectWall = mysql_fetch_assoc($rMySubjectWall);
	$totalRows_rMySubjectWall = mysql_num_rows($rMySubjectWall);
	
	//Subject level difficulty value of a question
	$QuestionDifficulyValue = $row_rMySubjectWall['SerialNumber']; 
}
///////////////////////////////////////////////////////////////////////////////////////////////////////////
//Chapter Level Questions 
if($IdSubject != "" && $IdChapter != "" && !isset($IdTopic) && !isset($_GET['q']) && !isset($_GET['a']))
{
	mysql_select_db($database_CqnaConnection, $CqnaConnection);
	$query_rMySubjectWall = "SELECT questions.IdQuestion, QuestionTitle, QuestionDetails,QuestionDate, user.userId, user.firstName, 
								user.lastName, profile_pictures.IdPicture, profile_pictures.ThumbData, chapters.ChapterValue,
								COUNT(DISTINCT question_boosts.IdQB) as boosts, 
								COUNT(DISTINCT answers.IdAnswer) as TotalAnswers, QB.userId AS IsY0uBoost
							FROM questions
							JOIN user	
								ON IdSubject='$IdSubject' 
								AND IdChapter='$IdChapter'
								AND IdTopic IS NULL 
								AND questions.userId IN ($mateNW)	
								AND Questions.userId = user.userId
								AND questions.IsQuestionResolved != '1'
							LEFT JOIN profile_pictures ON user.userId = profile_pictures.userId 
								AND profile_pictures.IsDefault = '1'
							LEFT JOIN chapters ON questions.IdChapter = chapters.IdChapter
							LEFT JOIN question_boosts ON questions.IdQuestion=question_boosts.IdQuestion
							LEFT JOIN answers ON questions.IdQuestion=answers.IdQuestion
							LEFT JOIN question_boosts AS QB ON questions.IdQuestion=QB.IdQuestion and QB.userId='$userId'
							GROUP BY questions.IdQuestion 
							ORDER BY questions.QuestionDate desc";
	
	$rMySubjectWall = mysql_query($query_rMySubjectWall, $CqnaConnection) or die(mysql_error());
	$row_rMySubjectWall = mysql_fetch_assoc($rMySubjectWall);
	$totalRows_rMySubjectWall = mysql_num_rows($rMySubjectWall);

	//Chapter level difficulty value of a question
	$QuestionDifficulyValue = $row_rMySubjectWall['ChapterValue'];
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////
//Chapter Level Questions 
if($IdSubject != "" && $IdChapter != "" && !isset($IdTopic) && isset($_GET['q']) && !isset($_GET['a']))
{
	mysql_select_db($database_CqnaConnection, $CqnaConnection);
	$query_rMySubjectWall = "SELECT questions.IdQuestion, QuestionTitle, QuestionDetails,QuestionDate, user.userId, user.firstName, 
								user.lastName, profile_pictures.IdPicture, profile_pictures.ThumbData, chapters.ChapterValue,
								COUNT(DISTINCT question_boosts.IdQB) as boosts, 
								COUNT(DISTINCT answers.IdAnswer) as TotalAnswers, QB.userId AS IsY0uBoost
							FROM questions
							JOIN user	
								ON IdSubject='$IdSubject' 
								AND IdChapter='$IdChapter'
								AND IdTopic IS NULL 
								AND questions.userId='$userId'	
								AND Questions.userId = user.userId
								AND questions.IsQuestionResolved != '1'
							LEFT JOIN profile_pictures ON user.userId = profile_pictures.userId 
								AND profile_pictures.IsDefault = '1'
							LEFT JOIN chapters ON questions.IdChapter = chapters.IdChapter
							LEFT JOIN question_boosts ON questions.IdQuestion=question_boosts.IdQuestion
							LEFT JOIN answers ON questions.IdQuestion=answers.IdQuestion
							LEFT JOIN question_boosts AS QB ON questions.IdQuestion=QB.IdQuestion and QB.userId='$userId'
							GROUP BY questions.IdQuestion 
							ORDER BY questions.QuestionDate desc";
	
	$rMySubjectWall = mysql_query($query_rMySubjectWall, $CqnaConnection) or die(mysql_error());
	$row_rMySubjectWall = mysql_fetch_assoc($rMySubjectWall);
	$totalRows_rMySubjectWall = mysql_num_rows($rMySubjectWall);

	//Chapter level difficulty value of a question
	$QuestionDifficulyValue = $row_rMySubjectWall['ChapterValue'];
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////
//Topic Level Questions
if($IdSubject != "" && $IdChapter != "" && $IdTopic != "" && !isset($_GET['q']) && !isset($_GET['a']))
{
	mysql_select_db($database_CqnaConnection, $CqnaConnection);
	$query_rMySubjectWall = "SELECT questions.IdQuestion, QuestionTitle, QuestionDetails,QuestionDate, user.userId, user.firstName, 
								user.lastName, profile_pictures.IdPicture, profile_pictures.ThumbData, TopicValue,
								COUNT(DISTINCT question_boosts.IdQB) as boosts, 
								COUNT(DISTINCT answers.IdAnswer) as TotalAnswers, QB.userId AS IsY0uBoost
							FROM questions
							JOIN user	
								ON IdSubject='$IdSubject' 
								AND IdChapter='$IdChapter'
								AND IdTopic='$IdTopic'
								AND questions.userId IN ($mateNW)	
								AND Questions.userId = user.userId
								AND questions.IsQuestionResolved != '1'
							LEFT JOIN profile_pictures ON user.userId = profile_pictures.userId 
								AND profile_pictures.IsDefault = '1'
							LEFT JOIN topics ON questions.IdTopic = topics.IdTopic
							LEFT JOIN question_boosts ON questions.IdQuestion=question_boosts.IdQuestion
							LEFT JOIN answers ON questions.IdQuestion=answers.IdQuestion
							LEFT JOIN question_boosts AS QB ON questions.IdQuestion=QB.IdQuestion and QB.userId='$userId'
							GROUP BY questions.IdQuestion 
							ORDER BY questions.QuestionDate desc";
	
	$rMySubjectWall = mysql_query($query_rMySubjectWall, $CqnaConnection) or die(mysql_error());
	$row_rMySubjectWall = mysql_fetch_assoc($rMySubjectWall);
	$totalRows_rMySubjectWall = mysql_num_rows($rMySubjectWall);
	
	//Topic level difficulty value of a question
	$QuestionDifficulyValue = $row_rMySubjectWall['TopicValue'];
}
///////////////////////////////////////////////////////////////////////////////////////////////////////////
//User Questions in a specific topic
if($IdSubject != "" && $IdChapter != "" && $IdTopic != "" && isset($_GET['q']) && !isset($_GET['a']))
{
	mysql_select_db($database_CqnaConnection, $CqnaConnection);
	$query_rMySubjectWall = "SELECT questions.IdQuestion, questions.QuestionTitle, questions.QuestionDetails, questions.IsQuestionResolved,
							 	questions.QuestionDate, user.userId, user.firstName, user.lastName, profile_pictures.IdPicture, 
							 	profile_pictures.ThumbData, topics.TopicValue, 
							 COUNT(DISTINCT question_boosts.IdQB) as boosts, 
							 COUNT(DISTINCT answers.IdAnswer) as TotalAnswers, 
							 QB.userId AS IsY0uBoost
							 FROM questions
							 JOIN user 
							 	ON IdSubject='$IdSubject'
								AND IdChapter='$IdChapter'
								AND IdTopic = '$IdTopic'
								AND questions.userId = '$userId'
								AND Questions.userId = user.userId
							 LEFT JOIN profile_pictures 
							 	ON user.userId = profile_pictures.userId 
								AND profile_pictures.IsDefault = '1'
							LEFT JOIN topics 
								ON questions.IdTopic = topics.IdTopic
							LEFT JOIN question_boosts 
								ON questions.IdQuestion=question_boosts.IdQuestion
							LEFT JOIN answers 
								ON questions.IdQuestion=answers.IdQuestion
							LEFT JOIN question_boosts AS QB 
								ON questions.IdQuestion=QB.IdQuestion 
								AND QB.userId='$userId'
							GROUP BY questions.IdQuestion
							ORDER BY QuestionDate DESC;";
								
								
	$rMySubjectWall = mysql_query($query_rMySubjectWall, $CqnaConnection) or die(mysql_error());
	$row_rMySubjectWall = mysql_fetch_assoc($rMySubjectWall);
	$totalRows_rMySubjectWall = mysql_num_rows($rMySubjectWall);
	
	//Topic level difficulty value of a question
	$QuestionDifficulyValue = $row_rMySubjectWall['TopicValue'];
}
///////////////////////////////////////////////////////////////////////////////////////////////////////////

?>
<link href="../library/AskQuestionStatus/status.css" rel="stylesheet" type="text/css">
<?php if($totalRows_rMySubjectWall > 0) { ?>
  <?php do { ?>    
  <div class="load_status">
   <table width="480" border="0" cellspacing="0" cellpadding="0" 
     	class ="userWallSingleQuestion" >
  <tr>
    <td width="52" align="left" valign="top">
    <div class="status_img">
    <?php 	
			$ImageData = stripslashes($row_rMySubjectWall['ThumbData']); 
			if($ImageData != "")
			{
				echo "<a href=profile.php?id=" . $row_rMySubjectWall['userId'] . ">"; 
				echo '<img width="50" height="50" src="data:image/jpg;base64,'.$ImageData.'" class=picture_border />';
				echo "</a>";
			}
			else
			{
				echo "<img src=\"library/AskQuestionStatus/blankSilhouette.png\" alt=\"\" />";
			}
	?>
    
    </div></td>
    <td width="523">
    
    <div class="status_text"><a href="profile.php?id=<?php echo $row_rMySubjectWall['userId']; ?>" class="actorName">
	<?php 
		$asker = ucwords($row_rMySubjectWall['firstName']) . " " . ucwords($row_rMySubjectWall['lastName']); 
		echo $asker;
	?></a>
   <span class="date">
<?php
		$timestemp = $row_rMySubjectWall['QuestionDate'];
		echo "asked question, " . RelativeTime($timestemp);
		//echo " - Question Difficulty Value = " . $QuestionDifficulyValue;
		//echo " - Question Difficulty Value = " . $TopicMaxDifficultyValue; 

?>
</span>
<div class="textofQuestionTitle">
  <a 
  	href="javascript:;" 
    class="actorQustion" 
  	onclick="answerToQuestion(<?php 
										echo $row_rMySubjectWall['IdQuestion'] . ", " . //Is Of the question
											 $row_rMySubjectWall['userId'] . ", " . 	//Asker Id
											 $IdSubject . ", " .						//Subject Id
											 $QuestionDifficulyValue 					//Difficulty value of the question
								; ?>);"
  >
    <?php echo stripslashes($row_rMySubjectWall['QuestionTitle']); ?>
  </a>
</div>
      <div class="textOfQuestionDetails more">
           <?php echo stripslashes(nl2br($row_rMySubjectWall['QuestionDetails'])); ?>
          </div>
        <div class="date">
<!--------------------------------------------------------------------------------------------------->
<!-- Me Too button -->
<!--------------------------------------------------------------------------------------------------->
<span id="me2<?php echo $row_rMySubjectWall['IdQuestion']; ?>">

   <?php if($row_rMySubjectWall['IsY0uBoost'] == $userId){ // condition for session user boost.?> 
        <a href="javascript:void(0);" class="light_blue" id="itoo" onclick="unitoo(<?php echo $userId . ", ". $row_rMySubjectWall['IdQuestion']; ?>);">
        (Undo)Me too</a> 
      <?php } //end of if condition ?>


	<?php if($row_rMySubjectWall['IsY0uBoost'] == ""){ ?> 
        <a href="javascript:void(0);" class="light_blue" id="itoo" onclick="itoo(<?php echo $userId . ", ". $row_rMySubjectWall['IdQuestion']; ?>);">
        Me too</a> 
       <?php } ?>
</span>
<?php
	$totalBoosts = $row_rMySubjectWall['boosts'];
	if($totalBoosts > 1)
	{
		echo " &middot; " . $totalBoosts . " Boosts";
	}
	if($totalBoosts == 1)
	{
		echo " &middot; " . $totalBoosts . " Boost";
	}
?>
<!--------------------------------------------------------------------------------------------------->
&middot;        
         <a href="javascript:;" 
         	onclick="answerToQuestion(<?php 
											echo $row_rMySubjectWall['IdQuestion'] . ", " . //Is Of the question
												 $row_rMySubjectWall['userId'] . ", " . 	//Asker Id
												 $IdSubject . ", " .						//Subject Id
												 $QuestionDifficulyValue 					//Difficulty value of the question
									; ?>);" 
        	class="light_blue">Answer</a> &middot;  
        
         <?php 
		 	$totalAnswers = $row_rMySubjectWall['TotalAnswers']; 
			if($totalAnswers > 1)
			{
				echo $totalAnswers . " answers";
			}
			else
			{
				echo $totalAnswers . " answer";
			}
				
		 ?>      
          </div> 
    </div>
       </td>
  </tr>
   </table>
</div>
    <?php } while ($row_rMySubjectWall = mysql_fetch_assoc($rMySubjectWall)); ?>
  <?php } ?>
<?php 

if(isset($IdSubject) && !isset($IdChapter) && !isset($IdTopic))
{
	//mysql_free_result($rMySubjectWall);
}
mysql_free_result($rMatesNW);
?>