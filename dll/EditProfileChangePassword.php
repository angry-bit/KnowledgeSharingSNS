<?php //include("../dll/logoutRestrictuser.php"); ?>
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
$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?cpw";
}
if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) {
	
$name = $_SESSION['MM_Username'];
$password = trim($_POST['password']);
$userId = $_SESSION['MM_UserId'];

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rChangePass = "SELECT * FROM `user` 
						WHERE userId='$userId'
						AND name = '$name'
						AND password = '$password'";
$rChangePass = mysql_query($query_rChangePass, $CqnaConnection) or die(mysql_error());
$row_rChangePass = mysql_fetch_assoc($rChangePass);
$totalRows_rChangePass = mysql_num_rows($rChangePass);

	if($totalRows_rChangePass == 1)
	{	
	  $updateSQL = sprintf("UPDATE `user` SET password=%s WHERE userId=%s",
						   GetSQLValueString($_POST['passwordNew'], "text"),
						   GetSQLValueString($userId, "int"));
	
	  mysql_select_db($database_CqnaConnection, $CqnaConnection);
	  $Result1 = mysql_query($updateSQL, $CqnaConnection) or die(mysql_error());
	  
	  mysql_free_result($rChangePass); //Clost connection
	
		$updateGoTo = "editprofile.php?cpw&s";
	/*  if (isset($_SERVER['QUERY_STRING'])) {
		$updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
		$updateGoTo .= $_SERVER['QUERY_STRING'];
	  }*/
	  header(sprintf("Location: %s", $updateGoTo));
	}
	else
	{
		 header(sprintf("Location:editprofile.php?cpw&u"));
	}
}
?>
<script src="SpryAssets/SpryValidationPassword.js" type="text/javascript"></script>
<link href="SpryAssets/SpryValidationPassword.css" rel="stylesheet" type="text/css">
<script src="SpryAssets/SpryValidationConfirm.js" type="text/javascript"></script>
<link href="SpryAssets/SpryValidationConfirm.css" rel="stylesheet" type="text/css">

<link href="../styles/default.css" rel="stylesheet" type="text/css" />

<table width="480" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><form method="post" name="form1" action="<?php echo $editFormAction; ?>">
      <table width="480" align="center" id="editProfile">
          <tr valign="baseline">
            <th colspan="3" align="left" nowrap>
            <?php
			echo $_SESSION['MM_DisplayName'];
			 ?>            &gt; Change Password</th>
          </tr>
          <tr valign="baseline">
            <td colspan="3" align="left" nowrap>&nbsp;</td>
          </tr>
          <tr valign="baseline">
            <td width="61" align="right" nowrap>Current:</td>
            <td colspan="2" align="left"><span id="sprypassword2">
            <label for="password2"></label>
            <input type="password" name="password" id="password" value="" />
            <span class="passwordRequiredMsg">Enter current password.</span></span></td>
          </tr>
          <tr valign="baseline">
            <td nowrap align="right">New:</td>
            <td colspan="2" align="left"><span id="sprypassword1">
            <label for="passwordNew"></label>
            <input type="password" name="passwordNew" id="passwordNew">
            <span class="passwordRequiredMsg">Enter new password.</span><span class="passwordMinCharsMsg">Minimum 6 characters are required.</span></span></td>
          </tr>
          <tr valign="baseline">
            <td nowrap align="right">Re-New:</td>
            <td colspan="2" align="left"><span id="spryconfirm1">
              <label for="passwordNewRe"></label>
              <input type="password" name="passwordNewRe" id="passwordNewRe">
            <span class="confirmRequiredMsg">Enter new password again.</span><span class="confirmInvalidMsg">The password don't match.</span></span></td>
          </tr>
          <tr valign="baseline">
            <td nowrap align="right">&nbsp;</td>
            <td width="48" align="left"><input type="submit" value="Save"></td>
            <td width="355" align="left"><?php
                if(isset($_GET['s']))
                {
                    echo "<span> Your password have been changed successfully.</span>";
                }
				 if(isset($_GET['u']))
                {
                    echo "<span> ERROR. Try again with correct password.</span>";
                }
                ?></td>
          </tr>
        </table>
        <input type="hidden" name="MM_update" value="form1">
        <input type="hidden" name="userId" value="<?php echo $_SESSION['MM_UserId']; ?>">
    </form></td>
  </tr>
</table>
<script type="text/javascript">
var sprypassword1 = new Spry.Widget.ValidationPassword("sprypassword1", {minChars:6});
var spryconfirm1 = new Spry.Widget.ValidationConfirm("spryconfirm1", "passwordNew");
var sprypassword2 = new Spry.Widget.ValidationPassword("sprypassword2");
</script>