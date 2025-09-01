<?php include("../dll/logoutRestrictUser.php"); ?>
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


mysql_select_db($database_CqnaConnection, $CqnaConnection);


// If mate request accepted

if($_POST['acceptMate'] == "acceptMate")
{
	$userIdMate = $_POST['userIdMate'];
	$userId = $_SESSION['MM_UserId'];
	
	// To get values form the subject_mate table. 
	$query_rGetReqMate = "SELECT * FROM subject_mates 
						  WHERE userId = '$userId' AND userIdMate = '$userIdMate' ";
	$rGetReqMate = mysql_query($query_rGetReqMate, $CqnaConnection) or die(mysql_error());
	$row_rGetReqMate = mysql_fetch_assoc($rGetReqMate);
	$totalRows_rGetReqMate = mysql_num_rows($rGetReqMate);
	
	if($totalRows_rGetReqMate == 0)
	{
		echo 'Error, Try some other time.';
		exit();
	}
	if($totalRows_rGetReqMate == 1)
	{ 
		$update_rGetReqMate = mysql_query("UPDATE subject_mates 
											SET IsConfirm = '1'
											WHERE userId = '$userId' 
											AND userIdMate = '$userIdMate'");
		echo "<a href=# class=uibutton>Now you are mates</a>";
	
	}
	
mysql_free_result($rGetReqMate);
}

if($_POST['denyMate'] == "denyMate")
{
	$userIdMate = $_POST['userIdMate'];
	$userId = $_SESSION['MM_UserId'];
	
	// To get values form the subject_mate table. 
	$query_rGetReqMate = "SELECT * FROM subject_mates 
							WHERE (userId = '$userId' AND userIdMate = '$userIdMate')
							OR (userId = '$userIdMate' AND userIdMate = '$userId') ";
	$rGetReqMate = mysql_query($query_rGetReqMate, $CqnaConnection) or die(mysql_error());
	$row_rGetReqMate = mysql_fetch_assoc($rGetReqMate);
	$totalRows_rGetReqMate = mysql_num_rows($rGetReqMate);
	
	if($totalRows_rGetReqMate == 0)
	{
		echo 'Error, Try some other time ().';
		exit();
	}
	if($totalRows_rGetReqMate == 1)
	{ 
		$update_rGetReqMate = mysql_query("DELETE FROM subject_mates 
											WHERE (userId = '$userId' AND userIdMate = '$userIdMate')
												OR (userId = '$userIdMate' AND userIdMate = '$userId')");
		echo "<a href=# class=uibutton>Denied Successfully</a>";
	}
	
	mysql_free_result($rGetReqMate); //Close connection
}

?>
