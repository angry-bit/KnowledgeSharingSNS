<?php include("dll/logoutRestrictuser.php"); ?>
<?php require_once('Connections/CqnaConnection.php'); ?>
<?php include("dll/RelativeTime.php"); ?>
<?php ob_start(); ?>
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

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
	
	if($_POST['Source'] == "Source?")
	{	
		$Source = "";	
	}
	else 
	{	
		$Source = $_POST['Source']; 
	}
  $AskerLevelInSubject = $_POST['AskerLevelInSubject'];
  $AnswererLevelInSubject = $_POST['AnswererLevelInSubject'];
  $MaxLevelofExperties =  $_POST['MaxLevelofExperties'];
  $QuestionDifficulyValue = $_POST['QuestionDifficulyValue'];
  $MaxDifficultyValueOfSubject = $_POST['MaxDifficultyValueOfSubject'];
  
  //Calculating Impact weight for a single answer and answer information insertion.
  $ImpactWeight = ($AskerLevelInSubject + $AnswererLevelInSubject + $QuestionDifficulyValue)/($MaxLevelofExperties + $MaxLevelofExperties + $MaxDifficultyValueOfSubject);
 
	//Time Stemp
	$date = date_create();
	$AnswerDate = date_format($date, 'Y-m-d H:i:s');

$Answer = addslashes($_POST['Answer']);
  
$insertSQL = sprintf("INSERT INTO answers (IdQuestion, UserId, Answer, Source, Dated, AskerLevelInSubject, AnswererLevelInSubject, 
  							MaxLevelofExperties, QuestionDifficulyValue, MaxDifficultyValueOfSubject, ImpactWeight) 
  						VALUES (%s, %s, '$Answer', '$Source', '$AnswerDate', '$AskerLevelInSubject', '$AnswererLevelInSubject', 
							'$MaxLevelofExperties', '$QuestionDifficulyValue', '$MaxDifficultyValueOfSubject', '$ImpactWeight')",
                       GetSQLValueString($_POST['IdQuestion'], "int"),
                       GetSQLValueString($_POST['UserId'], "int"));

  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  $Result1 = mysql_query($insertSQL, $CqnaConnection) or die(mysql_error());

  $insertGoTo = "AnswerToQuestion.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}

//Querystring variables.

$IdSubject = $_GET['IdSubject'];
$IdQuestion = $_GET['qid'];
$IdAsker = $_GET['akid'];
$QuestionDifficulyValue = $_GET['QuestionDifficulyValue'];

//Maximum Level Of experties
$MaxLevelofExperties = 5;
$userId=$_SESSION['MM_UserId'];

//////////////////////////////////////////////////////////////////////////////////////////////////////////
//TO select an answer as best by session user

