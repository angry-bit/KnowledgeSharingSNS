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

//$userId = $_SESSION['MM_UserId'];
$userId = $_GET['id'];
$IdSubject = $_GET['IdSub'];

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rUserRegSubjects = 
"SELECT user.userId, user.name, subjects.IdSubject, subjects.SubjectName, IdUserSubject
FROM `cqna`.`user`, subjects, user_subjects
where user.userId = user_subjects.userId 
	and subjects.IdSubject = user_subjects.IdSubject
	and user.userId = '$userId'";
$rUserRegSubjects = mysql_query($query_rUserRegSubjects, $CqnaConnection) or die(mysql_error());
$row_rUserRegSubjects = mysql_fetch_assoc($rUserRegSubjects);
$totalRows_rUserRegSubjects = mysql_num_rows($rUserRegSubjects);
?>
<?php if($totalRows_rUserRegSubjects > 0){ ?>
<table width="200" border="0" cellpadding="1" cellspacing="0" id="navigationLeft">
  <tr>
    <th><?php if($_GET['id'] == $_SESSION['MM_UserId']) 
				{ echo "My Subjects"; }
			else{ echo "Subjects";} ?></th>
  </tr>
  <?php do { ?>
    <tr>
      <td
	  	<?php 
			if($row_rUserRegSubjects['IdSubject'] == $_GET['IdSub']) 
			{
				echo "class=subjectSelected";
			}
		?>>
      
      
      <a href="profile.php?id=<?php echo $_GET['id']; ?>&IdSub=<?php echo $row_rUserRegSubjects['IdSubject']; ?>&pd=statistics"><?php echo $row_rUserRegSubjects['SubjectName']; ?></a></td>
    </tr>
    <?php } while ($row_rUserRegSubjects = mysql_fetch_assoc($rUserRegSubjects)); ?>
</table>
 <?php } ?>
<?php
mysql_free_result($rUserRegSubjects);
?>
