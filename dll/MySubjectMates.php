<?php //include("dll/logoutRestrictUser.php"); ?>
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
$userId  = $_SESSION['MM_UserId'];
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rMyMateRequests = "SELECT * FROM subject_mates 
							WHERE userId = '$userId' 
							AND IsConfirm = '0'  
							ORDER BY userId ASC";
$rMyMateRequests = mysql_query($query_rMyMateRequests, $CqnaConnection) or die(mysql_error());
$row_rMyMateRequests = mysql_fetch_assoc($rMyMateRequests);
$totalRows_rMyMateRequests = mysql_num_rows($rMyMateRequests);
?>
<link href="../styles/buttons.css" rel="stylesheet" type="text/css" />
<link href="../styles/default.css" rel="stylesheet" type="text/css" />

<?php if($totalRows_rMyMateRequests > 0) { //If no mates request then dont show this table   ?>

<table width="500" height="104" border="0" cellpadding="3" cellspacing="0" class="leftPaddingNCategory" id="mateRequests">

<tr >
   <th height="19" colspan="2" >Mate Requests</th>
   <th height="19" ><a href="mates_request.php?searchMate">Find  Mate</a></th>
  </tr>
<?php do { 	
				$userIdMate = $row_rMyMateRequests['userIdMate'];
				$query_rMyMateRequestsDetails = "SELECT * FROM `user` WHERE userId='$userIdMate'";
				$rMyMateRequestsDetails = mysql_query($query_rMyMateRequestsDetails, $CqnaConnection) or die(mysql_error());
				$row_rMyMateRequestsDetails = mysql_fetch_assoc($rMyMateRequestsDetails);
				$totalRows_rMyMateRequestsDetails = mysql_num_rows($rMyMateRequestsDetails);
				$userIdMate = $row_rMyMateRequestsDetails['userId'];
?>
    <tr>
      <td width="49" height="37" rowspan="2"><img src="styles/blankSilhouette.png" width="63" height="62" border="1" /></td>
      <td width="274" height="31" align="left" valign="middle">
      
      <a href="profile.php?id=<?php echo $row_rMyMateRequestsDetails['userId']; ?>"><?php echo ucwords($row_rMyMateRequestsDetails['firstName'] . " " . $row_rMyMateRequestsDetails['lastName']); ?></a></td>
      <td width="171" rowspan="2" align="right" valign="top">
      <div class="uibutton-group" id="<?php echo "mate" . $row_rMyMateRequestsDetails['userId']; ?>" >
      	<a href="#" onclick="acceptMate(<?php echo $userIdMate; ?>)" class="uibutton">Accept</a>
      	<a href="#" onclick="denyMate(<?php echo $userIdMate; ?>)" class="uibutton">Not Now</a>
      </div>
      
 <div style="display:none" id="<?php echo "Loader" . $row_rMyMateRequestsDetails['userId']; ?>" >
 	<img src="styles/ajax-loader.gif" />
 </div>     
     
      </td>
  </tr>
    <tr>
      <td height="23">&nbsp;</td>
  </tr>
    <tr>
      <td height="10" colspan="3">
      <hr/>
      </td>
    </tr>
    <?php } while ($row_rMyMateRequests = mysql_fetch_assoc($rMyMateRequests)); ?>
</table>

<?php } //End of if no mate request found ?>

<?php if($totalRows_rMyMateRequests == 0) { //If no mates request then dont show this table   ?>
<table width="500" border="0" cellspacing="0" cellpadding="4" id="subjectMates" class="leftPaddingNCategory">
  <tr>
    <th width="337">Mate Requests</th>
    <th width="147"><a href="mates_request.php?searchMate">Find Mate</a></th>
  </tr>
  <tr>
    <td colspan="2">No&nbsp;Mate requests.</td>
  </tr>
</table>
<?php } ?>

<?php
mysql_free_result($rMyMateRequests);
if($totalRows_rMyMateRequests > 0) { mysql_free_result($rMyMateRequestsDetails); }
?>
