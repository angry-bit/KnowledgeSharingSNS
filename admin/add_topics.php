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
///////////////////////////////////////////////////////////////////////////////////////
if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
	
 	$IdChapter = $_GET['IdChapter'];
	
	mysql_select_db($database_CqnaConnection, $CqnaConnection);
	$query_rChapter = "SELECT ChapterValue FROM chapters where IdChapter = '$IdChapter'";
	$rChapter = mysql_query($query_rChapter, $CqnaConnection) or die(mysql_error());
	$row_rChapter = mysql_fetch_assoc($rChapter);
	$totalRows_rChapter = mysql_num_rows($rChapter);

	$ChapterValue = $row_rChapter['ChapterValue'];	 	
	$TopicNumber = $_POST['TopicValue'] + 1;
  	$TopicValue = $ChapterValue . "." . $TopicNumber;
  	$insertSQL = sprintf("INSERT INTO topics (IdChapter, TopicName, TopicDescription, TopicNumber, TopicValue) VALUES (%s, %s, %s, $TopicNumber, $TopicValue)",
                       GetSQLValueString($_POST['IdChapter'], "int"),
                       GetSQLValueString($_POST['TopicName'], "text"),
                       GetSQLValueString($_POST['TopicDescription'], "text"));

  	mysql_select_db($database_CqnaConnection, $CqnaConnection);
  	$Result1 = mysql_query($insertSQL, $CqnaConnection) or die(mysql_error());

  	$insertGoTo = "add_topics.php";
  	if (isset($_SERVER['QUERY_STRING'])) {
    	$insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    	$insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}
/////////////////////////////////////////////////////////////////////////

$IdChapter = "-1";
if(isset($_GET['IdChapter'])){
$IdChapter = $_GET['IdChapter'];
}

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rTopics = "SELECT categories.IdCategory, subjects.IdSubject, CategoryName, SubjectName, ChapterName, chapters.IdChapter, ChapterValue, topics.IdTopic, topics.TopicName, topics.TopicDescription, topics.DateCreated, topics.TopicNumber, topics.TopicValue
FROM   categories, `cqna`.`subjects`, chapters, topics
where  categories.IdCategory=subjects.IdCategory and
       subjects.IdSubject=chapters.IdSubject and
       chapters.IdChapter = topics.IdChapter and
       topics.IdChapter = '$IdChapter'";
$rTopics = mysql_query($query_rTopics, $CqnaConnection) or die(mysql_error());
$row_rTopics = mysql_fetch_assoc($rTopics);
$totalRows_rTopics = mysql_num_rows($rTopics);
///////////////////////////////////////////////////////////////////////////////////////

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
                        <h2>Category Manager:<?php echo $row_rTopics['CategoryName']; ?></h2>
                      </div></td>
                      <td width="487"><div class="toolbar-list" id="div">
                        <ul>
                          <li> <a href="index.php"><span class="icon-32-cancel"></span>Close</a> </li>
                          <li> <a href="add_chapters.php?idCat=<?php echo $_GET['idCat']; ?>&IdSubject=<?php echo $_GET['IdSubject'];  ?>"><span class="icon-32-back"></span>back</a> </li>
                           </ul>
                        </div></td>
                      </tr>
                  </table></td>
                </tr>
                <tr>
                  <td></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                      <td width="72%" align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                        <tr>
                          <td>
                          <?php if( $totalRows_rTopics > 0) { ?>
                          <table width="692" border="0" cellpadding="0" cellspacing="0" id="NCB_table">
                              <caption>
                              <?php echo $row_rTopics['SubjectName']; ?>: <?php echo $row_rTopics['ChapterName']; ?> 
                              </caption>
                              <tr>
                                <th width="90">Topic Value</th>
                                <th width="432">Topic Name</th>
                                <th width="170">DateCreated</th>
                              </tr>
                              <?php do { ?>
                                <tr>
                                  <td><?php $tv= $row_rTopics['TopicValue']; echo $tv; ?></td>
                                  <td><?php echo $row_rTopics['TopicName']; ?></td>
                                  <td><?php echo $row_rTopics['DateCreated']; ?></td>
                                </tr>
                                <?php } while ($row_rTopics = mysql_fetch_assoc($rTopics)); ?>
                            </table>
                            
                          <?php } ?>                              </td>
                        </tr>
                      </table></td>
                      <td width="28%" align="right" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                        <tr>
                            <td><form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
                              <table align="center">
                                <tr valign="baseline">
                                  <td align="left" nowrap="nowrap">Topic Name:</td>
                                  </tr>
                                <tr valign="baseline">
                                  <td align="left" nowrap="nowrap"><input type="text" name="TopicName" value="" size="30" /></td>
                                  </tr>
                                <tr valign="baseline">
                                  <td align="left" nowrap="nowrap">Topic Description:
                                    <label for="TopicDescription"></label></td>
                                </tr>
                                <tr valign="baseline">
                                  <td align="left" nowrap="nowrap"><textarea name="TopicDescription" id="TopicDescription" cols="30" rows="8"></textarea></td>
                                </tr>
                                <tr valign="baseline">
                                  <td align="left" nowrap="nowrap"><input type="hidden" name="IdChapter" value="<?php echo $_GET['IdChapter']; ?>" />
                                    <input name="TopicValue" type="hidden" id="TopicValue" value="<?php echo $totalRows_rTopics; ?>" />
                                    <input type="hidden" name="MM_insert" value="form1" />
                                    <input type="submit" value="Insert record" />
                                    <br />
<label for="TopicValue"></label>
<br />
<label for="ChapterValue"></label></td>
                                </tr>
                              </table>
                            </form></td>
                          </tr>
                      </table>
<p>&nbsp;</p></td>
                    </tr>
                  </table></td>
                </tr>
                <tr>
                  <td>&nbsp;
                 
                  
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
if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) 
{
	mysql_free_result($rChapter);
}
mysql_free_result($rTopics);
?>
