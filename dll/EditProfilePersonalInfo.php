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
  $editFormAction .= "?basic&s";
}

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) {
  $updateSQL = sprintf("UPDATE `user` SET firstName=%s, middleName=%s, lastName=%s, email=%s, dateOfBirth=%s, sex=%s WHERE userId=%s",
                       GetSQLValueString($_POST['firstName'], "text"),
                       GetSQLValueString($_POST['middleName'], "text"),
                       GetSQLValueString($_POST['lastName'], "text"),
                       GetSQLValueString($_POST['email'], "text"),
                       GetSQLValueString($_POST['dateOfBirth'], "text"),
                       GetSQLValueString($_POST['sex'], "int"),
                       GetSQLValueString($_POST['userId'], "int"));
  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  $Result1 = mysql_query($updateSQL, $CqnaConnection) or die(mysql_error());

  $updateGoTo = "editprofile.php?basic&s";
/*  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }*/
  header(sprintf("Location: %s", $updateGoTo));
  ob_end_flush();
}

mysql_select_db($database_CqnaConnection, $CqnaConnection);

$userId = $_SESSION['MM_UserId'];

$query_rBasicInfo = "SELECT * FROM `user` WHERE userId='$userId'";
$rBasicInfo = mysql_query($query_rBasicInfo, $CqnaConnection) or die(mysql_error());
$row_rBasicInfo = mysql_fetch_assoc($rBasicInfo);
$totalRows_rBasicInfo = mysql_num_rows($rBasicInfo);
?>

<script src="SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
<link href="SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css">


<link href="../styles/default.css" rel="stylesheet" type="text/css">

<form method="post" name="form1" action="<?php echo $editFormAction; ?>">
  	    <table width="480" align="center" id="editProfile">
  	      <tr valign="baseline">
  	        <th colspan="3" align="left" nowrap><?php echo ucwords($row_rBasicInfo['firstName']) . " " . ucwords($row_rBasicInfo['lastName']);  ?> &gt; Edit Basic Information</th>
          </tr>
  	      <tr valign="baseline">
  	        <td colspan="3" align="center" nowrap>&nbsp;</td>
          </tr>
  	      <tr valign="baseline">
  	        <td width="88" align="right" nowrap>First Name:</td>
  	        <td colspan="2"><span id="sprytextfield2">
  	          <input type="text" name="firstName" value="<?php echo htmlentities($row_rBasicInfo['firstName'], ENT_COMPAT, ''); ?>" size="32">
            <span class="textfieldRequiredMsg">First name is required.</span></span></td>
          </tr>
  	      <tr valign="baseline">
  	        <td nowrap align="right">Middle Name:</td>
  	        <td colspan="2"><input type="text" name="middleName" value="<?php echo htmlentities($row_rBasicInfo['middleName'], ENT_COMPAT, ''); ?>" size="32"></td>
          </tr>
  	      <tr valign="baseline">
  	        <td nowrap align="right">Last Name:</td>
  	        <td colspan="2"><span id="sprytextfield3">
  	          <input type="text" name="lastName" value="<?php echo htmlentities($row_rBasicInfo['lastName'], ENT_COMPAT, ''); ?>" size="32">
            <span class="textfieldRequiredMsg">Last name is required.</span></span></td>
          </tr>
  	      <tr valign="baseline">
  	        <td nowrap align="right">Email:</td>
  	        <td colspan="2"><span id="sprytextfield4">
            <input type="text" name="email" value="<?php echo htmlentities($row_rBasicInfo['email'], ENT_COMPAT, ''); ?>" size="32">
            <span class="textfieldRequiredMsg">Enter Email address.</span><span class="textfieldInvalidFormatMsg">Invalid eamil address.</span></span></td>
          </tr>
  	      <tr valign="baseline">
  	        <td nowrap align="right">Date of Birth:</td>
  	        <td colspan="2"><span id="sprytextfield1">
  	          <input type="text" name="dateOfBirth" value="<?php echo htmlentities($row_rBasicInfo['dateOfBirth'], ENT_COMPAT, ''); ?>" size="32" id="dob">
            <span class="textfieldRequiredMsg">Enter Date of Birth.</span><span class="textfieldInvalidFormatMsg">Invalid Date of Birth.</span></span></td>
          </tr>
  	      <tr valign="baseline">
  	        <td align="right" nowrap>Gender:</td>
  	        <td colspan="2"><label for="sex"></label>
  	          <select name="sex" id="sex">
  	            <option value="0" <?php if (!(strcmp(0, $row_rBasicInfo['sex']))) {echo "selected=\"selected\"";} ?>>Female </option>
  	            <option value="1" <?php if (!(strcmp(1, $row_rBasicInfo['sex']))) {echo "selected=\"selected\"";} ?>>Male</option>
            </select></td>
          </tr>
  	      <tr valign="baseline">
  	        <td align="right" nowrap>&nbsp;</td>
  	        <td width="53"><input type="submit" value="Save"></td>
  	        <td width="323"><?php
                if(isset($_GET['s']))
                {
                    echo "<span> Your changes have been saved successfully.</span>";
                }
                ?></td>
          </tr>
  	      <tr valign="baseline">
  	        <td colspan="3" align="center" nowrap>&nbsp;</td>
          </tr>
        </table>
<input type="hidden" name="MM_update" value="form1">
  	    <input type="hidden" name="userId" value="<?php echo $row_rBasicInfo['userId']; ?>">
</form>


<script type="text/javascript">
var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1", "date", {format:"yyyy/mm/dd"});
var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2");
var sprytextfield3 = new Spry.Widget.ValidationTextField("sprytextfield3");
var sprytextfield4 = new Spry.Widget.ValidationTextField("sprytextfield4", "email");
</script>
<?php
	mysql_free_result($rBasicInfo);
?>