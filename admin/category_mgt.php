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

$currentPage = $_SERVER["PHP_SELF"];

$maxRows_rShowCat = 10;
$pageNum_rShowCat = 0;
if (isset($_GET['pageNum_rShowCat'])) {
  $pageNum_rShowCat = $_GET['pageNum_rShowCat'];
}
$startRow_rShowCat = $pageNum_rShowCat * $maxRows_rShowCat;

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rShowCat = "SELECT * FROM categories ORDER BY DateCreated DESC";
$query_limit_rShowCat = sprintf("%s LIMIT %d, %d", $query_rShowCat, $startRow_rShowCat, $maxRows_rShowCat);
$rShowCat = mysql_query($query_limit_rShowCat, $CqnaConnection) or die(mysql_error());
$row_rShowCat = mysql_fetch_assoc($rShowCat);

if (isset($_GET['totalRows_rShowCat'])) {
  $totalRows_rShowCat = $_GET['totalRows_rShowCat'];
} else {
  $all_rShowCat = mysql_query($query_rShowCat);
  $totalRows_rShowCat = mysql_num_rows($all_rShowCat);
}
$totalPages_rShowCat = ceil($totalRows_rShowCat/$maxRows_rShowCat)-1;

$queryString_rShowCat = "";
if (!empty($_SERVER['QUERY_STRING'])) {
  $params = explode("&", $_SERVER['QUERY_STRING']);
  $newParams = array();
  foreach ($params as $param) {
    if (stristr($param, "pageNum_rShowCat") == false && 
        stristr($param, "totalRows_rShowCat") == false) {
      array_push($newParams, $param);
    }
  }
  if (count($newParams) != 0) {
    $queryString_rShowCat = "&" . htmlentities(implode("&", $newParams));
  }
}
$queryString_rShowCat = sprintf("&totalRows_rShowCat=%d%s", $totalRows_rShowCat, $queryString_rShowCat);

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
                          ><span class="icon-32-back"></span>Back</a> </li>
                           </ul>
                        </div></td>
                      </tr>
                  </table></td>
                </tr>
                <tr>
                  <td></td>
                </tr>
                <tr>
                  <td><?php if ($totalRows_rShowCat > 0) { // Show if recordset not empty ?>
  <table width="980" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td><table width="980" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td>&nbsp;Categories <?php echo ($startRow_rShowCat + 1) ?> to <?php echo min($startRow_rShowCat + $maxRows_rShowCat, $totalRows_rShowCat) ?> of <?php echo $totalRows_rShowCat ?></td>
          <td>&nbsp;</td>
          </tr>
      </table>
        <table id="NCB_table" width="980" border="0" cellpadding="2" cellspacing="0">
          <tr>
            <th colspan="2" align="center">Action</th>
            <th width="61%" align="center" valign="middle">Category Name</th>
            <th width="9%" align="left">Published</th>
            <th width="15%" align="left">Date Created</th>
          </tr>
          <?php do { ?>
            <tr>
              <td width="4%"><a href="#">Del</a></td>
              <td width="11%"><a href="new_subject.php?idCat=<?php echo $row_rShowCat['IdCategory']; ?>">Add Subjects</a></td>
              <td><a href="categoryUpdate.php?id=<?php echo $row_rShowCat['IdCategory']; ?>"><?php echo $row_rShowCat['CategoryName']; ?></a></td>
              <td><?php $publish = $row_rShowCat['Publish']; if($publish == 1){ echo "Yes";}if($publish == 0){ echo "No	";} ?></td>
              <td><?php echo $row_rShowCat['DateCreated']; ?></td>
            </tr>
            <?php } while ($row_rShowCat = mysql_fetch_assoc($rShowCat)); ?>
        </table></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td><table border="0">
        <tr>
          <td><?php if ($pageNum_rShowCat > 0) { // Show if not first page ?>
            <a href="<?php printf("%s?pageNum_rShowCat=%d%s", $currentPage, 0, $queryString_rShowCat); ?>">First</a>
            <?php } // Show if not first page ?></td>
          <td><?php if ($pageNum_rShowCat > 0) { // Show if not first page ?>
            <a href="<?php printf("%s?pageNum_rShowCat=%d%s", $currentPage, max(0, $pageNum_rShowCat - 1), $queryString_rShowCat); ?>">Previous</a>
            <?php } // Show if not first page ?></td>
          <td><?php if ($pageNum_rShowCat < $totalPages_rShowCat) { // Show if not last page ?>
            <a href="<?php printf("%s?pageNum_rShowCat=%d%s", $currentPage, min($totalPages_rShowCat, $pageNum_rShowCat + 1), $queryString_rShowCat); ?>">Next</a>
            <?php } // Show if not last page ?></td>
          <td><?php if ($pageNum_rShowCat < $totalPages_rShowCat) { // Show if not last page ?>
            <a href="<?php printf("%s?pageNum_rShowCat=%d%s", $currentPage, $totalPages_rShowCat, $queryString_rShowCat); ?>">Last</a>
            <?php } // Show if not last page ?></td>
        </tr>
      </table></td>
    </tr>
  </table>
  <?php } // Show if recordset not empty ?></td>
                </tr>
              </table>
              <?php if ($totalRows_rShowCat == 0) { // Show if recordset empty ?>
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td>No categories found to display. To create subject category click new.</td>
    </tr>
  </table>
  <?php } // Show if recordset empty ?>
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
<?php
mysql_free_result($rShowCat);
?>
