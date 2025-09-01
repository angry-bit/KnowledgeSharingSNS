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

$colname_rShowCat = "-1";
if (isset($_GET['1'])) {
  $colname_rShowCat = $_GET['1'];
}
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rShowCat = sprintf("SELECT IdCategory, CategoryName FROM categories WHERE ParentId = '1'");
$rShowCat = mysql_query($query_rShowCat, $CqnaConnection) or die(mysql_error());
$row_rShowCat = mysql_fetch_assoc($rShowCat);
$totalRows_rShowCat = mysql_num_rows($rShowCat);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<table border="1" cellpadding="3">
  <tr>
    <td>CategoryName</td>
  </tr>
  <?php do { ?>
    <tr>
      <td><a href="showCategories.php?idCat=<?php echo $row_rShowCat['IdCategory']; ?>"><?php echo $row_rShowCat['CategoryName']; ?> </a></td>
    </tr>
    <?php } while ($row_rShowCat = mysql_fetch_assoc($rShowCat)); ?>
</table>
</body>
</html>
<?php
mysql_free_result($rShowCat);
?>
