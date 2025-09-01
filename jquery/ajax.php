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

if(isset($_GET['name']))
{
	$name = $_GET['name'];
	
	mysql_select_db($database_CqnaConnection, $CqnaConnection);
	$query_rCheckUser = "SELECT * FROM `user` where name = '$name'";
	$rCheckUser = mysql_query($query_rCheckUser, $CqnaConnection) or die(mysql_error());
	$row_rCheckUser = mysql_fetch_assoc($rCheckUser);
	$totalRows_rCheckUser = mysql_num_rows($rCheckUser);

	if($totalRows_rCheckUser > 0)
	{
		echo "Choose an other name..";
	}
	else
	{
		echo "Avaliable";
	}

	mysql_free_result($rCheckUser);
}
?>
