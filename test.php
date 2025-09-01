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

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_GET['sba']))) {
	
	$IdAnswer = $_GET['IdAnswer'];
	mysql_select_db($database_CqnaConnection, $CqnaConnection);
	$query_rSelectAsBest = "SELECT IdAnswer, IdQuestion, userId, ImpactWeight FROM answers WHERE IdAnswer='$IdAnswer' ";
	$rSelectAsBest = mysql_query($query_rSelectAsBest, $CqnaConnection) or die(mysql_error());
	$row_rSelectAsBest = mysql_fetch_assoc($rSelectAsBest);
	$totalRows_rSelectAsBest = mysql_num_rows($rSelectAsBest);


	$ImpactWeight = $row_rSelectAsBest['ImpactWeight'];
	$ImpactWeight = $ImpactWeight * 5;
	
	
	
  $updateSQL = sprintf("UPDATE answers 
  							SET IsSelectedBestAnswer='1', IsResolved='1', ImpactWeight='$ImpactWeight' 
  							WHERE IdAnswer='$IdAnswer'");

  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  $Result1 = mysql_query($updateSQL, $CqnaConnection) or die(mysql_error());

  $updateGoTo = "test.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
  <table align="center">
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">IsSelectedBestAnswer:</td>
      <td><input type="text" name="IsSelectedBestAnswer" value="" size="32" /></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">IsResolved:</td>
      <td><input type="text" name="IsResolved" value="" size="32" /></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">ImpactWeight:</td>
      <td><input type="text" name="ImpactWeight" value="<?php echo htmlentities($row_rSelectAsBest['ImpactWeight'], ENT_COMPAT, 'utf-8'); ?>" size="32" /></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">&nbsp;</td>
      <td><input type="submit" value="Update record" /></td>
    </tr>
  </table>
  <input type="hidden" name="MM_update" value="form1" />
  <input type="hidden" name="IdAnswer" value="<?php echo $row_rSelectAsBest['IdAnswer']; ?>" />
</form>
<p>&nbsp;</p>
</body>
</html>
<?php
mysql_free_result($rSelectAsBest);
?>
