<?php require_once('../Connections/CqnaConnection.php'); ?>
<?php include("../dll/logoutRestrictuser.php"); ?>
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

$userId = $_POST['userId'];
$IdAnswer = $_POST['IdAnswer'];
$SupporterLevelInSubject = $_POST['SupporterLevelInSubject'];

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rAnswer = "SELECT IdAnswer, AskerLevelInSubject, AnswererLevelInSubject, MaxLevelofExperties, QuestionDifficulyValue, MaxDifficultyValueOfSubject 
					FROM answers
					WHERE IdAnswer = '$IdAnswer'";
$rAnswer = mysql_query($query_rAnswer, $CqnaConnection) or die(mysql_error());
$row_rAnswer = mysql_fetch_assoc($rAnswer);
$totalRows_rAnswer = mysql_num_rows($rAnswer);

//Variable 
$AskerLevelInSubject = $row_rAnswer['AskerLevelInSubject'];
$AnswererLevelInSubject = $row_rAnswer['AnswererLevelInSubject'];
$MaxLevelofExperties = $row_rAnswer['MaxLevelofExperties'];
$QuestionDifficulyValue = $row_rAnswer['QuestionDifficulyValue'];
$MaxDifficultyValueOfSubject = $row_rAnswer['MaxDifficultyValueOfSubject'];

/* 
 echo "Asker Level = " . $AskerLevelInSubject . "<br/>" . 
	 "Answerer Level = " . $AnswererLevelInSubject . "<br/>" . 
	 "Max Level of Experties = " . $MaxLevelofExperties . "<br/>" . 
	 "Question Difficulty Value = " . $QuestionDifficulyValue . "<br/>" .  
	 "Subject max difficulty value = " . $MaxDifficultyValueOfSubject . "<br/>" . 
	 "Answer supporter level = " . $SupporterLevelInSubject . "<br/>";
*/

//To calculate the impact weight
$ImpactWeight = ($AskerLevelInSubject + $AnsSupporterLevelInSubject + $AnswererLevelInSubject + $QuestionDifficulyValue)/($MaxLevelofExperties + $MaxLevelofExperties + $MaxLevelofExperties + $MaxDifficultyValueOfSubject);
	
$ImpactWeight = $ImpactWeight * 2;

//echo $ImpactWeight;

//Answer Support 
if($_POST['support'] == "yes") {
  $insertSQL = sprintf("INSERT INTO answer_support 
								(IdAnswer, 
								userId, 
								AskerLevelInSubject, 
								AnswererLevelInSubject, 
								SupporterLevelInSubject, 
								MaxLevelOfExperties, 
								QuestionDifficultyValue, 
								MaxDifficultyValueOfSubject, 
								ImpactWeight) 
						VALUES ('$IdAnswer', 
								'$userId', 
								'$AskerLevelInSubject', 
								'$AnswererLevelInSubject', 
								'$SupporterLevelInSubject', 
								'$MaxLevelofExperties', 
								'$QuestionDifficulyValue', 
								'$MaxDifficultyValueOfSubject', 
								'$ImpactWeight')");

  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  $Result1 = mysql_query($insertSQL, $CqnaConnection) or die(mysql_error());
  
    echo "<a href=\"javascript:void(0);\" class=\"light_blue\" id=\"itoo\" onclick=\"UndoAnswerSupport(" . $userId . ", " . $IdAnswer . ", " . $SupporterLevelInSubject .");\"> (Undo)Answer is helpful?  </a> ";
}

// Undo answer support
if ((isset($_POST['userId'])) && ($_POST['userId'] != "") && $_POST['unsupport'] == "yes") 
{
  $deleteSQL = sprintf("DELETE FROM answer_support 
  						WHERE IdAnswer='$IdAnswer' 
							AND userId='$userId' ");

  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  $Result1 = mysql_query($deleteSQL, $CqnaConnection) or die(mysql_error());
  
  echo "<a href=\"javascript:void(0);\" class=\"light_blue\" id=\"itoo\" onclick=\"AnswerSupport(" . $userId . ", " . $IdAnswer . ", " . $SupporterLevelInSubject .");\"> Answer is helpful?  </a> ";
}

mysql_free_result($rAnswer);
?>