<?php include("adminaLogOut.php"); ?>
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
  $updateSQL = sprintf("UPDATE categories SET CategoryName=%s, Publish=%s, CategoryDescription=%s WHERE IdCategory=%s",
                       GetSQLValueString($_POST['CategoryName'], "text"),
                       GetSQLValueString($_POST['Publish'], "int"),
                       GetSQLValueString($_POST['CategoryDescription'], "text"),
                       GetSQLValueString($_POST['IdCategory'], "int"));

  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  $Result1 = mysql_query($updateSQL, $CqnaConnection) or die(mysql_error());

  $updateGoTo = "categoryUpdate.php?updated";
 if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

$id= $_GET['id'];
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rCatUpdate = "SELECT IdCategory, CategoryName, CategoryDescription, Publish, DateModified FROM categories where IdCategory = '$id'";
$rCatUpdate = mysql_query($query_rCatUpdate, $CqnaConnection) or die(mysql_error());
$row_rCatUpdate = mysql_fetch_assoc($rCatUpdate);
$totalRows_rCatUpdate = mysql_num_rows($rCatUpdate);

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
          <td><!-- InstanceBeginEditable name="HeaderTopNavigation" --><?php
		  //////////////////
		  include("../dll/adminHeader.php");
///////////////////////		  
		  
		   ?><!-- InstanceEndEditable --></td>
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
              <table id="content-box" width="980" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td><table class="toolbar-box" width="980" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                      <td width="493"><div class="pagetitle icon-48-categories">
                        <h2>Category Manager: Update</h2></div></td>
                      <td width="487"><div class="toolbar-list" id="div">
                        <ul>
                          <li></li>
                          <li> <a href="index.php"><span class="icon-32-cancel"></span>Close</a> </li>
                          <li> <a href="category_mgt.php"><span class="icon-32-back"></span>Back</a> </li>
                           </ul>
                        </div></td>
                      </tr>
                  </table></td>
                </tr>
                <tr>
                  <td></td>
                </tr>
                <tr>
                  <td>
                  <?php if(isset($_GET['updated'])){ ?>
               
                  <table class="OperationSuccessful" width="980" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                      <td>Updated Successfully..</td>
                    </tr>
                  </table>
               
                  <?php } ?>
                  
                  </td>
                </tr>
                <tr>
                  <td><form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
                    <table width="100%" align="left">
                      <tr valign="baseline">
                        <td width="11%" align="left" nowrap="nowrap">Category Name:</td>
                        <td width="89%" align="left"><span id="sprytextfield1">
                          <input type="text" name="CategoryName" value="<?php echo htmlentities($row_rCatUpdate['CategoryName'], ENT_COMPAT, 'utf-8'); ?>" size="32" />
                          <span class="textfieldRequiredMsg">Category Name is required.</span></span></td>
                      </tr>
                      <tr valign="baseline">
                        <td align="left" valign="top" nowrap="nowrap">Publish:</td>
                        <td align="left" valign="baseline"><table>
                          <tr>
                            <td><input type="radio" name="Publish" value="1" <?php if (!(strcmp(htmlentities($row_rCatUpdate['Publish'], ENT_COMPAT, 'utf-8'),1))) {echo "checked=\"checked\"";} ?> />
                              Publish</td>
                          </tr>
                          <tr>
                            <td><input type="radio" name="Publish" value="0" <?php if (!(strcmp(htmlentities($row_rCatUpdate['Publish'], ENT_COMPAT, 'utf-8'),0))) {echo "checked=\"checked\"";} ?> />
                              Unpublish</td>
                          </tr>
                        </table></td>
                      </tr>
                      <tr valign="baseline">
                        <td colspan="2" align="left" valign="top" nowrap="nowrap">Description:</td>
                      </tr>
                      <tr valign="baseline">
                        <td colspan="2" align="left" valign="top" nowrap="nowrap"><textarea name="CategoryDescription" cols="50" rows="5"><?php echo htmlentities($row_rCatUpdate['CategoryDescription'], ENT_COMPAT, 'utf-8'); ?></textarea></td>
                      </tr>
                      <tr valign="baseline">
                        <td colspan="2" align="left" nowrap="nowrap"><input type="submit" value="Update Category" />
                          <input type="hidden" name="MM_update" value="form1" />
                          <input type="hidden" name="IdCategory" value="<?php echo $row_rCatUpdate['IdCategory']; ?>" /></td>
                      </tr>
                    </table>
                  </form></td>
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
mysql_free_result($rCatUpdate);
?>
