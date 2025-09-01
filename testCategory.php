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

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
	
	$parentID = $_POST['selectCat'];
  $insertSQL = sprintf("INSERT INTO categories (ParentId, CategoryName, CategoryDescription) VALUES (%s, %s, %s)",
                       GetSQLValueString($_POST['selectCat'], "text"),
					   GetSQLValueString($_POST['CategoryName'], "text"),
                       GetSQLValueString($_POST['CategoryDescription'], "text"));

  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  $Result1 = mysql_query($insertSQL, $CqnaConnection) or die(mysql_error());

  $insertGoTo = "testCategory.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rCategory = "SELECT * FROM categories";
$rCategory = mysql_query($query_rCategory, $CqnaConnection) or die(mysql_error());
$row_rCategory = mysql_fetch_assoc($rCategory);
$totalRows_rCategory = mysql_num_rows($rCategory);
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
      <td nowrap="nowrap" align="right">CategoryName:</td>
      <td><input type="text" name="CategoryName" value="" size="32" /></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">Parent Category:</td>
      <td><label for="selectCat"></label>
        <select name="selectCat" id="selectCat">
        <option value="1" selected="selected">Select Parent Category</option>
          <?php
do {  
?>
          <option value="<?php echo $row_rCategory['IdCategory']?>"><?php echo $row_rCategory['CategoryName']?></option>
          <?php
} while ($row_rCategory = mysql_fetch_assoc($rCategory));
  $rows = mysql_num_rows($rCategory);
  if($rows > 0) {
      mysql_data_seek($rCategory, 0);
	  $row_rCategory = mysql_fetch_assoc($rCategory);
  }
?>
      </select></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">CategoryDescription:</td>
      <td><input type="submit" value="Insert record" />        <input type="text" name="CategoryDescription" value="" size="32" /></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </table>
  <input type="hidden" name="MM_insert" value="form1" />
</form>
<p>&nbsp;</p>
<table border="1" cellpadding="3">
  <tr>
    <td>IdCategory</td>
    <td>ParentId</td>
    <td>CategoryName</td>
    <td>CategoryDescription</td>
    <td>Level</td>
  </tr>
  <?php do { ?>
    <tr>
      <td><?php echo $row_rCategory['IdCategory']; ?></td>
      <td><?php echo $row_rCategory['ParentId']; ?></td>
      <td><?php echo $row_rCategory['CategoryName']; ?></td>
      <td><?php echo $row_rCategory['CategoryDescription']; ?></td>
      <td><?php echo $row_rCategory['Level']; ?></td>
    </tr>
    <?php } while ($row_rCategory = mysql_fetch_assoc($rCategory)); ?>
</table>
<p>&nbsp;</p>
<p>&nbsp;</p>
</body>
</html>
<?php
mysql_free_result($rCategory);
?>
