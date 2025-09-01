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
	
	if($_POST['Source'] == "Answer\'s source? (optional)"){	$Source = "";	}
	else {	$Source = $_POST['Source']; }
	
  $insertSQL = sprintf("INSERT INTO answers (IdQuestion, UserId, Answer, Source) VALUES (%s, %s, %s, '$Source')",
                       GetSQLValueString($_POST['IdQuestion'], "int"),
                       GetSQLValueString($_POST['UserId'], "int"),
                       GetSQLValueString($_POST['Answer'], "text"));

  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  $Result1 = mysql_query($insertSQL, $CqnaConnection) or die(mysql_error());

  $insertGoTo = "AnswerToQuestion.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}


$IdQuestion = $_GET['qid'];
$IdAsker = $_GET['akid'];
$userId=$_SESSION['MM_UserId'];

//For asker info
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rAtoQ = "SELECT questions.IdSubject, questions.IdChapter, questions.IdTopic, questions.QuestionTitle, questions.QuestionDetails, questions.QuestionDate, user.userId, user.firstName, user.lastName, profile_pictures.ThumbData
				FROM `cqna`.`questions`
				JOIN user ON questions.userId=user.userId and user.userId='$IdAsker' AND questions.IdQuestion='$IdQuestion'
				JOIN profile_pictures ON user.userId=profile_pictures.userId AND user.userId = '$IdAsker' AND IsDefault='1' 
				LIMIT 1";
$rAtoQ = mysql_query($query_rAtoQ, $CqnaConnection) or die(mysql_error());
$row_rAtoQ = mysql_fetch_assoc($rAtoQ);
$totalRows_rAtoQ = mysql_num_rows($rAtoQ);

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


//TO get question answers, users who answerered and profile pictures. 
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rQAnswers = "SELECT answers.IdAnswer, answers.IdQuestion, answers.userId, answers.Answer, answers.Source, answers.Dated, user.firstName, user.lastName, profile_pictures.ThumbData,
(SELECT GROUP_CONCAT(answers.userId) FROM answers WHERE answers.IdQuestion = '$IdQuestion' GROUP BY 'all') AS AnsweredUsers
					FROM `cqna`.`answers`
					JOIN user 
						ON (answers.userId=user.userId) 
						AND (answers.IdQuestion='$IdQuestion')
					JOIN profile_pictures 
						ON (profile_pictures.userId=user.userId)
						AND (profile_pictures.IsDefault='1') 
					GROUP BY answers.IdAnswer";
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
			?>
        </strong></td>
      </tr>
      <tr>
        <td width="571" align="left" valign="top"><a href="javascript:;" class="actorQustion"><?php echo stripslashes($row_rAtoQ['QuestionTitle']); ?></a></td>
      </tr>
      <tr>
        <td align="left" valign="top"><?php echo stripslashes($row_rAtoQ['QuestionDetails']); ?></td>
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
		if($userId != $IdAsker){ 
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
              <td colspan="3" align="left" valign="top" nowrap="nowrap"><textarea name="Source" cols="55" rows="3" class="source">source?</textarea></td>
            </tr>
            <tr valign="baseline">
              <td width="61" align="left" valign="top" nowrap="nowrap">
              <input type="submit" value="Answer" onmouseover="chkAnswer();" disabled="disabled" id="answer_submit"/>
              </td>
              <td width="112" align="left" valign="top" nowrap="nowrap"><input type="hidden" name="MM_insert" value="form1" />
                <input name="UserId" type="hidden" value="<?php echo $row_rSessionUser['userId']; ?>" />
                <input type="hidden" name="IdQuestion" value="<?php echo $_GET['qid']; ?>" />
                <div id="ans_message" class="ErrorMessage" style="display:none">Enter answer.</div>
                <label for="textarea"></label></td>
              <td width="291" align="left" valign="top" nowrap="nowrap">&nbsp;</td>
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
	if($userId == $IdAsker){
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
            
            <table width="590" border="0" cellspacing="0" cellpadding="4" class="all_answers_of_question">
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
			?>
            </strong>
                  
                    </td>
                </tr>
                <tr>
                  <td><?php echo $row_rQAnswers['Answer']; ?></td>
                </tr>
                <tr>
                  <td align="left" valign="top">
<!-- To show Select Best Answer button ----------------------------------->
 
<!----------------------------------------------------------------------->    
    
				<?php if($row_rQAnswers['Source'] != ""){ ?>
                
                 <div>
                 <a href="javascript:;" onclick="sHSource(<?php echo $row_rQAnswers['IdAnswer']; ?>);" class="light_blue"> 
                 	Source: 
                 </a>
                 </div>
                  <div id="<?php echo $row_rQAnswers['IdAnswer']; ?>ans_source" style="display:none" class="ans_source">
				  <?php echo $row_rQAnswers['Source']; ?>
                  </div>
                  <?php } //End of if(source !="" ?></td>
                </tr>
                <tr>
                  <td colspan="2">&nbsp;</td>
                </tr>
              </table>
           <?php } ?>  
              </td>
          </tr>
          <?php } while ($row_rQAnswers = mysql_fetch_assoc($rQAnswers)); ?>
    </table></td>
  </tr>
</table>
</body>
</html>
<?php
mysql_free_result($rQAnswers);

mysql_free_result($rSessionUser);

mysql_free_result($rAtoQ);
?>
