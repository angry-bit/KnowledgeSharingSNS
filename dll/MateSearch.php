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

if(isset($_GET['q']) && $_GET['q'] !="")
{
	$q = trim($_GET['q']);
	
	mysql_select_db($database_CqnaConnection, $CqnaConnection);
	$query_rSearchMates = "SELECT user.userId, user.name, user.firstName, user.lastName, profile_pictures.IdPicture, profile_pictures.thumbData
							FROM `cqna`.`user`
							LEFT JOIN profile_pictures 
								ON user.userId=profile_pictures.userId 
								AND profile_pictures.IsDefault='1'
							WHERE (user.name LIKE '%$q%' OR user.firstName LIKE '%$q%' OR user.lastName LIKE '%$q%')
								AND (user.userLevel='2')";
	$rSearchMates = mysql_query($query_rSearchMates, $CqnaConnection) or die(mysql_error());
	$row_rSearchMates = mysql_fetch_assoc($rSearchMates);
	$totalRows_rSearchMates = mysql_num_rows($rSearchMates);
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<link href="../styles/default.css" rel="stylesheet" type="text/css" />
</head>

<body>
<table width="470" border="0" align="center" cellpadding="4" cellspacing="0">
  <tr>
    <td><form id="form1" name="form1" method="get" action="">
      <table width="470" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
          <td width="278"><label for=""></label>
            <input name="q" type="text" id="q" value="<?php echo $_GET['q']; ?>" size="50" /></td>
          <td width="222"><input type="submit" name="searchMate" id="searchMate" value="Search" /></td>
        </tr>
      </table>
    </form></td>
  </tr>
  <tr>
    <td>&nbsp;
      <?php if ($totalRows_rSearchMates > 0) { // Show if recordset not empty ?>
  <table width="470" border="0" cellpadding="2" cellspacing="0" id="subjectMates">
    <tr>
      <th colspan="3">&nbsp;<?php echo "Found " . $totalRows_rSearchMates . " mate(s)"; ?></th>
      </tr>
    <?php do { ?>
      <tr>
        <td width="86" height="40"><?php 
			if($row_rSearchMates['thumbData'] == "") 
			{
				echo "<a href=profile.php?id=" . $row_rSearchMates['userId'] . ">" ; 
				echo "<img src=\"styles/blankSilhouette.png\" width=\"50\" height=\"50\" border=\"0\">";
        		echo "</a>";
			} 
			else
			{		 
			 	$ImageData = stripslashes($row_rSearchMates['thumbData']); 
				echo "<a href=profile.php?id=" . $row_rSearchMates['userId'] . ">"; 
				echo '<img src="data:image/jpg;base64,'.$ImageData.'" width=50 height=50 class=picture_border />';
				echo "</a>";
			}
        ?></td>
        <td colspan="2"><a href="profile.php?id=<?php echo $row_rSearchMates['userId']; ?>"><?php echo ucwords($row_rSearchMates['firstName']) . " " . ucwords($row_rSearchMates['lastName']); ?></a></td>
        </tr>
      <tr>
        <td colspan="3"><hr size="1" noshade="noshade" color="#CCCCCC"/></td>
        </tr>
      <?php } while ($row_rSearchMates = mysql_fetch_assoc($rSearchMates)); ?>
  </table>
  <?php } // Show if recordset not empty ?></td>
  </tr>
</table>
</body>
</html>
<?php
//mysql_free_result($rSearchMates);
?>
