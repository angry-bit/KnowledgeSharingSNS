<?php //require_once('../Connections/CqnaConnection.php'); ?>
<script type="text/javascript" src="../jquery/jquery.js"></script>
<script type="text/javascript" src="../jquery/SubjectSuggestedFriends.js"></script>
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
$userId = $_SESSION['MM_UserId'];
$query_rSuggestedSubjectFriends = "SELECT user.userId, user.name, user.firstName, user.lastName, subject_mates.userIdMate
									FROM `cqna`.`user`
									LEFT JOIN subject_mates
									on user.userId = subject_mates.userIdMate
									WHERE subject_mates.userId IS NULL AND user.userId <> '$userId'";

$rSuggestedSubjectFriends = mysql_query($query_rSuggestedSubjectFriends, $CqnaConnection) or die(mysql_error());
$row_rSuggestedSubjectFriends = mysql_fetch_assoc($rSuggestedSubjectFriends);
$totalRows_rSuggestedSubjectFriends = mysql_num_rows($rSuggestedSubjectFriends);

//$userId = $row_rSuggestedSubjectFriends['userId'];
//$firstName = $row_rSuggestedSubjectFriends['firstName'];
//$lastName = $row_rSuggestedSubjectFriends['lastName'];

?>
<link href="../styles/mates.css" rel="stylesheet" type="text/css">
<?php if($totalRows_rSuggestedSubjectFriends > 0) { ?>
<table width="255" border="0" cellspacing="0" cellpadding="0" id="SuggestedSubjectMatesTitle">
<tr>
<th><span class="suggestedTitle">Suggested Mates</span></th>
<th align="center"><a href="#" ><span class="small"> Show All </span></a></th>
</tr>
  <tr>
    <td colspan="2">
  		<div id="SuggestedSubjectMates">
        <ul id="crystal">
        <?php do { ?>
         	<li id="list<?php echo $row_rSuggestedSubjectFriends['userId']; ?>">
            <img src="library/AskQuestionStatus/blankSilhouette.png" width="50" height="50">
         	<span class="del"><a href="#" class="delete" id="<?php echo  $row_rSuggestedSubjectFriends['userId'];?> ">X</a></span>
            <a href="#" class="suggestedSubjectMateName"><?php echo ucwords($row_rSuggestedSubjectFriends['firstName']) . ' ' . ucwords($row_rSuggestedSubjectFriends['lastName']); ?></a>
            <br />
            <div class="addMate">
          	  <a href="#" onclick="addAsSubjectMate(<?php echo $_SESSION['MM_UserId']; ?>, <?php echo $row_rSuggestedSubjectFriends['userId'];?>, <?php echo $_GET['IdSubject'];?>)" class="uibutton icon add becomeMate" id="<?php echo $row_rSuggestedSubjectFriends['userId']; ?>"><?php echo 'Become Mate'; ?></a>
            
            </div>
            <div class="MateRequestLoading"></div>
            <br/>
            
          <?php } while ($row_rSuggestedSubjectFriends = mysql_fetch_assoc($rSuggestedSubjectFriends)); ?>
          <li>
          	<a href="#">Show all</a>
          </li>
      </ul>
  </div>
  </td>
  </tr>
</table>
<?php } ?>

    <?php
mysql_free_result($rSuggestedSubjectFriends);
?>