<?php include("dll/logoutRestrictuser.php"); ?>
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

$maxRows_rCategories = 10;
$pageNum_rCategories = 0;
if (isset($_GET['pageNum_rCategories'])) {
  $pageNum_rCategories = $_GET['pageNum_rCategories'];
}
$startRow_rCategories = $pageNum_rCategories * $maxRows_rCategories;

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rCategories = "SELECT * FROM categories";
$query_limit_rCategories = sprintf("%s LIMIT %d, %d", $query_rCategories, $startRow_rCategories, $maxRows_rCategories);
$rCategories = mysql_query($query_limit_rCategories, $CqnaConnection) or die(mysql_error());
$row_rCategories = mysql_fetch_assoc($rCategories);

if (isset($_GET['totalRows_rCategories'])) {
  $totalRows_rCategories = $_GET['totalRows_rCategories'];
} else {
  $all_rCategories = mysql_query($query_rCategories);
  $totalRows_rCategories = mysql_num_rows($all_rCategories);
}
$totalPages_rCategories = ceil($totalRows_rCategories/$maxRows_rCategories)-1;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><!-- InstanceBegin template="/Templates/index.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!-- InstanceBeginEditable name="doctitle" -->
<title></title>
<!-- InstanceEndEditable -->
<link href="styles/default.css" rel="stylesheet" type="text/css" />
<!-- InstanceBeginEditable name="head" -->
<style>
		@import "library/LightFace/Assets/LightFace.css";
	</style>
	<link rel="stylesheet" href="library/LightFace/Assets/lightface.css" />

<link href="library/AskQuestionStatus/status.css" rel="stylesheet" type="text/css" />
<link href="styles/buttons.css" rel="stylesheet" type="text/css" />
<!--------------------------------------------------------------------------------------->
	<script src="https://ajax.googleapis.com/ajax/libs/mootools/1.3.0/mootools.js"></script>
	<script src="library/LightFace/Source/LightFace.js"></script>
	<script src="library/LightFace/Source/LightFace.js"></script>
	<script src="library/LightFace/Source/LightFace.IFrame.js"></script>
	<script src="library/LightFace/Source/LightFace.Image.js"></script>
	<script src="library/LightFace/Source/LightFace.Request.js"></script>
	<script>
		function SubStatistics(IdSubject)
		{	
			url = "dll/SubjectStatistics.php?IdSubject=" + IdSubject;
			light = new LightFace.IFrame(
			{
				height:500, 
				width:800, 
				url: url, 
				title: '<?php echo $_SESSION['MM_DisplayName']; ?>' 
			}).addButton('Close', function() { light.close(); },true).open();
		}
	</script>
<!------------------------------------------------------------------------------------------->

<!-- InstanceEndEditable -->
</head>

<body>
<table id="SimpleHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table width="980" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
          <td><!-- InstanceBeginEditable name="HeaderTopNavigation" -->
            <?php
		  /////////////////////////
		  include("dll/header.php");
		  /////////////////////////		  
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
        <td width="157" align="left" valign="top"><table width="200" border="0" cellspacing="0" cellpadding="0" id="leftColumn">
          <tr>
            <td align="left" valign="top"><!-- InstanceBeginEditable name="LeftColumn" -->
              <table width="200" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td><table id="navigationLeft" width="200" border="0" cellpadding="1" cellspacing="0">
                    <tr>
                      <th width="169">Categories</a></th>
                      <th width="27"><div id="subjects"></div></th>
                    </tr>
                    <?php do { ?>
                    <tr id="IdCategory<?php echo "_" . $row_rCategories['IdCategory']; ?>">
                      <td colspan="2"
                      <?php
						if($row_rCategories['IdCategory']==$_GET['IdCategory'])
						{
							echo "class=subjectSelected";
						}
					  
					  ?>
                      >
                      <div  id="<?php echo $row_rCategories['IdCategory']; ?>" class="IdCategory">
                      <a href="?IdCategory=<?php echo $row_rCategories['IdCategory']; ?>"><?php echo $row_rCategories['CategoryName']; ?></a>
                      </div>                      
                      </td>
                    </tr>
                    <?php } while ($row_rCategories = mysql_fetch_assoc($rCategories)); ?>
              </table></td>
                </tr>
              </table>
              <script type="text/javascript" src="jquery/jquery.js"></script>
              <script type="text/javascript" src="jquery/SubjectForUserRegister.js"></script>
			  <script type="text/javascript" src="jquery/CategoryClickShowSubjects.js"></script>
			  <script type="text/javascript" src="jquery/TextMoreLess.js"></script>

<input name="" type="hidden" value="" id="selectedCategoryField" />
            <!-- InstanceEndEditable --></td>
            </tr>
          </table></td>
        <td align="left" valign="top"><table width="780" border="0" cellspacing="0" cellpadding="0" id = "MainContaint">
          <tr>
              <td align="left" valign="top"><table width="500" border="0" cellspacing="0" cellpadding="0" id="contentArea">
                <tr>
                  <td align="left" valign="top"><!-- InstanceBeginEditable name="MainContentArea" -->
              <table width="100%" border="0" cellspacing="0" cellpadding="0" >
                <tr>
                  <td>
				  <?php
				  //////////////////
				  include("jquery/CategoryClickShowSubjects.php");
				  ///////////////////				  
				  ?>&nbsp;
                  </td>
                </tr>
              </table>
            <!-- InstanceEndEditable --></td>
                </tr>
              </table></td>
              <td align="left" valign="top"><table width="280" border="0" cellspacing="0" cellpadding="0" id="rightColumn">
                <tr>
                  <td align="left" valign="top"><!-- InstanceBeginEditable name="RightColumn" -->
              <div id="operation"></div>
            <!-- InstanceEndEditable --></td>
                </tr>
              </table></td>
            </tr>
        </table></td>
        </tr>
      <tr>
        <td colspan="2"><!-- InstanceBeginEditable name="Footer" -->
          <?php 
		/////////////////
		include("dll/footer.php");
		////////////////
		
		?><!-- InstanceEndEditable --></td>
      </tr>
    </table></td>
  </tr>
</table>
</body>
<!-- InstanceEnd --></html>
<?php
mysql_free_result($rCategories);
?>
