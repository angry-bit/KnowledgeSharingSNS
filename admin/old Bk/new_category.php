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
 
//To get the select value and to reterieve record set from database.
$IdCategory = $_POST['ParentId']; 

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rCatData = "SELECT * FROM categories where IdCategory = $IdCategory";
$rCatData = mysql_query($query_rCatData, $CqnaConnection) or die(mysql_error());
$row_rCatData = mysql_fetch_assoc($rCatData);
$totalRows_rCatData = mysql_num_rows($rCatData);

$leftOfParent = $row_rCatData['lft']; // left value of the parent node.

//Update all left and right values of the nodes in the tree.
$updateSQL = sprintf("UPDATE categories SET lft=lft+2 WHERE lft>'$leftOfParent'");
$Result1 = mysql_query($updateSQL, $CqnaConnection) or die(mysql_error());

$updateSQL = sprintf("UPDATE categories SET rit=rit+2 WHERE rit>'$leftOfParent'");
$Result1 = mysql_query($updateSQL, $CqnaConnection) or die(mysql_error());

//To calculate child level in the tree
$childLevel = $row_rCatData['Level'];
$childLevel = $childLevel+1;

$newLeftOfChile = $leftOfParent + 1; //left value for the new child
$newRightOfChild = $leftOfParent + 2; //Right value for the new child

$insertSQL = sprintf("INSERT INTO categories (CategoryName, ParentId, lft, rit, Publish, Level, CategoryDescription) VALUES (%s, %s, $newLeftOfChile, $newRightOfChild, %s,'$childLevel', %s)",
                       GetSQLValueString($_POST['CategoryName'], "text"),
                       GetSQLValueString($_POST['ParentId'], "int"),
                       GetSQLValueString($_POST['Publish'] ? "true" : "", "defined","1","0"),
                       GetSQLValueString($_POST['CategoryDescription'], "text"));

  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  $Result1 = mysql_query($insertSQL, $CqnaConnection) or die(mysql_error());


mysql_free_result($rCatData);

  $insertGoTo = "new_category.php?is"; 
 /* if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }*/
  header(sprintf("Location: %s", $insertGoTo));
}

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rNewCategory = "SELECT * FROM categories";
$rNewCategory = mysql_query($query_rNewCategory, $CqnaConnection) or die(mysql_error());
$row_rNewCategory = mysql_fetch_assoc($rNewCategory);
$totalRows_rNewCategory = mysql_num_rows($rNewCategory);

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
                      	<li><a href="../category_mgt.php"><span class="icon-32-cancel"></span>Close</a></li>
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
                        <form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
                          <table align="left">
                            <tr valign="baseline">
                              <td width="100" align="left" valign="top" nowrap="nowrap">Title:</td>
                              <td width="478" align="left" valign="top"><span id="sprytextfield1">
                                <input type="text" name="CategoryName" value="" size="32" />
                                <span class="textfieldRequiredMsg">Category name is required.</span></span></td>
                            </tr>
                            <tr valign="baseline">
                              <td align="left" valign="top" nowrap="nowrap">Parent:</td>
                              <td align="left" valign="top"><select name="ParentId">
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
                              <td align="left" valign="top" nowrap="nowrap">Status:</td>
                              <td align="left" valign="top"><table border="0" cellpadding="0" cellspacing="0">
                                <tr>
                                  <td width="108"><input name="Publish" type="radio" value="1" checked="checked" />
                                    Published</td>
                                  </tr>
                                <tr>
                                  <td><input type="radio" name="Publish" value="0" />
                                    Unpublished</td>
                                  </tr>
                                </table></td>
                            </tr>
                            <tr valign="baseline">
                              <td align="left" valign="top" nowrap="nowrap">Description:</td>
                              <td align="left" valign="top">&nbsp;</td>
                            </tr>
                            <tr valign="baseline">
                              <td colspan="2" align="left" valign="top" nowrap="nowrap"><textarea name="CategoryDescription" cols="50" rows="8"></textarea></td>
                              </tr>
                            <tr valign="baseline">
                              <td colspan="2" align="left" valign="top" nowrap="nowrap"><input type="hidden" name="MM_insert" value="form1" />                                <input type="submit" value="Create Category" /></td>
                              </tr>
                          </table>
                      </form>
                        <p>&nbsp;</p></td>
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
mysql_free_result($rNewCategory);
?>
