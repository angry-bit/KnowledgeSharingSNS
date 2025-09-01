<?php include("adminaLogOut.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><!-- InstanceBegin template="/Templates/index.admin.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!-- InstanceBeginEditable name="doctitle" -->
<title></title>
<link rel="stylesheet" href="../library/LightFace/Assets/lightface.css" />
<!--------------------------------------------------------------------------------------->
	<script src="https://ajax.googleapis.com/ajax/libs/mootools/1.3.0/mootools.js"></script>
	<script src="../library/LightFace/Source/LightFace.js"></script>
	<script src="../library/LightFace/Source/LightFace.js"></script>
	<script src="../library/LightFace/Source/LightFace.IFrame.js"></script>
	<script src="../library/LightFace/Source/LightFace.Image.js"></script>
	<script src="../library/LightFace/Source/LightFace.Request.js"></script>
	<script>
		function DistributionofQnA()
		{	
			url = "DistributionofQ_NO_ARecieved.php";
			light = new LightFace.IFrame(
			{
				height:500, 
				width:800, 
				url: url, 
				title: 'Distribution of questions and number of answers received' 
			}).addButton('Close', function() { light.close(); },true).open();
		}
	</script>
<!------------------------------------------------------------------------------------------->

<!-- InstanceEndEditable -->
<link href="../styles/default.css" rel="stylesheet" type="text/css" />
<!-- InstanceBeginEditable name="head" -->
<!-- InstanceEndEditable -->
</head>

<body>
<table id="SimpleHeader" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table width="980" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
          <td><!-- InstanceBeginEditable name="HeaderTopNavigation" -->
		  <?php
          /////////////////////////////////
          include("../dll/adminHeader.php");
		  /////////////////////////////////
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
        <td align="left" valign="top"><table width="980" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td align="left" valign="top"><!-- InstanceBeginEditable name="MainContentArea" -->
              <table id="content-box" width="980" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td align="left" valign="top"><table width="497" border="0" align="center" cellpadding="5" class="NavIcons">
                    <tr>
                      <td width="100" align="center" valign="middle"><table width="100" border="0" align="center" cellpadding="0" cellspacing="0" class="icon">
                        <tr>
                          <td align="center" id="navigation" valign="middle"><a href="category_mgt.php"><img src="../styles/icons/header/icon-48-category.png" alt="Category Management" width="48" height="48" border="0" />Category</a></td>
                        </tr>
                      </table></td>
                      <td width="100" align="center" valign="middle"><table width="100" border="0" align="center" cellpadding="0" cellspacing="0" class="icon">
                        <tr>
                          <td align="center" id="navigation" valign="middle">
                          <a
                           href="javascript:;" 
                           onclick="DistributionofQnA();">
                           <img src="../images/statistics/DistributionofQuestionandanswerinOvertime.png" width="48" height="48" /><br />
                            Dist of Q&amp;A
                          </a></td>
                        </tr>
                      </table></td>
                      <td width="100" align="center" valign="middle"><table width="100" border="0" align="center" cellpadding="0" cellspacing="0" class="icon">
                        <tr>
                          <td align="center" id="navigation" valign="middle"><a
                           href='other_statistics.php'" ><img src="../images/statistics/Distribution of Question and answering over time.png" width="48" height="48" /><br />QB and BA</a></td>
                        </tr>
                      </table></td>
                      <td width="72" align="center" valign="middle"><table width="100" border="0" cellspacing="0" cellpadding="0">
                        <tr>
                          <td><table width="100" border="0" align="center" cellpadding="0" cellspacing="0" class="icon">
                            <tr>
                              <td align="center" id="navigation" valign="middle"><a
                           href="QnAStatisticsInSubjects.php" ><img src="../images/statistics/Distribution of Question and answering over time.png" alt="" width="48" height="48" /><br />
                                Q&amp;A State</a></td>
                            </tr>
                          </table></td>
                        </tr>
                      </table></td>
                      <td width="73" align="center" valign="middle"><table width="100" border="0" align="center" cellpadding="0" cellspacing="0" class="icon">
                        <tr>
                          <td align="center" id="navigation" valign="middle"><a
                           href="SNA.php" ><img src="../images/statistics/sna.png" alt="" width="48" height="48" border="0" /><br />
                            SN Analysis</a></td>
                        </tr>
                      </table></td>
                    </tr>
                  </table></td>
                </tr>
              </table>
            <!-- InstanceEndEditable --></td>
            </tr>
        </table></td>
        </tr>
      <tr>
        <td><!-- InstanceBeginEditable name="Footer" -->
        <?php
		////////////////////////////////////////
		include("../dll/adminFooter.php");
		////////////////////////////////////////
		 ?>
        
        <!-- InstanceEndEditable --></td>
      </tr>
    </table></td>
  </tr>
</table>
</body>
<!-- InstanceEnd --></html>