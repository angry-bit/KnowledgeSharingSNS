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
	
	$ChapterNumber = $_POST['ChapterValue'] + 1;
	$ChapterValue  = $_POST['ChapterValue'] + 1;
  $insertSQL = sprintf("INSERT INTO chapters (IdSubject, ChapterName, ChapterDescription, SerialNumber, ChapterValue) 
  						VALUES (%s, %s, %s, $ChapterNumber, $ChapterValue)",
                       GetSQLValueString($_POST['IdSubject'], "int"),
                       GetSQLValueString($_POST['ChapterName'], "text"),
                       GetSQLValueString($_POST['ChapterDescription'], "text"));

  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  $Result1 = mysql_query($insertSQL, $CqnaConnection) or die(mysql_error());

  $insertGoTo = "add_chapters.php?is";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}

$colname_rSubject = "-1";
if (isset($_GET['IdSubject'])) {
  $colname_rSubject = $_GET['IdSubject'];
}
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rSubject = sprintf("SELECT CategoryName, SubjectName, ChapterName, IdChapter
							FROM categories, `cqna`.`subjects`, chapters
							where categories.IdCategory=subjects.IdCategory and
    						subjects.IdSubject=chapters.IdSubject and
  							chapters.IdSubject = %s", 
							
							GetSQLValueString($colname_rSubject, "int"));
$rSubject = mysql_query($query_rSubject, $CqnaConnection) or die(mysql_error());
$row_rSubject = mysql_fetch_assoc($rSubject);
$totalRows_rSubject = mysql_num_rows($rSubject);

$colname_rChapter = "-1";
if (isset($_GET['IdSubject'])) {
  $colname_rChapter = $_GET['IdSubject'];
}
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rChapter = sprintf("SELECT * FROM chapters WHERE IdSubject = %s", GetSQLValueString($colname_rChapter, "int"));
$rChapter = mysql_query($query_rChapter, $CqnaConnection) or die(mysql_error());
$row_rChapter = mysql_fetch_assoc($rChapter);
$totalRows_rChapter = mysql_num_rows($rChapter);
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
                        <h2>Subject Manager: <?php echo $row_rSubject['CategoryName']; ?></h2>
                      </div></td>
                      <td width="487"><div class="toolbar-list" id="div">
                        <ul>
                          <li></li>
                          <li><a href="index.php"><span class="icon-32-cancel"></span>Close</a></li>
                          <li><a href="new_subject.php?idCat=<?php echo $_GET['idCat']; ?>"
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
                  <td>
                  <?php if(isset($_GET['is'])) { ?>
                  
                  <table width="100%" border="0" cellspacing="0" cellpadding="0" class="OperationSuccessful"">
                    <tr>
                      <td>Chapter Added Successfully..</td>
                    </tr>
                  </table>
                  
                  <?php } ?>
                  
                  </td>
                  </tr>
                <tr>
                  <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                      <td width="78%" align="left" valign="top"><?php if ($totalRows_rChapter > 0) { // Show if recordset not empty ?>
  <table width="690" border="0" cellpadding="0" cellspacing="0" id="NCB_table"><caption>
    <?php echo $row_rSubject['SubjectName']; ?>
    </caption>
    <tr>
      <th width="105">Chapter Value</th>
      <th width="493">Chapter Name</th>
      <th width="92">Action</th>
    </tr>
    <?php do { ?>
      <tr>
        <td align="center" valign="middle"><?php $cv=$row_rChapter['ChapterValue']; echo $cv; ?></td>
        <td><?php echo $row_rChapter['ChapterName']; ?></td>
        <td><a href="add_topics.php?IdChapter=<?php echo $row_rChapter['IdChapter']; ?>&idCat=<?php echo $_GET['idCat']; ?>&IdSubject=<?php echo $_GET['IdSubject'];  ?>">Add Topics</a></td>
      </tr>
      <?php } while ($row_rChapter = mysql_fetch_assoc($rChapter)); ?>
  </table>
  <?php } // Show if recordset not empty ?>                        <br /></td>
                      <td width="22%" align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                        <tr>
                          <td align="right" valign="top"><form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
                            <table align="center">
                              <tr valign="baseline">
                                <td align="left" nowrap="nowrap">Chapter Name:</td>
                              </tr>
                              <tr valign="baseline">
                                <td align="left" nowrap="nowrap"><input type="text" name="ChapterName" value="" size="30" /></td>
                              </tr>
                              <tr valign="baseline">
                                <td align="left" valign="top" nowrap="nowrap">Chapter Description:</td>
                              </tr>
                              <tr valign="baseline">
                                <td align="left" valign="top" nowrap="nowrap"><textarea name="ChapterDescription" cols="30" rows="5"></textarea></td>
                              </tr>
                              <tr valign="baseline">
                                <td align="left" nowrap="nowrap"><input type="submit" value="Create Chapter" />
                                  <input type="hidden" name="MM_insert" value="form1" />
                                  <input type="hidden" name="IdSubject" value="<?php echo $_GET['IdSubject']; ?>" />
                                  <input name="ChapterValue" type="hidden" value="<?php echo $totalRows_rChapter; ?>" />
                                  </td>
                              </tr>
                            </table>
                          </form></td>
                        </tr>
                      </table></td>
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
<?php
mysql_free_result($rSubject);

mysql_free_result($rChapter);
?>
