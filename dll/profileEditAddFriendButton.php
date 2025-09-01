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


$userId = $_SESSION['MM_UserId'];
$userIdMate = $_GET['id'];

// Check to acceept mate request 
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rAcceptMateReq = "SELECT * FROM subject_mates
							WHERE userId='$userId'
								AND userIdMate='$userIdMate'
									AND IsConfirm='0'
										LIMIT 1";
$rAcceptMateReq = mysql_query($query_rAcceptMateReq, $CqnaConnection) or die(mysql_error());
$row_rAcceptMateReq = mysql_fetch_assoc($rAcceptMateReq);
$totalRows_rAcceptMateReq = mysql_num_rows($rAcceptMateReq);

//Check for pending mate request
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rIsMateReqPanding = "SELECT * FROM subject_mates 
								WHERE userId='$userIdMate' 
									AND userIdMate='$userId' 
										AND IsConfirm='0'
											LIMIT 1";							
$rIsMateReqPanding = mysql_query($query_rIsMateReqPanding, $CqnaConnection) or die(mysql_error());
$row_rIsMateReqPanding = mysql_fetch_assoc($rIsMateReqPanding);
$totalRows_rIsMateReqPanding = mysql_num_rows($rIsMateReqPanding);

//Check that mate or not? 
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rIsMate = "SELECT * FROM subject_mates 
					WHERE ((userId='$userId' AND userIdMate='$userIdMate')
						OR (userId='$userIdMate' AND userIdMate='$userId'))
							AND IsConfirm='1'
								LIMIT 1";						
	$rIsMate = mysql_query($query_rIsMate, $CqnaConnection) or die(mysql_error());
	$row_rIsMate = mysql_fetch_assoc($rIsMate);
	$totalRows_rIsMate = mysql_num_rows($rIsMate);
?>

<link href="../styles/buttons.css" rel="stylesheet" type="text/css">
<table width="255" border="0" cellspacing="0" cellpadding="0">
  <tr>
      <td width="236" align="left" valign="top">
      
      
		<?php //Mate request is panding. 
		if($totalRows_rIsMateReqPanding == 1){ ?>
		<a href="#" class="uibutton disable">Mate Request Panding </a>
        <?php }?>

		<?php // If already mates. 
			if($totalRows_rIsMate == 1){ ?>
        <div class="uibutton-group">
			<a href="#" class="uibutton disable">Mates</a>
        	<a href="#" class="uibutton" onClick="denyMate(<?php echo $_GET['id']; ?>);">Unmate</a>
        </div>
		<?php } //End of if statement ?>
	  
		<?php //If having no relations
			if($_GET['id'] != $_SESSION['MM_UserId'] and $totalRows_rIsMate == 0 and $totalRows_rIsMateReqPanding == 0 and $totalRows_rAcceptMateReq == 0){ 
		?>
   		
      <div id="becomemate">
        	<a href="#" onClick="profileaddAsMate(<?php echo $_SESSION['MM_UserId']; ?>, <?php echo $_GET['id']; ?>)" class="uibutton icon add">
            	Become Mate
            </a>
     	</div>
        
        <div style="display:none" id="loader">
        	<img src="styles/ajax-loader.gif">
        </div>
		
		<?php } //End of if statement ?>
      
        <?php //To accept request if mate is requesting to beccome mate.
		if($totalRows_rAcceptMateReq == 1){ ?>
		   
           <div class="uibutton-group" id="Mate">
              <a href="#" class="uibutton" onClick="acceptMate(<?php echo $_GET['id']; ?>);">Accept mate request</a>
              <a href="#" class="uibutton" onClick="denyMate(<?php echo $_GET['id']; ?>);">Not now</a>
            </div>
            <div style="display:none" id="<?php echo "Loader" . $row_rMyMateRequestsDetails['userId']; ?>" >
 				<img src="styles/ajax-loader.gif" />
 			</div>  
            
		<?php } //End of if statement ?>
        
        <?php //For session user to edit his profile.  
		if($_GET['id'] == $_SESSION['MM_UserId']){ ?>
		<a href="editprofile.php?basic" class="uibutton icon edit">Edit Profile</a>
        <?php } //End of if statement ?>

        </td>
      </tr>
</table>
<?php
mysql_free_result($rIsMate);

mysql_free_result($rIsMateReqPanding);

mysql_free_result($rAcceptMateReq);
?>