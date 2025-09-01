<?php require_once('../Connections/CqnaConnection.php'); ?>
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

$userId = $_POST['userId'];
$IdQuestion = $_POST['IdQuestion'];

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rIToo = "SELECT * FROM question_boosts where userId='$userId' and IdQuestion='$IdQuestion'";
$rIToo = mysql_query($query_rIToo, $CqnaConnection) or die(mysql_error());
$row_rIToo = mysql_fetch_assoc($rIToo);
$totalRows_rIToo = mysql_num_rows($rIToo);


//Question boosting
if (($_POST['itoo'] == 'yes') && ($_POST['IdQuestion'] != "" && $totalRows_rIToo == 0)) {
  $insertSQL = sprintf("INSERT INTO question_boosts (IdQuestion, userId) VALUES (%s, %s)",
                       GetSQLValueString($_POST['IdQuestion'], "int"),
                       GetSQLValueString($_POST['userId'], "int"));

  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  $Result1 = mysql_query($insertSQL, $CqnaConnection) or die(mysql_error());
  
 
   echo "<a href=\"javascript:void(0);\" class=\"light_blue\" id=\"itoo\" onclick=\"unitoo(" . $userId . ", " . $IdQuestion . ");\"> (Undo)Me too  </a> ";
  
}

// Un boost question
if (($_POST['IdQuestion'] != "") && ($_POST['unitoo'] == 'yes')) {
  $deleteSQL = sprintf("DELETE FROM question_boosts 
  							WHERE IdQuestion='$IdQuestion' 
								AND userId = '$userId' " );

  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  $Result1 = mysql_query($deleteSQL, $CqnaConnection) or die(mysql_error());

	
	echo "<a href=\"javascript:void(0);\" class=\"light_blue\" id=\"itoo\" onclick=\"itoo(" . $userId . ", " . $IdQuestion . ");\"> Me too  </a> ";
}

mysql_free_result($rIToo);
?>
