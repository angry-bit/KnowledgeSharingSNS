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

$colname_rProfile = "-1";
if (isset($_GET['id'])) {
  $colname_rProfile = $_GET['id'];
}
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rProfile = sprintf("SELECT userId, name, firstName, middleName, lastName, createDate FROM `user` WHERE userId = %s", GetSQLValueString($colname_rProfile, "int"));
$rProfile = mysql_query($query_rProfile, $CqnaConnection) or die(mysql_error());
$row_rProfile = mysql_fetch_assoc($rProfile);
$totalRows_rProfile = mysql_num_rows($rProfile);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<?php if ($totalRows_rProfile > 0) { // Show if recordset not empty ?>
  <table width="200" border="0" cellspacing="0" cellpadding="0" id="profileLeftUserMenu">
    <tr>
      <th>
        <?php
		$firstName = ucwords($row_rProfile['firstName']);
		$lastName = ucwords($row_rProfile['lastName']);
		
		echo $firstName . " " . $lastName;	
	?>
        
      </th>
    </tr>
    <tr>
      <td 
 
      ><a href="#" >Activities</a>
      
      </td>
    </tr>
    <tr>
      <td><a href="#">Questions</a></td>
    </tr>
    <tr>
      <td><a href="#">Answers</a></td>
    </tr>
    <tr>
      <td><a href="#">Info</a></td>
    </tr>
  </table>
  <?php } // Show if recordset not empty ?>
</body>
</html>
<?php
mysql_free_result($rProfile);
?>
