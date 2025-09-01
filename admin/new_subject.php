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

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
  $insertSQL = sprintf("INSERT INTO subjects (IdCategory, SubjectName, SubjectDescription) VALUES (%s, %s, %s)",
                       GetSQLValueString($_POST['IdCategory'], "int"),
                       GetSQLValueString($_POST['SubjectName'], "text"),
                       GetSQLValueString($_POST['SubjectDescription'], "text"));

  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  $Result1 = mysql_query($insertSQL, $CqnaConnection) or die(mysql_error());

  $insertGoTo = "new_subject.php?is";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}


$colname_rCategory = "-1";
if (isset($_GET['idCat'])) {
  $colname_rCategory = $_GET['idCat'];
}
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rCategory = sprintf("SELECT * FROM categories WHERE IdCategory = %s", GetSQLValueString($colname_rCategory, "int"));
$rCategory = mysql_query($query_rCategory, $CqnaConnection) or die(mysql_error());
$row_rCategory = mysql_fetch_assoc($rCategory);
$totalRows_rCategory = mysql_num_rows($rCategory);

$maxRows_rSubject = 10;
$pageNum_rSubject = 0;
if (isset($_GET['pageNum_rSubject'])) {
  $pageNum_rSubject = $_GET['pageNum_rSubject'];
}
$startRow_rSubject = $pageNum_rSubject * $maxRows_rSubject;

$idCat = $_GET['idCat'];
$maxRows_rSubject = 10;
$pageNum_rSubject = 0;
if (isset($_GET['pageNum_rSubject'])) {
  $pageNum_rSubject = $_GET['pageNum_rSubject'];
}
$startRow_rSubject = $pageNum_rSubject * $maxRows_rSubject;

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rSubject = "SELECT * FROM subjects where IdCategory = '$idCat'";
$query_limit_rSubject = sprintf("%s LIMIT %d, %d", $query_rSubject, $startRow_rSubject, $maxRows_rSubject);
$rSubject = mysql_query($query_limit_rSubject, $CqnaConnection) or die(mysql_error());
$row_rSubject = mysql_fetch_assoc($rSubject);

if (isset($_GET['totalRows_rSubject'])) {
  $totalRows_rSubject = $_GET['totalRows_rSubject'];
} else {
  $all_rSubject = mysql_query($query_rSubject);
  $totalRows_rSubject = mysql_num_rows($all_rSubject);
}
$totalPages_rSubject = ceil($totalRows_rSubject/$maxRows_rSubject)-1;

