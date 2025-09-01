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
                        <h2>Category Manager</h2></div></td>
                      <td width="487"><div class="toolbar-list" id="div">
                        <ul>
                          <li> <a href="new_category.php"><span class="icon-32-new"></span>New</a> </li>
                          <li></li>
                          <li> <a href="index.php"
                          ><span class="icon-32-cancel"></span>Close</a> </li>
                           </ul>
                        </div></td>
                      </tr>
                  </table></td>
                </tr>
                <tr>
                  <td><table width="980" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                      <th>&nbsp;</th>
                    </tr>
                    <tr>
                      <td>
                      <?php
					  
mysql_select_db($database_CqnaConnection, $CqnaConnection);
echo "<div class=recursive_categoryHeader>Title</div>";	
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
			$stem .= "|—";
		}
		//echo $stem;
     echo "<div class=recursive_category>" . "<span>X</span>" . "<span class=gi>" . $stem . "</span>" . "<a href=#>" . $row_rTreeChild['CategoryName'] . "</a>" . "</div>";
		$stem = NULL;
		get_Child($row_rTreeChild['IdCategory']);	
		    
     }  while ($row_rTreeChild = mysql_fetch_assoc($rTreeChild));	
}
}
$query_rTree = "SELECT IdCategory, ParentId, CategoryName, `Level` FROM categories";
$rTree = mysql_query($query_rTree, $CqnaConnection) or die(mysql_error());
$row_rTree = mysql_fetch_assoc($rTree);
$totalRows_rTree = mysql_num_rows($rTree);
			get_Child(0);	
mysql_free_result($rTree);

//mysql_free_result($rTreeChild);

?>       
                      </td>
                    </tr>
                  </table></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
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
		
		<!-- InstanceEndEditable --></td>
      </tr>
    </table></td>
  </tr>
</table>
</body>
<!-- InstanceEnd --></html>