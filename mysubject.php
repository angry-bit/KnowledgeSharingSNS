<?php include("dll/logoutRestrictuser.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><!-- InstanceBegin template="/Templates/index.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!-- InstanceBeginEditable name="doctitle" -->
<title></title>
	<link rel="stylesheet" href="library/jqueryTreeView/jquery.treeview.css" />
	<link rel="stylesheet" href="library/jqueryTreeView/demo/screen.css" />
    <link rel="stylesheet" href="library/AskQuestionStatus/status.css">
    <link href="styles/mates.css" rel="stylesheet" type="text/css" />
	<link href="styles/buttons.css" rel="stylesheet" type="text/css" />
    
    <style>
		@import "library/LightFace/Assets/LightFace.css";
	</style>
	<link rel="stylesheet" href="library/LightFace/Assets/lightface.css" />
<!-------------------------------------------------------------------------------------------------------->

<!-------------------------------------------------------------------------------------------------------->	
	<script src="library/jqueryTreeView/lib/jquery.js" type="text/javascript"></script>
	<script src="library/jqueryTreeView/lib/jquery.cookie.js" type="text/javascript"></script>
	<script src="library/jqueryTreeView/jquery.treeview.js" type="text/javascript"></script>
    
    <script type="text/javascript" src="library/AskQuestionStatus/jquery.elastic.js"></script>
	<script type="text/javascript" src="library/AskQuestionStatus/UserAskQuestionStatus.js"></script>
	<script type="text/javascript" src="jquery/TextMoreLess.js"></script>
	<script type="text/javascript" src="jquery/SubjectSuggestedFriends.js"></script>
	<script type="text/javascript" src="jquery/itoo.js"></script>
<script type="text/javascript">
		$(function() {
			$("#tree").treeview({
				collapsed: true,
				animated: "true",
				control:"#sidetreecontrol",
				prerendered: true,
				persist: "location"
			});
		})
</script>

<!--------------------------------------------------------------------------------------->
	<script src="https://ajax.googleapis.com/ajax/libs/mootools/1.3.0/mootools.js"></script>
	<script src="library/LightFace/Source/LightFace.js"></script>
	<script src="library/LightFace/Source/LightFace.js"></script>
	<script src="library/LightFace/Source/LightFace.IFrame.js"></script>
	<script src="library/LightFace/Source/LightFace.Image.js"></script>
	<script src="library/LightFace/Source/LightFace.Request.js"></script>
	<script>
		function answerToQuestion(qid, akid, IdSubject, QuestionDifficulyValue, TopicMaxDifficultyValue)
		{	
			url = "AnswerToQuestion.php?qid=" + qid + 
				  "&akid=" + akid + 
				  "&IdSubject=" + IdSubject + 
				  "&QuestionDifficulyValue=" + QuestionDifficulyValue;
			light = new LightFace.IFrame(
			{
				height:500, 
				width:800, 
				url: url, 
				title: '<?php echo $_SESSION['MM_DisplayName']; ?>' 
			}).addButton('Close', function() { light.close(); },true).open();
		}
	</script>
<!------------------------------------------------------------------------------------------->
<!-- InstanceEndEditable -->
<link href="styles/default.css" rel="stylesheet" type="text/css" />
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
                  <td><?php 
		/////////////////To 
		//Display list of registered subjects for user 
		include("dll/UserRegisteredSubjects.php");
		////////////////
		
		?></td>
                </tr>
                <tr>
                  <td align="left" valign="top">&nbsp;<?php 
		/////////////////To 
		//Display list of registered subjects for user 
		include("dll/userSelectedSubjectChapters.php");
		////////////////
		
		?></td>
        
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
              <table width="500" border="0" cellspacing="0" cellpadding="0">
                <tr>
			    <td>
			      <?php
			/////////////////Question asking area
			include("library/AskQuestionStatus/UserAskQuestionStatus.php");
			/////////////////////////
			?>
            </td>
			    </tr>
			  <tr>
			    <td><div class="load_status_out">
                 <?php
			/////////////////Question asking area
			include("dll/MySubjectWall.php");
			/////////////////////////
			?>
                
                </div></td>
			    </tr>
			  </table>
			
			<!-- InstanceEndEditable --></td>
                </tr>
              </table></td>
              <td align="left" valign="top"><table width="280" border="0" cellspacing="0" cellpadding="0" id="rightColumn">
                <tr>
                  <td align="left" valign="top"><!-- InstanceBeginEditable name="RightColumn" -->
                    <table width="250" border="0" align="right" cellpadding="0" cellspacing="0" class="rightColumn">
                       <tr>
                        <td><?php
						/////////////////////////////////
						include("dll/profilePicture.php");
						////////////////////////////////						
						?>&nbsp;</td>
                      </tr>
                       <tr>
                        <td>
                                               
                        </td>
                      </tr>
                       <tr>
                        <td><?php 
						////////////////////////
						include("dll/UserReputationInSubject.php");
						////////////////////////
						?></td>
                      </tr>
                       <tr>
                        <td>&nbsp;</td>
                      </tr>
                       <tr>
                        <td><?php
						///////////////////
						//include("dll/SuggestedSubjectMates.php");
						////////////////////////////
						?></td>
                      </tr>
                       <tr>
                        <td><?php 
						////////////////////////
						//include("dll/MySubjectMates.php");
						////////////////////////
						?></td>
                      </tr>
                       <tr>
                        <td>&nbsp;</td>
                      </tr>
                      <tr>
                        <td>&nbsp; </td>
                      </tr>
                      <tr>
                        <td>&nbsp;</td>
                      </tr>
                    </table>
                  <!-- InstanceEndEditable --></td>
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