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

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
  $insertSQL = sprintf("INSERT INTO categories (CategoryName, Publish, CategoryDescription) VALUES (%s, %s, %s)",
                       GetSQLValueString($_POST['CategoryName'], "text"),
                       GetSQLValueString($_POST['Publish'], "int"),
                       GetSQLValueString($_POST['CategoryDescription'], "text"));

  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  $Result1 = mysql_query($insertSQL, $CqnaConnection) or die(mysql_error());

  $insertGoTo = "new_category.php?is";
/*  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }*/
  header(sprintf("Location: %s", $insertGoTo));
}

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rCategory = "SELECT * FROM categories";
$rCategory = mysql_query($query_rCategory, $CqnaConnection) or die(mysql_error());
$row_rCategory = mysql_fetch_assoc($rCategory);
$totalRows_rCategory = mysql_num_rows($rCategory);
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
		  	////////////////////////////
			include("../dll/adminHeader.php");
			///////////////////////////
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
              <table id="content-box" width="980" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td><table class="toolbar-box" width="980" border="0" cellpadding="0" cellspacing="0">
                    <tr>
                      <td width="731"><div class="pagetitle icon-48-category-add icon-48-content-category-add">
                        <h2>Category Manager: Add a New Category</h2>
                      </div></td>
                      <td width="249"><div class="toolbar-list">
                      <ul>
                      	<li><a href="index.php"><span class="icon-32-cancel"></span>Close</a></li>
                       	<li><a href="../admin/category_mgt.php"><span class="icon-32-back"></span>Close</a></li>
                      </ul>
                      </div></td>
                    </tr>
                  </table></td>
                </tr>
                <tr>
                  <td><table width="980" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                      <td>
                      <?php if(isset($_GET['is'])){ ?>
                        <table id="operationSuccess" class="OperationSuccessful" width="980" border="0" cellspacing="0" cellpadding="0">       <tr>
                            <td>
                            Category successfully saved
                             </td>
                          </tr>
                        </table>
                        <?php } ?>
                        <table width="980" border="0" cellspacing="0" cellpadding="0">
                          <tr>
                            <td align="left"><form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
                                <table width="431" align="left">
                                  <tr valign="baseline">
                                    <td width="55" align="left" nowrap="nowrap">Name:</td>
                                    <td width="364"><span id="sprytextfield1">
                                      <input type="text" name="CategoryName" value="" size="32" />
                                      <span class="textfieldRequiredMsg">Enter category name.</span></span></td>
                                  </tr>
                                  <tr valign="baseline">
                                    <td align="left" valign="top" nowrap="nowrap">Publish:</td>
                                    <td valign="baseline"><table>
                                      <tr>
                                        <td><input name="Publish" type="radio" value="1" checked="checked" />
                                          Publish</td>
                                      </tr>
                                      <tr>
                                        <td><input type="radio" name="Publish" value="0" />
                                          Unpublish</td>
                                      </tr>
                                    </table></td>
                                  </tr>
                                  <tr valign="baseline">
                                    <td colspan="2" align="left" valign="top" nowrap="nowrap">Category Description:
                                      <label for="CategoryDescription"></label></td>
                                    </tr>
                                  <tr valign="baseline">
                                    <td colspan="2" align="left" valign="top" nowrap="nowrap"><textarea name="CategoryDescription" id="CategoryDescription" cols="45" rows="5"></textarea></td>
                                    </tr>
                                  <tr valign="baseline">
                                    <td colspan="2" align="left" nowrap="nowrap"><input type="hidden" name="MM_insert" value="form1" />                                      <input type="submit" value="Create Category" /></td>
                                    </tr>
                                </table>
                              </form>
                              <p>&nbsp;</p></td>
                          </tr>
                        </table></td>
                    </tr>
                  </table></td>
                </tr>
                <tr>
                  <td>&nbsp;<?php $_POST['parentId']; ?></td>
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
			//////////////////////////
		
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
mysql_free_result($rCategory);
?>
