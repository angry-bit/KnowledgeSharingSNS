<?php require_once('Connections/CqnaConnection.php'); ?>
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

$IdSubject = $_GET['IdSubject'];
$userId = $_SESSION['MM_UserId'];

/////////////////////////////////////////////////////////////////////////////////////////////////////
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rTotalQuestionsAsked = "SELECT COUNT(questions.IdQuestion) AS TotalQuestionInSubject 
								FROM questions 
								WHERE questions.userId='$userId' 
									AND questions.IdSubject='$IdSubject' 
								LIMIT 1";
$rTotalQuestionsAsked = mysql_query($query_rTotalQuestionsAsked, $CqnaConnection) or die(mysql_error());
$row_rTotalQuestionsAsked = mysql_fetch_assoc($rTotalQuestionsAsked);
$totalRows_rTotalQuestionsAsked = mysql_num_rows($rTotalQuestionsAsked);

$TotalQuestionInSubject=$row_rTotalQuestionsAsked['TotalQuestionInSubject'];


/////////////////////////////////////////////////////////////////////////////////////////////////////
// TO reterive user answer impact weight 
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rUserAnswerIW = "SELECT questions.IdSubject, answers.userId,
						COUNT(answers.IdAnswer) AS TotalAnswersInSubject,
						COUNT(ans.IdAnswer) AS BestAnswersInSubject,
						SUM(answers.ImpactWeight) AS TotalIWOfAnswers
						FROM questions
						JOIN answers ON questions.IdQuestion=answers.IdQuestion 
							AND questions.IdSubject='$IdSubject' AND answers.userId='$userId'
						LEFT JOIN answers AS ans 
							ON questions.IdQuestion=ans.IdQuestion 
							AND ans.userId='$userId' 
							AND ans.IsSelectedBestAnswer='1'
						GROUP BY answers.userId
						LIMIT 1";
$rUserAnswerIW = mysql_query($query_rUserAnswerIW, $CqnaConnection) or die(mysql_error());
$row_rUserAnswerIW = mysql_fetch_assoc($rUserAnswerIW);
$totalRows_rUserAnswerIW = mysql_num_rows($rUserAnswerIW);

$TotalAnswersInSubject = $row_rUserAnswerIW['TotalAnswersInSubject'];
$BestAnswersInSubject = $row_rUserAnswerIW['BestAnswersInSubject'];
$TotalIWOfAnswers = $row_rUserAnswerIW['TotalIWOfAnswers'];

// To get the impact of answers which the session user have supported
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rISupportAns = "SELECT questions.IdSubject, answer_support.userId,
						COUNT(DISTINCT answer_support.IdAnswerSupport) AS TotalNoOfAnsISupported ,
						SUM(answer_support.ImpactWeight) AS TotalIWOfAnsISupported
						FROM questions
						JOIN answers 
							ON questions.IdQuestion=answers.IdQuestion
						JOIN answer_support 
							ON answers.IdAnswer=answer_support.IdAnswer
							AND answer_support.userId='$userId'
							AND questions.IdSubject='$IdSubject'
							GROUP BY answer_support.userId
						LIMIT 1";
$rISupportAns = mysql_query($query_rISupportAns, $CqnaConnection) or die(mysql_error());
$row_rISupportAns = mysql_fetch_assoc($rISupportAns);
$totalRows_rISupportAns = mysql_num_rows($rISupportAns);

$TotalNoOfAnsISupported = $row_rISupportAns['TotalNoOfAnsISupported'];
$TotalIWOfAnsISupported = $row_rISupportAns['TotalIWOfAnsISupported'];

//Other community members in subject supported my answers and its impact weight
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rMyAnsSupported = "SELECT answers.userId, questions.IdSubject,
							COUNT(DISTINCT answer_support.IdAnswerSupport) AS TotalNoOfMyAnsSupported,
							SUM(answer_support.ImpactWeight) AS TotalIWOfMyAnsSupported
							FROM questions
							JOIN answers 
								ON questions.IdQuestion=answers.IdQuestion 
								AND questions.IdSubject='$IdSubject' AND answers.userId='$userId'
							JOIN answer_support 
								ON answers.IdAnswer=answer_support.IdAnswer
							GROUP BY answers.userId
							LIMIT 1";
