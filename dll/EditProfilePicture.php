<?php 	//include("dll/logoutRestrictuser.php"); 
		require_once 'library/phpthumb/ThumbLib.inc.php';
ob_start(); ?>
<?php require_once('Connections/CqnaConnection.php'); 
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


//////////////////////////////////////////////////////////////////////////////
if ((isset($_GET['idpic'])) && ($_GET['idpic'] != "")) {
  $deleteSQL = sprintf("DELETE FROM profile_pictures WHERE IdPicture=%s",
                       GetSQLValueString($_GET['idpic'], "int"));

  	mysql_select_db($database_CqnaConnection, $CqnaConnection);
  	$Result1 = mysql_query($deleteSQL, $CqnaConnection) or die(mysql_error());

	$deleteGoTo = "editprofile.php?cpic&deleted";
	header(sprintf("Location: %s", $deleteGoTo));
}
//////////////////////////////////////////////////////////////////////////
if ((isset($_GET["idprofile"])) && ($_GET["idprofile"] != "")) {
	
	$userId = $_SESSION['MM_UserId'];
	$IdPicture = $_GET['idprofile'];
  	$updateSQL = sprintf("UPDATE profile_pictures 
							SET IsDefault='1' 
							WHERE IdPicture='$IdPicture' 
							AND userId='$userId'
							AND IsDefault='0'");

  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  $Result1 = mysql_query($updateSQL, $CqnaConnection) or die(mysql_error());
  
  $updateSQL1 = sprintf("UPDATE profile_pictures 
							SET IsDefault='0' 
							WHERE userId='$userId'
							AND IsDefault='1'
							AND IdPicture != '$IdPicture'");

  $Result1 = mysql_query($updateSQL1, $CqnaConnection) or die(mysql_error());

  $updateGoTo = "editprofile.php?cpic&profiled";
/*  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }*/
  header(sprintf("Location: %s", $updateGoTo));
}
////////////////////////////////////////////////////////////////////////

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
	$file = $_FILES['userfile'];
	$name = split('/',urldecode($file['name']));
		
	$save_path1="images\\";    
	$picture_name=$name[count($name)-1];
	$picture_size=$file['size'];
	$picture_type=$file['type'];

		if($picture_size <= 0)
		{
		 	header ("Location: editprofile.php?cpic&noPic");
  			exit;
		}
		/*if($picture_type!="image/gif" && $picture_type != "image/png")
		{
			if($picture_type!="image/jpeg")
			{ 	
				header ("Location: editprofile.php?cpic&typePic");
  				exit;
			}
		}*/
		
		$tmpName = $_FILES['userfile']['tmp_name'];
		$thumb = PhpThumbFactory::create($_FILES['userfile']['tmp_name']);
		$thumb->adaptiveResize(100, 100);
		$thumb->save("images/$picture_name");
		$newThumbAddress = "images/" . $picture_name;		
		if(file_exists("$newThumbAddress") && $picture_name!="")
		{
			$ThumbSize = filesize($newThumbAddress);
			$ThumbType = $picture_type;		
			$ThumbName = $picture_name;
			
			$newThumb = fopen($newThumbAddress, 'rb');
			$thumbContent = fread($newThumb, filesize($newThumbAddress));
			$thumbContentBase64 = base64_encode($thumbContent);
			fclose($newThumb);
			//echo $thumbContentBase64;
			unlink($newThumbAddress);
		}
		$fp = fopen($tmpName, 'r');
		$imgContent = fread($fp, filesize($tmpName));
		$img_str = base64_encode($imgContent);
		fclose($fp);		
		

	$userId = $_SESSION['MM_UserId'];
	
	if($_POST['total_pic'] == 0)
	{
		$IsDefault = 1;
	}
	else
	{
		$IsDefault = 0;
	}

	$insertSQL = "INSERT INTO profile_pictures (userId, PictureName, PictureSize, IsDefault, ImageData, PictureType, ThumbName, ThumbSize, ThumbType, ThumbData)
				   VALUES ('$userId', '$picture_name', '$picture_size', '$IsDefault', '$img_str', '$picture_type', '$ThumbName', '$ThumbSize', '$ThumbType', '$thumbContentBase64')";

  	mysql_select_db($database_CqnaConnection, $CqnaConnection);
  	$Result1 = mysql_query($insertSQL, $CqnaConnection) or die(mysql_error());

 	$insertGoTo = "editprofile.php?cpic&success";
	
/*	  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  	}*/
	
	header(sprintf("Location: %s", $insertGoTo));
}
$maxRows_rPictureEdit = 10;
$pageNum_rPictureEdit = 0;
if (isset($_GET['pageNum_rPictureEdit'])) {
  $pageNum_rPictureEdit = $_GET['pageNum_rPictureEdit'];
}

$startRow_rPictureEdit = $pageNum_rPictureEdit * $maxRows_rPictureEdit;

$userId = $_SESSION['MM_UserId'];

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rPictureEdit = "SELECT * FROM profile_pictures WHERE userId = '$userId' order by IdPicture DESC";
$query_limit_rPictureEdit = sprintf("%s LIMIT %d, %d", $query_rPictureEdit, $startRow_rPictureEdit, $maxRows_rPictureEdit);
$rPictureEdit = mysql_query($query_limit_rPictureEdit, $CqnaConnection) or die(mysql_error());
$row_rPictureEdit = mysql_fetch_assoc($rPictureEdit);

if (isset($_GET['totalRows_rPictureEdit'])) {
  $totalRows_rPictureEdit = $_GET['totalRows_rPictureEdit'];
} else {
  $all_rPictureEdit = mysql_query($query_rPictureEdit);
  $totalRows_rPictureEdit = mysql_num_rows($all_rPictureEdit);
}
$totalPages_rPictureEdit = ceil($totalRows_rPictureEdit/$maxRows_rPictureEdit)-1;

$currentPage = $_SERVER["PHP_SELF"];

$queryString_rPictureEdit = "";
if (!empty($_SERVER['QUERY_STRING'])) {
  $params = explode("&", $_SERVER['QUERY_STRING']);
  $newParams = array();
  foreach ($params as $param) {
    if (stristr($param, "pageNum_rPictureEdit") == false && 
        stristr($param, "totalRows_rPictureEdit") == false) {
      array_push($newParams, $param);
    }
  }
  if (count($newParams) != 0) {
    $queryString_rPictureEdit = "&" . htmlentities(implode("&", $newParams));
  }
}
$queryString_rPictureEdit = sprintf("&totalRows_rPictureEdit=%d%s", $totalRows_rPictureEdit, $queryString_rPictureEdit);
?>

<table width="480" border="0" cellspacing="0" cellpadding="0" id="editProfile">
  <tr>
    <th colspan="2" align="left" valign="top"><?php echo $_SESSION['MM_DisplayName']; ?>&nbsp;&gt; Profile Pictures</th>
  </tr>
  <tr>
    <td colspan="2" align="left" valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="2"><form action="<?php echo $editFormAction; ?>" method="post" enctype="multipart/form-data" name="form1" id="form1">
      <table width="480" border="0" align="center" cellpadding="0" cellspacing="0" >
        <tr valign="baseline" class="profilePictureSelected">
          <td nowrap="nowrap" align="right">Picture:</td>
          <td><input name="userfile" type="file" class="form_color" id="userfile" size="36" /></td>
          <td align="left"><input type="submit" value="Upload" /></td>
        </tr>
        <tr valign="baseline">
          <td nowrap="nowrap" align="right"><input  type="hidden" name="MM_insert" value="form1" /></td>
          
          <td colspan="2"><input  type="hidden" name="total_pic" value="<?php echo $totalRows_rPictureEdit; ?>" /></td>
        </tr>
      </table>
    </form></td>
  </tr>
  <tr>
    <td colspan="2" align="center">
    <?php
		if(isset($_GET['noPic']))
		{ 
			echo "<strong class=\"ErrorMessage\"> No picture found!</strong>";
		}
		if(isset($_GET['typePic']))
		{ 
			echo "<strong class=\"ErrorMessage\"> GIF, PNG and JPEG pictures are allowed only. </strong>";
		}
		if(isset($_GET['success']))
		{ 
			echo "<strong class=\"OperationSuccessful\"> Picture uploaded successfully. </strong>";
		}
		if(isset($_GET['deleted']))
		{ 
			echo "<strong class=\"OperationSuccessful\"> Picture deleted successfully. </strong>";
		}
		if(isset($_GET['profiled']))
		{ 
			echo "<strong class=\"OperationSuccessful\"> Profile picture changed successfully. </strong>";
		}
	?>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="2"><?php if ($totalRows_rPictureEdit > 0) { // Show if recordset not empty ?>
  <table width="450" border="0" align="center" cellpadding="4" cellspacing="0">
    <?php do { ?>
      <tr <?php if($row_rPictureEdit['IsDefault'] == 1) {echo "class=\"profilePictureSelected\"";} ?>>
        <?php// $i=0; ?>
        <?php //do { ?>
          <td width="18" ><?php 
	   
		  $id = $row_rPictureEdit['userId']; 
		  $name = $row_rPictureEdit['PictureName']; 
		  $size = $row_rPictureEdit['PictureSize']; 
		  $type = $row_rPictureEdit['PictureType'];	
		  $ImageData = stripslashes($row_rPictureEdit['ThumbData']); 
	  
		 // header("Content-length: $size");
		 // header("Content-type: $type");

		 echo '<img src="data:image/jpg;base64,'.$ImageData.'" class=picture_border />';
?></td>
          <td width="416" align="right" valign="top" >
     <?php if($row_rPictureEdit['IsDefault'] == 0){ ?>    
        <div class="uibutton-group"> 
        	<a href="editprofile.php?cpic&idpic=<?php echo $row_rPictureEdit['IdPicture']; ?>" class="uibutton">Delete</a>
            
        	<a href="editprofile.php?cpic&idprofile=<?php echo $row_rPictureEdit['IdPicture']; ?>" class="uibutton">Make Profile Picture</a>
        </div>        
        <?php } ?>
          </td>
          <?php //$i=$i+1; if($i==3){break;}?>
          <?php //} while ($row_rPictureEdit = mysql_fetch_assoc($rPictureEdit)); ?>
      </tr>
      <tr>
        <td colspan="2" ><hr/></td>
      </tr>
      <?php } while ($row_rPictureEdit = mysql_fetch_assoc($rPictureEdit)); ?>
  </table>
  <?php } // Show if recordset not empty ?></td>
  </tr>
  <tr>
  	<td align="center">(Profile Pictures <?php echo ($startRow_rPictureEdit + 1) ?> to <?php echo min($startRow_rPictureEdit + $maxRows_rPictureEdit, $totalRows_rPictureEdit) ?> of <?php echo $totalRows_rPictureEdit ?>)</td>
  	<td align="center"><table width="200" border="0" align="center" cellpadding="0" cellspacing="0">
  	  <tr>
  	    <td width="197"><?php if ($pageNum_rPictureEdit > 0) { // Show if not first page ?>
  	      <a href="<?php printf("%s?pageNum_rPictureEdit=%d%s", $currentPage, 0, $queryString_rPictureEdit); ?>">First</a> |
  	      <?php } // Show if not first page ?>
  	      <?php if ($pageNum_rPictureEdit > 0) { // Show if not first page ?>
  	      <a href="<?php printf("%s?pageNum_rPictureEdit=%d%s", $currentPage, max(0, $pageNum_rPictureEdit - 1), $queryString_rPictureEdit); ?>">Previous</a> |
  	      <?php } // Show if not first page ?>
  	      <?php if ($pageNum_rPictureEdit < $totalPages_rPictureEdit) { // Show if not last page ?>
  	      <a href="<?php printf("%s?pageNum_rPictureEdit=%d%s", $currentPage, min($totalPages_rPictureEdit, $pageNum_rPictureEdit + 1), $queryString_rPictureEdit); ?>">Next</a> |
  	      <?php } // Show if not last page ?>
  	      <?php if ($pageNum_rPictureEdit < $totalPages_rPictureEdit) { // Show if not last page ?>
  	      <a href="<?php printf("%s?pageNum_rPictureEdit=%d%s", $currentPage, $totalPages_rPictureEdit, $queryString_rPictureEdit); ?>">Last</a>
  	      <?php } // Show if not last page ?></td>
	    </tr>
    </table></td>
  </tr>
</table>
  <?php
	mysql_free_result($rPictureEdit);
?>
