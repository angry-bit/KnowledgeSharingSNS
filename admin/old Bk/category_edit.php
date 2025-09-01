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

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) {
  $updateSQL = sprintf("UPDATE categories SET CategoryName=%s, ParentId=%s, Publish=%s, CategoryDescription=%s WHERE IdCategory=%s",
                       GetSQLValueString($_POST['CategoryName'], "text"),
                       GetSQLValueString($_POST['ParentId'], "int"),
                       GetSQLValueString(isset($_POST['Publish']) ? "true" : "", "defined","1","0"),
                       GetSQLValueString($_POST['CategoryDescription'], "text"),
                       GetSQLValueString($_POST['IdCategory'], "int"));

  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  $Result1 = mysql_query($updateSQL, $CqnaConnection) or die(mysql_error());

  $updateGoTo = "category_edit.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rUpdate = "SELECT * FROM categories";
$rUpdate = mysql_query($query_rUpdate, $CqnaConnection) or die(mysql_error());
$row_rUpdate = mysql_fetch_assoc($rUpdate);
$totalRows_rUpdate = mysql_num_rows($rUpdate);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><!-- InstanceBegin template="/Templates/index.admin.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!-- InstanceBeginEditable name="doctitle" -->
<title></title>
<!-- InstanceEndEditable -->
<link href="../styles/default.css" rel="stylesheet" type="text/css" />
<!-- InstanceBeginEditable name="head" -->
<script src="../SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
<link href="../SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css" />
<!-- InstanceEndEditable -->
</head>

<body>
<table id="SimpleHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table width="980" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
          <td><!-- InstanceBeginEditable name="HeaderTopNavigation" -->
            <?php
		  //////////////////
		  include("../dll/adminHeader.php");
///////////////////////		  
		  
		   ?>
          <!-- InstanceEndEditable --></td>
        </tr>
    </table></td>
  </tr>
</table>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table width="980" border="0" align="center" cellpadding="0" cellspacing="0">
      <tr>
        <td align="left" valign="top"><table width="980" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td align="left" valign="top"><!-- InstanceBeginEditable name="MainContentArea" -->
              <table width="980" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td>
                  <table class="toolbar-box" width="980" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><div class="pagetitle icon-48-category-edit">
                    <h2>Category Manager: Edit Category</h2>
                  </div></td>
  </tr>
</table>

                  </td>
                </tr>
                <tr>
                  <td><form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
                      <table align="left">
                        <tr valign="baseline">
                          <td align="left" valign="top" nowrap="nowrap">Category Name:</td>
                          <td><span id="sprytextfield1">
                            <input type="text" name="CategoryName" value="<?php echo htmlentities($row_rUpdate['CategoryName'], ENT_COMPAT, 'utf-8'); ?>" size="32" />
                            <span class="textfieldRequiredMsg">Enter category name</span></span></td>
                        </tr>
                        <tr valign="baseline">
                          <td align="left" valign="top" nowrap="nowrap">Parent:</td>
                          <td><select name="ParentId">
                            <option value="1" selected="selected">No parent </option>
                            <?php 
function get_child($parentId)
{
$query_rTreeChild = "SELECT IdCategory, ParentId, CategoryName, Level FROM categories where ParentId = '$parentId'";
$rTreeChild = mysql_query($query_rTreeChild) or die(mysql_error());
$row_rTreeChild = mysql_fetch_assoc($rTreeChild);
$totalRows_rTreeChild = mysql_num_rows($rTreeChild);
if($totalRows_rTreeChild > 0)
{	
	do {
 		$level =$row_rTreeChild['Level'];
 		for($i = 0; $i<= $level; $i=$i+1)
		{
			$stem .="-";
		}
     echo "<option value=" . $row_rTreeChild['IdCategory'] . ">" . $stem . $row_rTreeChild['CategoryName'] . "</option>";
	$stem = NULL;
	get_Child($row_rTreeChild['IdCategory']);	
		    
     }  while ($row_rTreeChild = mysql_fetch_assoc($rTreeChild));
}
}
get_Child(0);	
?>
                          </select></td>
                        </tr>
                        <tr valign="baseline">
                          <td align="left" valign="top" nowrap="nowrap">Publish:</td>
                          <td valign="baseline"><table>
                            <tr>
                              <td><input type="radio" name="Publish" value="radiobutton1" <?php if (!(strcmp($row_rUpdate['Publish'],"radiobutton1"))) {echo "checked=\"checked\"";} ?> />
                              Publish</td>
                            </tr>
                            <tr>
                              <td><input type="radio" name="Publish" value="radiobutton2" <?php if (!(strcmp($row_rUpdate['Publish'],"radiobutton2"))) {echo "checked=\"checked\"";} ?> />
                              Unpublish</td>
                            </tr>
                          </table></td>
                        </tr>
                        <tr valign="baseline">
                          <td colspan="2" align="left" valign="top" nowrap="nowrap">Description:
                            <br />
                            <label for="textarea"></label></td>
                          </tr>
                        <tr valign="baseline">
                          <td colspan="2" align="left" valign="top" nowrap="nowrap"><textarea name="textarea" id="textarea" cols="45" rows="5"><?php echo htmlentities($row_rUpdate['CategoryDescription'], ENT_COMPAT, 'utf-8'); ?></textarea></td>
                        </tr>
                        <tr valign="baseline">
                          <td colspan="2" align="left" valign="top" nowrap="nowrap"><input type="submit" value="Update record" />
                            <input type="hidden" name="MM_update" value="form1" />
                            <input type="hidden" name="IdCategory" value="<?php echo $row_rUpdate['IdCategory']; ?>" /></td>
                          </tr>
                      </table>
                    </form>
                    <p>&nbsp;</p></td>
                </tr>
              </table>
            <!-- InstanceEndEditable --></td>
            </tr>
        </table></td>
        </tr>
      <tr>
        <td><!-- InstanceBeginEditable name="Footer" -->
          <?php
			//////////////////////////
			include("../dll/adminFooter.php");
			/////////////////////////
		?>
          <script type="text/javascript">
var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1");
          </script>
        <!-- InstanceEndEditable --></td>
      </tr>
    </table></td>
  </tr>
</table>
</body>
<!-- InstanceEnd --></html>
<?php
mysql_free_result($rUpdate);
?>