$rMyAnsSupported = mysql_query($query_rMyAnsSupported, $CqnaConnection) or die(mysql_error());
$row_rMyAnsSupported = mysql_fetch_assoc($rMyAnsSupported);
$totalRows_rMyAnsSupported = mysql_num_rows($rMyAnsSupported);

$TotalNoOfMyAnsSupported = $row_rMyAnsSupported['TotalNoOfMyAnsSupported'];
$TotalIWOfMyAnsSupported = $row_rMyAnsSupported['TotalIWOfMyAnsSupported'];


$TotalIWInSubject = $TotalIWOfAnswers + $TotalIWOfAnsISupported + $TotalIWOfMyAnsSupported;

if($TotalIWInSubject >= 0 && $TotalIWInSubject < 20)
{
	$UserLevelInSubject = 1;
}
elseif($TotalIWInSubject >= 20 && $TotalIWInSubject < 40)
{
	$UserLevelInSubject = 2;
}
elseif($TotalIWInSubject >= 40 && $TotalIWInSubject < 60)
{
	$UserLevelInSubject = 3;
}
elseif($TotalIWInSubject >= 60 && $TotalIWInSubject < 80)
{
	$UserLevelInSubject = 4;
}
else
{
	$UserLevelInSubject = 5;
}

//if (isset($_GET['IdSubject'])) 
//{
  $updateSQL = sprintf("UPDATE user_subjects 
  						SET 
							UserLevelInSubject='$UserLevelInSubject',
							TotalQuestionInSubject='$TotalQuestionInSubject', 
							TotalAnswersInSubject='$TotalAnswersInSubject', 
							BestAnswersInSubject='$BestAnswersInSubject', 
							TotalIWOfAnswers='$TotalIWOfAnswers', 
							TotalNoOfAnsISupported='$TotalNoOfAnsISupported', 
							TotalIWOfAnsISupported='$TotalIWOfAnsISupported', 
							TotalNoOfMyAnsSupported='$TotalNoOfMyAnsSupported', 
							TotalIWOfMyAnsSupported='$TotalIWOfMyAnsSupported', 
							TotalIWInSubject='$TotalIWInSubject'
						WHERE 
							IdSubject='$IdSubject' AND 
							userId='$userId'");

  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  $Result1 = mysql_query($updateSQL, $CqnaConnection) or die(mysql_error());
//}

/////////////////////////////////////////////////////////////////////////////////////
?>
<?php if(!isset($_GET['pd'])){ ?>

<table width="255" border="0" cellspacing="0" cellpadding="0" id="SuggestedSubjectMatesTitle">
  <tr>
    <th align="left" valign="middle">Reputation</th>
  </tr>
  <tr>
    <td>
    <?php
    	echo "Level: " . $UserLevelInSubject;
	?>
    
    
    </td>
  </tr>
  <tr>
    <td>
    <?php 
		echo "Questions Asked: " . $TotalQuestionInSubject;
	?>
		</td>
  </tr>
  <tr>
    <td>
    <?php
    	echo "Answers: " . $TotalAnswersInSubject;
	?>
	</td>
  </tr>
  <tr>
    <td>
	<?php
    	echo "Best Answers: " . $BestAnswersInSubject;
	?>	
	</td>
  </tr>
  <tr>
    <td>
    <?php
    	echo "Total Points: " . $TotalIWInSubject;
	?>
    </td>
  </tr>
</table>

<?php } ?>
<?php
mysql_free_result($rUserAnswerIW);
mysql_free_result($rISupportAns);
mysql_free_result($rMyAnsSupported);
mysql_free_result($rTotalQuestionsAsked);
?>
