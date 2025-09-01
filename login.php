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
<title>Welcome to Experts CQnA, Login</title>
<link href="styles/default.css" rel="stylesheet" type="text/css" />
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
    <td align="center">
    <?php if(isset($_GET['loginFail'])) {?>
    <table width="600" border="0" cellpadding="0" cellspacing="0" class="ErrorMessage">
      <tr>
        <td width="300" align="center" valign="middle">Invalid User ID or Password. 
          Login with correct User ID and password</td>
      </tr>
    </table>
    <?php } ?>
    
    
    <?php if(isset($_GET['regSuccess'])) {?>
    <table width="600" border="0" cellpadding="0" cellspacing="0" class="OperationSuccessful">
      <tr>
        <td width="300" align="center" valign="middle">Congratulations! Account created successfully. Login bellow.</td>
      </tr>
    </table>
    <?php } ?></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><table width="980" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td align="center" valign="middle"><table width="280" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="261" align="center"><form ACTION="<?php echo $loginFormAction; ?>" id="Userlogin" name="Userlogin" method="POST">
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
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>
    <?php 
	///////////////////////////////
	include("dll/footer.php");
	///////////////////////////////
	?>
    
    
    </td>
  </tr>
</table>
</body>
</html>