$queryString_rSubject = "";
if (!empty($_SERVER['QUERY_STRING'])) {
  $params = explode("&", $_SERVER['QUERY_STRING']);
  $newParams = array();
  foreach ($params as $param) {
    if (stristr($param, "pageNum_rSubject") == false && 
        stristr($param, "totalRows_rSubject") == false) {
      array_push($newParams, $param);
    }
  }
  if (count($newParams) != 0) {
    $queryString_rSubject = "&" . htmlentities(implode("&", $newParams));
  }
}
$queryString_rSubject = sprintf("&totalRows_rSubject=%d%s", $totalRows_rSubject, $queryString_rSubject);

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
                      <td width="493"><div class="pagetitle icon-48-new-book">
                        <h2>Subject Manager: <?php echo $row_rCategory['CategoryName']; ?></h2></div></td>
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
                  
                  <table width="980" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                      <td colspan="2">
                  
                  <?php if(isset($_GET['is'])) { ?>    
                      <table class="OperationSuccessful" width="100%" border="0" cellspacing="0" cellpadding="0">
                        <tr>
                          <td>Subject created successfully...</td>
                        </tr>
                      </table>
                  <?php } ?>
                  <?php if ($totalRows_rSubject > 0) { // Show if recordset not empty ?>
                        <table width="100%" border="0" cellspacing="0" cellpadding="2">
                        <tr>
                          <td>Total Subjects in <?php echo $row_rCategory['CategoryName']; ?>&nbsp;are&nbsp;<?php echo $totalRows_rSubject ?>&nbsp; (
Displaying <?php echo ($startRow_rSubject + 1) ?> to <?php echo min($startRow_rSubject + $maxRows_rSubject, $totalRows_rSubject) ?> of <?php echo $totalRows_rSubject ?> )</td>
                        </tr>
                      </table></td>
                    </tr>
                    <tr>
                      <td width="741" align="left" valign="top">
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td><table width="100%" border="0" cellpadding="0" cellspacing="0" id="NCB_table">
        <tr>
          <th width="631">Subject Name</th>
          <th width="110">Action</th>
        </tr>
        <?php do { ?>
          <tr>
            <td><?php echo $row_rSubject['SubjectName']; ?></td>
            <td><a href="add_chapters.php?idCat=<?php echo $_GET['idCat']; ?>&amp;IdSubject=<?php echo $row_rSubject['IdSubject']; ?>">Add Chapters</a></td>
          </tr>
          <?php } while ($row_rSubject = mysql_fetch_assoc($rSubject)); ?>
      </table></td>
    </tr>
  </table>
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td align="left" valign="middle">
                                
                                <table border="0">
                                  <tr>
                                    <td><?php if ($pageNum_rSubject > 0) { // Show if not first page ?>
                                      <a href="<?php printf("%s?pageNum_rSubject=%d%s", $currentPage, 0, $queryString_rSubject); ?>">First</a>
                                      <?php } // Show if not first page ?></td>
                                    <td><?php if ($pageNum_rSubject > 0) { // Show if not first page ?>
                                      <a href="<?php printf("%s?pageNum_rSubject=%d%s", $currentPage, max(0, $pageNum_rSubject - 1), $queryString_rSubject); ?>">Previous</a>
                                      <?php } // Show if not first page ?></td>
                                    <td><?php if ($pageNum_rSubject < $totalPages_rSubject) { // Show if not last page ?>
                                      <a href="<?php printf("%s?pageNum_rSubject=%d%s", $currentPage, min($totalPages_rSubject, $pageNum_rSubject + 1), $queryString_rSubject); ?>">Next</a>
                                      <?php } // Show if not last page ?></td>
                                    <td><?php if ($pageNum_rSubject < $totalPages_rSubject) { // Show if not last page ?>
                                      <a href="<?php printf("%s?pageNum_rSubject=%d%s", $currentPage, $totalPages_rSubject, $queryString_rSubject); ?>">Last</a>
                                      <?php } // Show if not last page ?></td>
                                  </tr>
                                </table></td>
                            </tr>
                          </table>
                          <?php } // Show if recordset not empty ?></td>
                      <td width="239" align="right" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                        <tr>
                          <td align="right" valign="top"><form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
                            <table align="right">
                                <tr valign="baseline">
                                  <td align="left" nowrap="nowrap">Subject Name:<br />                                    <input type="text" name="SubjectName" value="" size="30" /></td>
                                  </tr>
                                <tr valign="baseline">
                                  <td align="left" valign="top" nowrap="nowrap">Subject Description:<br />                                    <textarea name="SubjectDescription" cols="30" rows="8"></textarea></td>
                                  </tr>
                                <tr valign="baseline">
                                  <td align="left" nowrap="nowrap"><input type="submit" value="Create Subject" />
                                    <input type="hidden" name="IdCategory" value="<?php echo $_GET['idCat']; ?>" />
                                    <input type="hidden" name="MM_insert" value="form1" /></td>
                                  </tr>
                              </table>
                          </form></td>
                        </tr>
                      </table></td>
                    </tr>
                    <tr>
                      <td colspan="2">&nbsp;</td>
                    </tr>
                  </table>
                  
                  </td>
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
<?php
mysql_free_result($rSubject);

mysql_free_result($rCategory);

?>