if ((isset($_GET['sba']))) {
	
	$IdAnswer = $_GET['IdAnswer'];
	mysql_select_db($database_CqnaConnection, $CqnaConnection);
	$query_rSelectAsBest = "SELECT IdAnswer, IdQuestion, userId, ImpactWeight FROM answers WHERE IdAnswer='$IdAnswer' ";
	$rSelectAsBest = mysql_query($query_rSelectAsBest, $CqnaConnection) or die(mysql_error());
	$row_rSelectAsBest = mysql_fetch_assoc($rSelectAsBest);
	$totalRows_rSelectAsBest = mysql_num_rows($rSelectAsBest);
	
	// Impact weight for best answer 
	$ImpactWeightNew = $row_rSelectAsBest['ImpactWeight'];
	$ImpactWeightNew = $ImpactWeightNew * 5;
	
	$updateSQL = sprintf("UPDATE answers 
  							SET IsSelectedBestAnswer='1', ImpactWeight='$ImpactWeightNew' 
  							WHERE IdAnswer='$IdAnswer'");

  	mysql_select_db($database_CqnaConnection, $CqnaConnection);
  	$Result1 = mysql_query($updateSQL, $CqnaConnection) or die(mysql_error());
	
	//Updating question table field IsQustionResolved
	$updateQuestionSQL = sprintf("UPDATE questions 
  							SET IsQuestionResolved='1' 
  							WHERE IdQuestion='$IdQuestion'");

  	mysql_select_db($database_CqnaConnection, $CqnaConnection);
  	$Result1 = mysql_query($updateQuestionSQL, $CqnaConnection) or die(mysql_error());
	
	$updateGoTo = "AnswerToQuestion.php?qid=" . $IdQuestion . "&akid=" . $IdAsker . "&IdSubject=" . $IdSubject;
    header(sprintf("Location: %s", $updateGoTo));
  
}
////////////////////////////////////////////////////////////////////////////////////////////////////////////
//Reteriving Maximum Difficulty Value of a Subject
	mysql_select_db($database_CqnaConnection, $CqnaConnection);
	$query_rMaxSubjectValue = "SELECT subjects.IdSubject, chapters.IdChapter, topics.IdTopic, 
								(SELECT Max(TopicValue) from topics) as MaxValue
							FROM `cqna`.`subjects`, 
								cqna.chapters, 
								cqna.topics
							WHERE subjects.IdSubject = chapters.IdSubject 
								AND chapters.IdChapter = topics.IdChapter 
								AND subjects.IdSubject = '$IdSubject'";
	
	$rMaxSubjectValue = mysql_query($query_rMaxSubjectValue, $CqnaConnection) or die(mysql_error());
	$row_rMaxSubjectValue = mysql_fetch_assoc($rMaxSubjectValue);
	$totalRows_rMaxSubjectValue = mysql_num_rows($rMaxSubjectValue);
	
	//Topic maximum difficulty value
	$MaxDifficultyValueOfSubject = $row_rMaxSubjectValue['MaxValue'];

//Asker info and its Current experties level
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rAtoQ = "SELECT questions.IdSubject, questions.IdChapter, questions.IdTopic, questions.QuestionTitle, questions.QuestionDetails, IsQuestionResolved,  questions.QuestionDate, user.userId, user.firstName, user.lastName, profile_pictures.ThumbData, user_subjects.UserLevelInSubject
				FROM `cqna`.`questions`
				JOIN user ON questions.userId=user.userId and user.userId='$IdAsker' AND questions.IdQuestion='$IdQuestion'
				JOIN profile_pictures ON user.userId=profile_pictures.userId AND user.userId = '$IdAsker' AND IsDefault='1'
				JOIN user_subjects ON user.userId = user_subjects.userId AND user_subjects.IdSubject = '$IdSubject'				 
				LIMIT 1";
$rAtoQ = mysql_query($query_rAtoQ, $CqnaConnection) or die(mysql_error());
$row_rAtoQ = mysql_fetch_assoc($rAtoQ);
$totalRows_rAtoQ = mysql_num_rows($rAtoQ);

	//Asker Level of experties in a subject;
	$AskerLevelInSubject = $row_rAtoQ['UserLevelInSubject'];	
	$IsQuestionResolved = $row_rAtoQ['IsQuestionResolved'];


//To get session user info
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rSessionUser = "SELECT user.userId, profile_pictures.ThumbData FROM `user`, profile_pictures 
						WHERE user.userId=profile_pictures.userId
							AND profile_pictures.userId='$userId'
							AND profile_pictures.IsDefault='1'
						LIMIT 1";
$rSessionUser = mysql_query($query_rSessionUser, $CqnaConnection) or die(mysql_error());
$row_rSessionUser = mysql_fetch_assoc($rSessionUser);
$totalRows_rSessionUser = mysql_num_rows($rSessionUser);

//To get Answerer (session user) Current Level of experties in a subject
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rAnswererLevelInSubject = "select user.userId, UserLevelInSubject
									FROM user, user_subjects
									  WHERE user.userId = user_subjects.userId
										AND user.userId = '$userId'
										AND user_subjects.IdSubject = '$IdSubject'";
$rAnswererLevelInSubject = mysql_query($query_rAnswererLevelInSubject, $CqnaConnection) or die(mysql_error());
$row_rAnswererLevelInSubject = mysql_fetch_assoc($rAnswererLevelInSubject);
$totalRows_rAnswererLevelInSubject = mysql_num_rows($rAnswererLevelInSubject);
	
	//Answerer level of experties in a subject
	$AnswererLevelInSubject = $row_rAnswererLevelInSubject['UserLevelInSubject'];


//TO get question answers, users who answerered and profile pictures. 
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rQAnswers = "SELECT answers.IdAnswer, answers.IdQuestion, answers.userId, answers.Answer, answers.Source, answers.Dated, IsSelectedBestAnswer, 		
					answers.ImpactWeight, user.userId, user.firstName, user.lastName, profile_pictures.ThumbData, AnsS.userId as IsYouSupport,
					COUNT(answer_support.IdAnswerSupport) 
						AS AnsTotalSupports,
					(SELECT GROUP_CONCAT(answers.userId) 
						FROM answers 
						WHERE answers.IdQuestion = '$IdQuestion' 
						GROUP BY 'all') 
						AS AnsweredUsers
					FROM `cqna`.`answers`
					JOIN user 
						ON (answers.userId=user.userId) 
						AND (answers.IdQuestion='$IdQuestion')
					LEFT JOIN profile_pictures 
						ON (profile_pictures.userId=user.userId) 
						AND (profile_pictures.IsDefault='1')
					LEFT JOIN answer_support AS AnsS 
						ON answers.IdAnswer=AnsS.IdAnswer 
						AND AnsS.userId='$userId'
					LEFT JOIN answer_support 
						ON answers.IdAnswer=answer_support.IdAnswer
					GROUP BY  answers.IdAnswer";
$rQAnswers = mysql_query($query_rQAnswers, $CqnaConnection) or die(mysql_error());
$row_rQAnswers = mysql_fetch_assoc($rQAnswers);
$totalRows_rQAnswers = mysql_num_rows($rQAnswers);

//To updates answer and question table on Select as Best Answers Button operation

//Array of userId who have answered
$answeredUsers = explode(',' ,$row_rQAnswers['AnsweredUsers']);
//print_r($answeredUsers);
$IsSessionUserAnswerd  = in_array($userId, $answeredUsers);

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<!---------------------------------------------------------------------------------------------->
<link href="styles/default.css" rel="stylesheet" type="text/css" />
<link href="styles/buttons.css" rel="stylesheet" type="text/css"/>
<link href="library/AskQuestionStatus/status.css" rel="stylesheet" type="text/css" />
<style type="text/css">
body {
	font-size: 12px;
}
</style>

<!------------------------------------------------------------------------------------->
<script type="text/javascript" src="jquery/jquery.js"></script>
<script type="text/javascript" src="library/AskQuestionStatus/jquery.elastic.js"></script>
<script type="text/javascript" src="jquery/AnswerToQuestion.js"></script>
<script type="text/javascript" src="jquery/itoo.js"></script>
<!------------------------------------------------------------------------------------->

</head>
<body>
<table width="650" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td colspan="2"><table width="670" border="0" align="center" cellpadding="4" cellspacing="0" id="AskerDetails">
      <?php do { ?>
      <tr>
        <td width="63" rowspan="4" align="left" valign="top"><table width="70" border="0" cellspacing="0" cellpadding="0">
          <tr>
              <td><?php 	
			$ImageData = stripslashes($row_rAtoQ['ThumbData']); 
			if($ImageData != "")
			{
				echo '<img width="60" height="60" src="data:image/jpg;base64,'.$ImageData.'" class=picture_border />';
			}
			else
			{
				echo "<img src=\"library/AskQuestionStatus/blankSilhouette.png\" alt=\"\" />";
			}
		?>&nbsp; </td>
            </tr>
        </table></td>
        <td align="left" valign="top"> Asked by <a href="#" class="actorName"><?php echo ucwords($row_rAtoQ['firstName']) . " " . ucwords($row_rAtoQ['lastName']); ?></a> <strong class="date"> .
          <?php 
				$timestemp = $row_rAtoQ['QuestionDate'];
				echo RelativeTime($timestemp); 
				//echo "-" . $IsQuestionResolved;
		  ?>
        </strong></td>
      </tr>
      <tr>
        <td width="571" align="left" valign="top"><a href="javascript:;" class="actorQustion"><?php echo stripslashes($row_rAtoQ['QuestionTitle']); ?></a></td>
      </tr>
      <tr>
        <td align="left" valign="top"><?php echo stripslashes(nl2br($row_rAtoQ['QuestionDetails'])); ?></td>
      </tr>
      <tr>
        <td align="left" valign="top"><?php echo $row_rAtoQ['Viewed']; ?><?php echo $row_rAtoQ['QuestionBoosts']; ?></td>
      </tr>
      <?php } while ($row_rAtoQ = mysql_fetch_assoc($rAtoQ)); ?>
    </table></td>
  </tr>
  <tr>
    <td align="left" valign="top"><table width="80" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td>&nbsp;</td>
      </tr>
    </table></td>
    <td align="left" valign="top">
    
    <?php 
		//one cannot answer of his own question i.e. if session id = askers Id
		if($userId != $IdAsker or $row_rAtoQ['IsQuestionResolved'] == 1){ 
			if(!in_array($userId, $answeredUsers))
			{
	?>
    
    <table width="590" border="0" cellspacing="0" cellpadding="0" id="question_reply">
      <tr>
        <td width="60" align="left" valign="top"><table width="60" border="0" cellspacing="0" cellpadding="0">
          <tr>
              <td><?php 	
			$ImageData = stripslashes($row_rSessionUser['ThumbData']); 
			if($ImageData != "")
			{
				echo '<img width="50" height="50" src="data:image/jpg;base64,'.$ImageData.'" class=picture_border />';
				
			}
			else
			{
				echo "<img src=\"library/AskQuestionStatus/blankSilhouette.png\" alt=\"\" />";
			}
		?>                &nbsp;</td>
            </tr>
        </table></td>
        <td width="525" align="left" valign="top">
        
        <form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
          <table align="left">
            <tr valign="baseline">
              <td colspan="3" align="left" valign="top" nowrap="nowrap"><textarea  name="Answer" class="answer" >What's your answer?</textarea></td>
            </tr>
            <tr valign="baseline">
              <td colspan="3" align="left" valign="top" nowrap="nowrap">
              <textarea name="Source" cols="55" rows="3" class="source">Source?</textarea></td>
            </tr>
            <tr valign="baseline">
              <td width="61" align="left" valign="top" nowrap="nowrap">
              <input type="submit" value="Answer" onmouseover="chkAnswer();" disabled="disabled" id="answer_submit"/>
              </td>
              <td width="95" align="left" valign="top" nowrap="nowrap"><input type="hidden" name="MM_insert" value="form1" />
                <input name="UserId" type="hidden" value="<?php echo $row_rSessionUser['userId']; ?>" />
                <input type="hidden" name="IdQuestion" value="<?php echo $_GET['qid']; ?>" />
                <div id="ans_message" class="ErrorMessage" style="display:none">Enter answer.</div>
                <label for="textarea"></label></td>
              <td width="308" align="left" valign="top" nowrap="nowrap">
              
              <input type="hidden" name="QuestionDifficulyValue" value="<?php echo $QuestionDifficulyValue; ?>" />
              <input type="hidden" name="MaxDifficultyValueOfSubject" value="<?php echo $MaxDifficultyValueOfSubject; ?>" />
              <input type="hidden" name="AskerLevelInSubject" value="<?php echo $AskerLevelInSubject; ?>" />
              <input type="hidden" name="AnswererLevelInSubject" value="<?php echo $AnswererLevelInSubject; ?>" />
              <input type="hidden" name="MaxLevelofExperties" value="<?php echo $MaxLevelofExperties; ?>" />
              
     
          
              </td>
            </tr>
            </table>
        </form>
        
        </td>
      </tr>
    </table>
      
	<?php 
			}
		}// end of if 
	?>
    <?php
	if($userId == $IdAsker ){
	?>
    <table width="590" border="0" cellspacing="0" cellpadding="0" class="ErrorMessage">
      <tr>
        <td>You can't answer your own question. </td>
      </tr>
    </table>
    <?php } //end of if ?>
    
    <?php
		/*if(in_array($userId, $answeredUsers)){
	?>
    <table width="590" border="0" cellspacing="0" cellpadding="0" class="ErrorMessage">
      <tr>
        <td>You have given answer. </td>
      </tr>
    </table>
    <?php } *///end of if ?>
        
    </td>
  </tr>
  <tr>
    <td colspan="2">&nbsp;</td>
  </tr>
  <tr>
    <td width="71" height="103"><table width="80" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td>&nbsp;</td>
      </tr>
    </table></td>
    <td width="599"><table width="590" border="0" cellpadding="0" cellspacing="0">
        <?php do { ?>
          <tr>
            <td align="left" valign="top">
            
            <?php if($row_rQAnswers != 0){ ?>
            
            <table width="590" border="0" cellspacing="0" cellpadding="4" 
            class="<?php 
						if($row_rQAnswers['IsSelectedBestAnswer'] != 1)
							{ echo "all_answers_of_question"; }
							
						if($row_rQAnswers['IsSelectedBestAnswer'] == 1)
							{ echo "BestAnswerSelected"; }
							
					?>
            ">
                <tr>
                  <td width="60" rowspan="3" align="left" valign="top"><table width="60" border="0" align="right" cellpadding="0" cellspacing="0">
                    <tr>
                      <td align="left" valign="top"><?php 	
			$ImageData = stripslashes($row_rQAnswers['ThumbData']); 
			if($ImageData != "")
			{
				echo '<img width="50" height="50" src="data:image/jpg;base64,'.$ImageData.'" class=picture_border />';
				
			}
			else
			{
				echo "<img src=\"library/AskQuestionStatus/blankSilhouette.png\" alt=\"\" />";
			}
		?>                        &nbsp; </td>
                    </tr>
                  </table></td>
                  <td width="530">Answered By 
				  <a href="javascript:;" class="actorName">
				  <?php echo ucwords($row_rQAnswers['firstName']) . " " . ucwords($row_rQAnswers['lastName']) ; ?>
                  </a>
            <strong class="date"> . 
                    <?php 
				$timestemp = $row_rQAnswers['Dated'];
				echo RelativeTime($timestemp);
				//echo "-" . $IsQuestionResolved;
			?>
            </strong>
                  
                  </td>
                </tr>
                <tr>
                  <td><?php echo stripslashes(nl2br($row_rQAnswers['Answer'])); ?></td>
                </tr>
                <tr>
                  <td align="left" valign="top">


<!------------------------------------------------------------
	To show Select Best Answer button conditions to show
		Session user
     	When answers are more then 2
     	When question is not resolved
    Variables
    	$totalRows_rQAnswers 
    ---------------------------------------------------------->

    
  <?php if($userId == $IdAsker && $totalRows_rQAnswers >= 2 && $IsQuestionResolved != 1){ ?>
    <div class="selectAsBestAnswerDiv">
        <a 
            href="AnswerToQuestion.php<?php echo 
													"?qid=" .$IdQuestion . 
													"&akid=" . $IdAsker .
													"&IdSubject=" . $IdSubject .
													"&IdAnswer=" . $row_rQAnswers['IdAnswer'] . 
													"&QuestionDifficulyValue=" . $QuestionDifficulyValue . 
													"&sba"; 
										   ?>" 
           	class="uibutton special">
            Select As Best Answer 
        </a>
    </div>
    <?php } ?>
 
<!----------------------------------------------------------------------->    

    
				<?php if($row_rQAnswers['Source'] != ""){ ?>
                
                 <div>
                 <a href="javascript:;" onclick="sHSource(<?php echo $row_rQAnswers['IdAnswer']; ?>);" class="light_blue"> 
                 	Source: 
                 </a>
                 </div>
                  <div id="<?php echo $row_rQAnswers['IdAnswer']; ?>ans_source" class="ans_source">
				  <?php echo $row_rQAnswers['Source']; ?>
                  </div>
                  <?php } //End of if(source !="" ?></td>
                </tr>
                <tr>
                  <td align="left" valign="top">&nbsp;</td>
                  <td align="left" valign="top">
 
<!----------------------------------------------------------------------------------------------->
<!-- Answer Support coding -->
<!----------------------------------------------------------------------------------------------->
    
<span id="AnsS<?php echo $row_rQAnswers['IdAnswer']; ?>">

<?php if($row_rQAnswers['IsYouSupport'] == "" and $row_rQAnswers['userId'] != $_SESSION['MM_UserId']) { ?>	
    <a 	href="javascript:void(0)" 
    class="light_blue"
        onclick="AnswerSupport(<?php echo $userId . ", " . $row_rQAnswers['IdAnswer'] . ", " . $AnswererLevelInSubject; ?>)" > 
        Answer is helpful?
    </a>
<?php } // End of if condition ?>

<?php if($row_rQAnswers['IsYouSupport'] == $userId) { ?>	
    
    <a 	href="javascript:void(0)"
    	class="light_blue" 
        onclick="UndoAnswerSupport(<?php echo $userId . ", " . $row_rQAnswers['IdAnswer']. ", " . $AnswererLevelInSubject; ?>);"
     >
        (Undo)Answer is helpful?
    </a>
<?php } // End of if condition ?>

</span>
 </td>
                
                </tr>
              
              </table>
            <?php } ?>
            <?php
		/*
		  		  echo  "Question Difficuly Value = " . $QuestionDifficulyValue . "<br/>" . 
						"Subject Max Value = " . $MaxDifficultyValueOfSubject . "<br/>" .
						"Asker Level Of Experties = " . $AskerLevelInSubject . "<br/>" .
						"Answerer Level Of Experties = " . $AnswererLevelInSubject . "<br/>" .
						"Maximum Levels of Experties = " . $MaxLevelofExperties . "<br/>";
						
				$ImpactWeight = ($AskerLevelInSubject + $AnswererLevelInSubject + $QuestionDifficulyValue)/($MaxLevelofExperties + $MaxLevelofExperties + $MaxDifficultyValueOfSubject);
				
				//$best = $ImpactWeight * 5;
				
				echo $ImpactWeight . "<br/>Impact weight new= " . $ImpactWeightNew ;		
					
				//echo $row_rQAnswers['IsSelectedBestAnswer'] . "-" . $row_rQAnswers['ImpactWeight'];
		*/
			?>
            
            </td>
          </tr>
          <?php } while ($row_rQAnswers = mysql_fetch_assoc($rQAnswers)); ?>
    </table></td>
  </tr>
</table>

</body>
</html>
<?php
mysql_free_result($rAnswererLevelInSubject);

mysql_free_result($rQAnswers);

mysql_free_result($rSessionUser);

mysql_free_result($rAtoQ);
?>
