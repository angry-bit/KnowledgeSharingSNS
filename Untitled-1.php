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

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rQnTopics = "SELECT COUNT(DISTINCT questions.IdQuestion) AS SubjectLevelQuestions FROM questions
					JOIN user	ON questions.IdSubject='23' AND questions.IdChapter='27' AND IdTopic='85' AND questions.userId IN ('1','10','11','12','13','15')	
AND Questions.userId = user.userId AND questions.IsQuestionResolved='0'";
$rQnTopics = mysql_query($query_rQnTopics, $CqnaConnection) or die(mysql_error());
$row_rQnTopics = mysql_fetch_assoc($rQnTopics);
$totalRows_rQnTopics = mysql_num_rows($rQnTopics);

echo $row_rQnTopics['SubjectLevelQuestions'];

mysql_free_result($rQnTopics);
?>
