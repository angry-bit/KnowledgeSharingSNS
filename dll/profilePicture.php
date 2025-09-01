<?php 	//include("../dll/logoutRestrictuser.php"); ?> 
<?php //require_once('../Connections/CqnaConnection.php'); ?>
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

if($_GET['id'] == $_SESSION['MM_UserId'])
{
	$userId = $_SESSION['MM_UserId'];
}
elseif(isset($_SESSION['MM_UserId']) && $_GET['IdSubject'] != "")
{
	$userId = $_SESSION['MM_UserId'];
}
else
{
	$userId = $_GET['id'];
}

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rProfilePic = "SELECT * FROM profile_pictures 
						WHERE userId='$userId'
						AND IsDefault = '1'
						LIMIT 1";
$rProfilePic = mysql_query($query_rProfilePic, $CqnaConnection) or die(mysql_error());
$row_rProfilePic = mysql_fetch_assoc($rProfilePic);
$totalRows_rProfilePic = mysql_num_rows($rProfilePic);
?>
<?php if($totalRows_rProfilePic != 0) { ?>

<table width="255" border="0" cellpadding="2" cellspacing="0" id="profilePicture">
  <?php do { ?>
    <tr>
      <td width="17" align="left">  
	<?php 	$ImageData = stripslashes($row_rProfilePic['ThumbData']); 
			
			echo "<a href=profile.php?id=" . $userId . ">"; 
			echo '<img src="data:image/jpg;base64,'.$ImageData.'" class=picture_border />';
			echo "</a>"; 
	?></td>
    <td width="238" align="left" valign="top">
    
    <?php 
		if($_GET['IdSubject'] !=""){	
			echo "<a href=\"profile.php?id=" . $_SESSION['MM_UserId'] . "\">" . $_SESSION['MM_DisplayName'] . "</a>"; 
		}
		
		if($_GET['IdSubject'] !=""){	
			echo "<br/><a href=\"editprofile.php?cpic\">Change Picture</a>"; 
		}
	?>
    
    </td>
    </tr>
    <?php } while ($row_rProfilePic = mysql_fetch_assoc($rProfilePic)); ?>
</table>

<?php } ?>
<?php
mysql_free_result($rProfilePic);
?>