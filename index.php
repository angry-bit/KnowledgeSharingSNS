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

// *** Redirect if username exists
$MM_flag="MM_insert";
if (isset($_POST[$MM_flag])) {
  $MM_dupKeyRedirect="index.php?userNameExist";
  $loginUsername = $_POST['name'];
  $LoginRS__query = sprintf("SELECT name FROM `user` WHERE name=%s", GetSQLValueString($loginUsername, "text"));
  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  $LoginRS=mysql_query($LoginRS__query, $CqnaConnection) or die(mysql_error());
  $loginFoundUser = mysql_num_rows($LoginRS);

  //if there is a row in the database, the username was found - can not add the requested username
  if($loginFoundUser){
    $MM_qsChar = "?";
    //append the username to the redirect page
    if (substr_count($MM_dupKeyRedirect,"?") >=1) $MM_qsChar = "&";
    $MM_dupKeyRedirect = $MM_dupKeyRedirect . $MM_qsChar ."requsername=".$loginUsername;
    header ("Location: $MM_dupKeyRedirect");
    exit;
  }
}

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

$dob = trim($_POST['year'] . "/" . $_POST['month'] . "/" . $_POST['day']);

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
  $insertSQL = sprintf("INSERT INTO `user` (name, firstName, lastName, password, email, dateOfBirth, sex) VALUES (%s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['name'], "text"),
                       GetSQLValueString($_POST['firstName'], "text"),
                       GetSQLValueString($_POST['lastName'], "text"),
                       GetSQLValueString($_POST['password'], "text"),
                       GetSQLValueString($_POST['email'], "text"),
                       GetSQLValueString($dob, "date"),
                       GetSQLValueString($_POST['sex'], "int"));
  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  $Result1 = mysql_query($insertSQL, $CqnaConnection) or die(mysql_error());
	
  if($Result1 == 1)
  {
	if(!file_exists("users/" . $_POST['name']))
	{ 
		mkdir("users/" . $_POST['name']);
	}
  }

  $insertGoTo = "login.php?regSuccess";
 /* if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }*/
  header(sprintf("Location: %s", $insertGoTo));
}

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rUserLogin = "SELECT * FROM `user`";
$rUserLogin = mysql_query($query_rUserLogin, $CqnaConnection) or die(mysql_error());
$row_rUserLogin = mysql_fetch_assoc($rUserLogin);
$totalRows_rUserLogin = mysql_num_rows($rUserLogin);
?>
<?php
// *** Validate request to login to this site.
if (!isset($_SESSION)) {
  session_start();
}

$loginFormAction = $_SERVER['PHP_SELF'];
if (isset($_GET['accesscheck'])) {
  $_SESSION['PrevUrl'] = $_GET['accesscheck'];
}

