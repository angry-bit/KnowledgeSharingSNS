<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<style type="text/css">
#topMenu a {
	text-decoration: none;
	color: #666;
	padding-top: 8px;
	padding-right: 4px;
	padding-left: 4px;
	margin-left: 5px;
	margin-top: 5px;
	padding-bottom: 4px;
	font-weight: bold;
	font-size: 12px;
}
#topMenu tr td a:hover {
	text-decoration: underline;
	color: #000;
}
</style>
</head>

<body>
<table width="980" border="0" cellspacing="0" cellpadding="0" id="topMenu" height="30">
  <tr>
    <td width="709" height="19" align="left" valign="middle">
    
    <a href="home.php">Home</a>
    <a href="mates_request.php">Mates Requests</a><a href="subject_reg.php">Register for subject</a>
    </td>
    <td width="194" align="right" valign="middle"><a href="profile.php?id=<?php echo $_SESSION['MM_UserId']; ?>"><?php echo ucwords($_SESSION['MM_DisplayName']); ?></a></td>
    <td width="77" align="right" valign="middle"><a href="<?php echo $logoutAction ?>">Log out</a></td>
  </tr>
</table>
</body>
</html>