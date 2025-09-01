<?php include("../dll/logoutRestrictuser.php"); ?>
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
$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

//////////////////////////////////////////
if(!$_SESSION['MM_UserId'] || !$_POST['userIdMate'])
{
	echo "ERROR";
	exit();	
}
//////////////////////////////////////////

//////////////////////////////////////////
if($_SESSION['MM_UserId'] == $_POST['userIdMate'])
{
	echo "ERROR";
	exit();	
}
//////////////////////////////////////////

//////////////////////////////////////////
if ((isset($_POST['userId'])) && isset($_POST['userIdMate']) && (isset($_SESSION['MM_UserId'])) && $_SESSION['MM_UserId'] != $_POST['userIdMate']) {

$IdSubject = $_POST['IdSubject'];
$userId = $_POST['userId'];
$userIdMate = $_POST['userIdMate'];
$IsConfirm = "0";
////////////////////////////////////////////
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rSubjectMateRequest = "SELECT * FROM subject_mates 
								WHERE (userId='$userId' AND userIdmate='$userIdMate')
									OR (userId='$userIdMate' AND userIdmate='$userId')";
$rSubjectMateRequest = mysql_query($query_rSubjectMateRequest, $CqnaConnection) or die(mysql_error());
$row_rSubjectMateRequest = mysql_fetch_assoc($rSubjectMateRequest);
$totalRows_rSubjectMateRequest = mysql_num_rows($rSubjectMateRequest);

if($totalRows_rSubjectMateRequest > 0)
{
	echo "Request send.";
	exit();
}
mysql_free_result($rSubjectMateRequest);


$insertSQL = sprintf("INSERT INTO subject_mates (userId, userIdMate, IdSubject, IsConfirm) VALUES (%s, %s, %s, %s)",
                       GetSQLValueString($_POST['userIdMate'], "int"), 
                       GetSQLValueString($_SESSION['MM_UserId'], "int"),
                       GetSQLValueString($IdSubject, "int"),
                       GetSQLValueString($IsConfirm, "int"));
 	 mysql_select_db($database_CqnaConnection, $CqnaConnection);
 	 $Result1 = mysql_query($insertSQL, $CqnaConnection) or die(mysql_error());
	 
	 if(isset($_POST['IdSubject']))
	 {
		 echo "Request send";
	 }
	 else
	 {
	 	echo "<span class=uibutton> Request send successfully. </span>";
	 }
}

?>