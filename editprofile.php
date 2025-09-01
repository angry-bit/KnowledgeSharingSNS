<?php include("dll/logoutRestrictuser.php"); 
ob_start();

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><!-- InstanceBegin template="/Templates/index.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!-- InstanceBeginEditable name="doctitle" -->
<title></title>
<!-- InstanceEndEditable -->
<link href="styles/default.css" rel="stylesheet" type="text/css" />
<!-- InstanceBeginEditable name="head" -->
<link href="styles/buttons.css" rel="stylesheet" type="text/css" />
<!-- InstanceEndEditable -->
</head>

<body>
<table id="SimpleHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table width="980" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
          <td><!-- InstanceBeginEditable name="HeaderTopNavigation" -->
            <?php
		  /////////////////////////
		  include("dll/header.php");
		  ///////////////////////// 
		   ?>
          <!-- InstanceEndEditable --></td>
        </tr>
    </table></td>
  </tr>
</table>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table width="980" border="0" align="center" cellpadding="0" cellspacing="0">
      <tr>
        <td width="157" align="left" valign="top"><table width="200" border="0" cellspacing="0" cellpadding="0" id="leftColumn">
          <tr>
            <td align="left" valign="top"><!-- InstanceBeginEditable name="LeftColumn" -->
              <table width="200" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td>
                  <?php
				  /////////////////////////////////////
				  include("dll/EditProfileLeftMenu.php");				
				  /////////////////////////////////////
				  
				  ?>
                  &nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                </tr>
              </table>
            <!-- InstanceEndEditable --></td>
            </tr>
          </table></td>
        <td align="left" valign="top"><table width="780" border="0" cellspacing="0" cellpadding="0" id = "MainContaint">
          <tr>
              <td align="left" valign="top"><table width="500" border="0" cellspacing="0" cellpadding="0" id="contentArea">
                <tr>
                  <td align="left" valign="top"><!-- InstanceBeginEditable name="MainContentArea" -->
                    <table width="480" border="0" cellspacing="0" cellpadding="0" id="profileContentArea" >
                      <tr>
                        <td>
                        <?php 
						if(isset($_GET['basic']))
						{
							//////////////////////////////////////////////////////////
							include("dll/EditProfilePersonalInfo.php");
							//////////////////////////////////////////////////////////
						}
						?>
                        
                        <?php 
						if(isset($_GET['cpw']))
						{
							//////////////////////////////////////////////////////////
							include("dll/EditProfileChangePassword.php");
							//////////////////////////////////////////////////////////
						}
						?>
                        
                        
                        <?php 
						if(isset($_GET['cpic']))
						{
							//////////////////////////////////////////////////////////
							include("dll/EditProfilePicture.php");
							//////////////////////////////////////////////////////////
						}
						?>
                        &nbsp;</td>
                      </tr>
                    </table>
                  <!-- InstanceEndEditable --></td>
                </tr>
              </table></td>
              <td align="left" valign="top"><table width="280" border="0" cellspacing="0" cellpadding="0" id="rightColumn">
                <tr>
                  <td align="left" valign="top"><!-- InstanceBeginEditable name="RightColumn" --><!-- InstanceEndEditable --></td>
                </tr>
              </table></td>
            </tr>
        </table></td>
        </tr>
      <tr>
        <td colspan="2"><!-- InstanceBeginEditable name="Footer" -->
          <?php 
		/////////////////
		include("dll/footer.php");
		////////////////
		?>
        <!-- InstanceEndEditable --></td>
      </tr>
    </table></td>
  </tr>
</table>
</body>
<!-- InstanceEnd --></html>