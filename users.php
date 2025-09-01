<?php require_once('Connections/RemoteCqnaConnection.php'); ?>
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
$query_usersList = "SELECT userId, name, firstName, lastName, password FROM `user`";
$usersList = mysql_query($query_usersList, $CqnaConnection) or die(mysql_error());
$row_usersList = mysql_fetch_assoc($usersList);
$totalRows_usersList = mysql_num_rows($usersList);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<table border="1" cellpadding="0" cellspacing="0">
  <tr>
    <td>Id</td>
    <td>Name</td>
    <td>First Name</td>
    <td>Last Name</td>
    <td>Password</td>
  </tr>
  <?php do { ?>
    <tr>
      <td><?php echo $row_usersList['userId']; ?></td>
      <td><?php echo $row_usersList['name']; ?></td>
      <td><?php echo $row_usersList['firstName']; ?></td>
      <td><?php echo $row_usersList['lastName']; ?></td>
       <td><?php echo $row_usersList['password']; ?></td>
    </tr>
    <?php } while ($row_usersList = mysql_fetch_assoc($usersList)); ?>
</table>
</body>
</html>
<?php
mysql_free_result($usersList);
?>