if (isset($_POST['userName'])) {
  $loginUsername=$_POST['userName'];
  $password=$_POST['password'];
  $MM_fldUserAuthorization = "userLevel";
  $MM_redirectLoginSuccess = "home.php";
  $MM_redirectLoginFailed = "login.php?loginFail";
  $MM_redirecttoReferrer = false;
  mysql_select_db($database_CqnaConnection, $CqnaConnection);
  	
  $LoginRS__query=sprintf("SELECT userId, name, firstName, lastName, password, userLevel FROM `user` WHERE name=%s AND password=%s",
  GetSQLValueString($loginUsername, "text"), GetSQLValueString($password, "text")); 
   
  $LoginRS = mysql_query($LoginRS__query, $CqnaConnection) or die(mysql_error());
  $row_LoginRS = mysql_fetch_assoc($LoginRS);
  $loginFoundUser = mysql_num_rows($LoginRS);
  if ($loginFoundUser) {
    
    $loginStrGroup  = mysql_result($LoginRS,0,'userLevel');
    
	if (PHP_VERSION >= 5.1) {session_regenerate_id(true);} else {session_regenerate_id();}
    //declare two session variables and assign them
    $_SESSION['MM_Username'] = $loginUsername;
    $_SESSION['MM_UserGroup'] = $loginStrGroup;	      
	  $_SESSION['MM_UserId'] = $row_LoginRS['userId'];
	
	  $firstName = ucwords($row_LoginRS['firstName']);
	  $lastName = ucwords($row_LoginRS['lastName']);
	
	  $_SESSION['MM_DisplayName'] = $firstName . " " . $lastName;
      
	  //Session Variable, storing maximum level of user experties
	  //$_SESSION['MaxLevelofExperties'] = 5;	
	
	
	if (isset($_SESSION['PrevUrl']) && false) {
      $MM_redirectLoginSuccess = $_SESSION['PrevUrl'];	
    }
    header("Location: " . $MM_redirectLoginSuccess );
  }
  else {
    header("Location: ". $MM_redirectLoginFailed );
  }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Welcome to Experts CQnA, Login or create new account</title>
<link href="styles/default.css" rel="stylesheet" type="text/css" />
<script src="SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
<script src="SpryAssets/SpryValidationPassword.js" type="text/javascript"></script>
<script src="SpryAssets/SpryValidationConfirm.js" type="text/javascript"></script>
<script src="SpryAssets/SpryValidationSelect.js" type="text/javascript"></script>
<link href="SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css" />
<link href="SpryAssets/SpryValidationPassword.css" rel="stylesheet" type="text/css" />
<link href="SpryAssets/SpryValidationConfirm.css" rel="stylesheet" type="text/css" />
<link href="SpryAssets/SpryValidationSelect.css" rel="stylesheet" type="text/css" />
</head>

<body>
<table width="100%" border="0" cellpadding="0" cellspacing="0" class="LoginHeader" id="LoginHeader">
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
<table width="980" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td align="left" valign="middle">
    
    <?php if(isset($_GET['userNameExist'])) {?>
    <table width="600" border="0" cellpadding="0" cellspacing="0" class="ErrorMessage">
      <tr>
        <td width="300" align="center" valign="middle">This ID is not avaliable. Try another one.</td>
      </tr>
    </table>
    <?php } ?>
    
    
    </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><table width="980" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td><table width="680" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td align="left" valign="top"><form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
                <table width="700" align="left">
                  <tr valign="baseline">
                    <td colspan="4" align="right" nowrap="nowrap">&nbsp;</td>
                    </tr>
                  <tr valign="baseline">
                    <td width="116" align="right" nowrap="nowrap">User ID:</td>
                    <td colspan="3">
                    
                    <span id="sprytextfield1">
                    <input type="text" name="name" value="" size="32" id="UserName" />
                    <span class="textfieldRequiredMsg">Login name is required.</span></span>
                    
                    <br/><input id="CheckUserNameBtn"  type="button" value="Check" /><span id="IsExistUserName"></span>
                    
                    </td>
                  </tr>
                  <tr valign="baseline">
                    <td nowrap="nowrap" align="right">First Name:</td>
                    <td colspan="3"><span id="sprytextfield2">
                      <input type="text" name="firstName" value="" size="32" />
                      <span class="textfieldRequiredMsg">Enter you First Name.</span></span></td>
                  </tr>
                  <tr valign="baseline">
                    <td nowrap="nowrap" align="right">Last Name:</td>
                    <td colspan="3"><span id="sprytextfield3">
                      <input type="text" name="lastName" value="" size="32" />
                      <span class="textfieldRequiredMsg">Enter you Last Name.</span></span></td>
                  </tr>
                  <tr valign="baseline">
                    <td align="right" nowrap="nowrap">Password:</td>
                    <td colspan="3"><span id="sprypassword1">
                    <input name="password" type="password" id="password" value="" size="32" />
                    <span class="passwordRequiredMsg">Enter password between 6 and 32 characters.</span><span class="passwordMinCharsMsg">Password length must not be less then 6 characters.</span><span class="passwordMaxCharsMsg">Exceeded maximum number of characters.</span></span></td>
                  </tr>
                  <tr valign="baseline">
                    <td align="right" nowrap="nowrap">Re-type Password:</td>
                    <td colspan="3"><span id="spryconfirm1">
                    <label for="password15"></label>
                    <input name="password1" type="password" id="password15" size="32" />
                    <span class="confirmInvalidMsg">Password don't match.</span><span class="confirmRequiredMsg">Re-types password.</span></span></td>
                  </tr>
                  <tr valign="baseline">
                    <td nowrap="nowrap" align="right">Email:</td>
                    <td colspan="3"><span id="sprytextfield4">
                    <input type="text" name="email" value="" size="32" />
                    <span class="textfieldInvalidFormatMsg">Invalid email addresst.</span><span class="textfieldRequiredMsg">Enter email address.</span></span></td>
                  </tr>
                  <tr valign="baseline">
                    <td nowrap="nowrap" align="right">Birthday:</td>
                    <td width="78" align="left" valign="top"><span id="spryselect1">
                      <label for="month"></label>
                      <select name="month" id="month">
                    <option value="-1">Month:</option>
                              <option value="01">Jan</option>
                              <option value="02">Feb</option>
                              <option value="03">Mar</option>
                              <option value="04">Apr</option>
                              <option value="05">May</option>
                              <option value="06">Jun</option>
                              <option value="07">Jul</option>
                              <option value="08">Aug</option>
                              <option value="09">Sep</option>
                              <option value="10">Oct</option>
                              <option value="11">Nov</option>
                              <option value="12">Dec</option>
                      </select>
                      <span class="selectInvalidMsg"></span><span class="selectRequiredMsg"></span></span></td>
                    <td width="59" align="left" valign="top"><span id="spryselect3">
                      <label for="day"></label>
                      <select name="day" id="day">
                        <option value="-1">Day</option>
                        <?php 
								for ($i=31; $i>=1;$i--)
								{
									echo "<option value=" . $i . ">" . $i . "</option>";
								}
							?>
                      </select>
                      <span class="selectInvalidMsg"></span><span class="selectRequiredMsg"></span></span></td>
                    <td width="427" align="left" valign="top"><span id="spryselect2">
                      <label for="year"></label>
                      <select name="year" id="year">
                       <option value="-1">Year</option>
					   <?php 
						for ($i=2012; $i>=1900;$i--)
						{
							echo "<option value=" . $i . ">" . $i . "</option>";
						}
					
					?>
                      </select>
                      <span class="selectInvalidMsg"></span><span class="selectRequiredMsg"></span></span></td>
                    </tr>
                  <tr valign="baseline">
                    <td nowrap="nowrap" align="right">Gender:</td>
                    <td colspan="3"><span id="spryselect4">
                      <select name="sex">
                      <option value="-1">Select Gender</option>
                        <option value="0" <?php if (!(strcmp(0, ""))) {echo "SELECTED";} ?>>Female</option>
                        <option value="1" <?php if (!(strcmp(1, ""))) {echo "SELECTED";} ?>>Male</option>
                      </select>
                      <span class="selectInvalidMsg"></span><span class="selectRequiredMsg">Please select an item.</span></span></td>
                  </tr>
                  <tr valign="baseline">
                    <td nowrap="nowrap" align="right"><input type="hidden" name="MM_insert" value="form1" /></td>
                    <td colspan="3"><input type="submit" value="Sing Up" /></td>
                  </tr>
                </table>
              </form></td>
          </tr>
        </table></td>
        <td align="left" valign="top"><table width="280" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="261"><form ACTION="<?php echo $loginFormAction; ?>" id="Userlogin" name="Userlogin" method="POST">
              <table width="250" border="0" cellspacing="0" cellpadding="2">
                <tr>
                  <td width="75" align="right" valign="top">User ID:</td>
                  <td width="236" align="left" valign="top"><label for="userName"></label>
                    <input type="text" name="userName" id="userName" /></td>
                </tr>
                <tr>
                  <td align="right" valign="top">Password:</td>
                  <td align="left" valign="top"><input type="password" name="password" id="password" /></td>
                </tr>
                <tr>
                  <td align="right" valign="top">&nbsp;</td>
                  <td align="left" valign="top"><input type="submit" name="Submit" id="Submit" value="Log In" /></td>
                </tr>
              </table>
            </form></td>
          </tr>
        </table></td>
        </tr>
    </table></td>
  </tr>
  <tr>
    <td><?php 
	///////////////////////////////
	include("dll/footer.php");
	///////////////////////////////
	?></td>
  </tr>
</table>
<script type="text/javascript" src="jquery/jquery.js"></script>
<script type="text/javascript" src="jquery/IsExist_UserName_email.js"></script>

<script type="text/javascript">
var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2", "none", {hint:"Enter first name", validateOn:["blur"]});
var sprytextfield3 = new Spry.Widget.ValidationTextField("sprytextfield3", "none", {hint:"Enter your Last Name", validateOn:["blur"]});
var sprypassword1 = new Spry.Widget.ValidationPassword("sprypassword1", {minChars:6, maxChars:32, validateOn:["blur"]});
var spryconfirm1 = new Spry.Widget.ValidationConfirm("spryconfirm1", "password", {validateOn:["blur"]});
var sprytextfield4 = new Spry.Widget.ValidationTextField("sprytextfield4", "email", {hint:"Enter your email address", validateOn:["blur"]});
var spryselect1 = new Spry.Widget.ValidationSelect("spryselect1", {invalidValue:"-1"});
var spryselect3 = new Spry.Widget.ValidationSelect("spryselect3", {invalidValue:"-1"});
var spryselect2 = new Spry.Widget.ValidationSelect("spryselect2", {validateOn:["change"], invalidValue:"-1"});
var spryselect4 = new Spry.Widget.ValidationSelect("spryselect4", {invalidValue:"-1", validateOn:["change"]});
var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1", "none", {validateOn:["blur"]});
</script>
</body>
</html>
<?php
mysql_free_result($rUserLogin);
?>
