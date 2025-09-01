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

mysql_select_db($database_CqnaConnection, $CqnaConnection);
//$query_rProfileFriends = "SELECT * FROM subject_mates";

$query_rProfileFriends = "SELECT user.userId, user.name, user.firstName, user.lastName, subject_mates.IdSubject, profile_pictures.ThumbData 
							FROM user 
							JOIN subject_mates
								ON subject_mates.userId=user.userId
								OR subject_mates.userIdMate=user.userId
							LEFT JOIN profile_pictures ON user.userId=profile_pictures.userId AND IsDefault='1'
							WHERE (subject_mates.userId='$userId' OR subject_mates.userIdMate='$userId')
								AND user.userId <> '$userId'
								AND IsConfirm = '1'
							LIMIT 5";
$rProfileFriends = mysql_query($query_rProfileFriends, $CqnaConnection) or die(mysql_error());
$row_rProfileFriends = mysql_fetch_assoc($rProfileFriends);
$totalRows_rProfileFriends = mysql_num_rows($rProfileFriends);

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rTotalMates = "SELECT COUNT(user.userId) AS TotalMates
						FROM user
						JOIN subject_mates 
							ON subject_mates.userId=user.userId 
							OR subject_mates.userIdMate=user.userId
						WHERE (subject_mates.userId='$userId' 
							OR subject_mates.userIdMate='$userId') 
							AND user.userId <> '$userId' 
							AND IsConfirm = '1'";
$rTotalMates = mysql_query($query_rTotalMates, $CqnaConnection) or die(mysql_error());
$row_rTotalMates = mysql_fetch_assoc($rTotalMates);
$totalRows_rTotalMates = mysql_num_rows($rTotalMates);
?>

<link href="../styles/default.css" rel="stylesheet" type="text/css">
<?php if ($totalRows_rProfileFriends > 0) { // Show if recordset not empty ?>
<table width="255" border="0" cellpadding="0" cellspacing="0" id="subjectMates">
  <tr>
  <th colspan="2">
	
	<?php 
	if($_GET['id']== $_SESSION['MM_UserId'])
	{ 
		echo "<a href=profile.php?id=" . $_GET['id'] . "&pd=mates>My Mates (" . $row_rTotalMates['TotalMates'] . ")</a>";
	} 
	else 
	{ 
		echo "<a href=profile.php?id=" . $_GET['id'] . "&pd=mates>Mates (" . $row_rTotalMates['TotalMates'] . ")</a>";
	} 
	
	?>
    
  </th>
  </tr>
  <?php do { ?>
    <tr>
      <td width="44">
       <?php 
			if($row_rProfileFriends['ThumbData'] == "") 
			{
				echo "<a href=profile.php?id=" . $row_rProfileFriends['userId'] . ">" ; 
				echo "<img src=\"styles/blankSilhouette.png\" width=\"35\" height=\"35\" border=\"0\">";
        		echo "</a>";
			} 
			else
			{		 
			 	$ImageData = stripslashes($row_rProfileFriends['ThumbData']); 
				echo "<a href=profile.php?id=" . $_SESSION['MM_UserId'] . ">"; 
				echo '<img src="data:image/jpg;base64,'.$ImageData.'" width=35 height=35 class=picture_border />';
				echo "</a>";
			}
        ?>
        
        </a>
      </td>
      <td width="203" align="left" valign="middle"><a href="profile.php?id=<?php echo $row_rProfileFriends['userId']; ?>"><?php echo ucwords($row_rProfileFriends['firstName']) . " " . ucwords($row_rProfileFriends['lastName']); ?></a>
        <?php //echo $row_rProfileFriends['IdSubject']; ?></td>
    </tr>
    <tr>
      <td colspan="2" align="right"><hr size="1" noshade color="#CCCCCC"/></td>
    </tr>
    
    <?php } while ($row_rProfileFriends = mysql_fetch_assoc($rProfileFriends)); ?>
</table>
<?php } // Show if recordset not empty ?>
<?php
mysql_free_result($rProfileFriends);

mysql_free_result($rTotalMates);
?>
