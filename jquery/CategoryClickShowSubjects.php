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

//if(isset($_GET['IdCategory']))
//{
	$IdCategory = $_GET['IdCategory'];
	mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rSubjects = "SELECT * FROM subjects where IdCategory = '$IdCategory'";
$rSubjects = mysql_query($query_rSubjects, $CqnaConnection) or die(mysql_error());
$row_rSubjects = mysql_fetch_assoc($rSubjects);
$totalRows_rSubjects = mysql_num_rows($rSubjects);


	?>
<script type="text/javascript" src="jquery.js"></script>
<script type="text/javascript" src="TextMoreLess.js"></script>
<link href="../styles/default.css" rel="stylesheet" type="text/css" />

<table width="500" border="0" cellpadding="0" cellspacing="0" class="leftPaddingNCategory">
      <?php do { ?>
      <?php
	  
	  // To find that whether the user is register for a subject or not?
		$userId = $_SESSION['MM_UserId'];
		$IdSubject = $row_rSubjects['IdSubject'];
		  
		$query_rSubjectForUser = "SELECT * FROM user_subjects where userId = '$userId' and IdSubject = '$IdSubject'";
		$rSubjectForUser = mysql_query($query_rSubjectForUser, $CqnaConnection) or die(mysql_error());
		$row_rSubjectForUser = mysql_fetch_assoc($rSubjectForUser);
		$totalRows_rSubjectForUser = mysql_num_rows($rSubjectForUser);
		//mysql_free_result($rSubjectForUser);	
	   ?> 
        <tr>
          <td><?php if ($totalRows_rSubjects > 0) { // Show if recordset not empty ?>
      <table width="100%" border="0" cellpadding="0" cellspacing="0" id="subjectsInCategory" >
        <tr>
          <th width="403" align="left">
		  
		  <?php echo $row_rSubjects['SubjectName']; ?>
          </th>
          <th width="97">
          <?php if($totalRows_rSubjectForUser == 0) { ?>
              <div class="userSubjectRegister" id="<?php echo $row_rSubjects['IdSubject']; ?>">
                <a href="#" class="uibutton icon add large">Register</a>
              </div>
          <?php } ?>
          <?php if($totalRows_rSubjectForUser == 1) { ?>
              <div id="<?php echo $row_rSubjects['IdSubject']; ?>">
                <span class=" uibutton userSubjectRegistered">Registered</span>
              </div>
          <?php } ?>
           
           
          </th>
          </tr>
        <tr>
          <td align="justify" valign="top">
		 
          <div class="more" > 
		  <?php echo nl2br($row_rSubjects['SubjectDescription']); ?> 
          </div>
          
          </td>
          <td align="left" valign="top"><table width="72%" border="0" cellspacing="0" cellpadding="1">
            <tr>
              <td height="42" align="center" valign="top"><a href="#"></a>
                
                <a href="javascript:;" 
              	onclick="SubStatistics(<?php echo $row_rSubjects['IdSubject']; ?>)">
                  <img src="images/statistics/Distribution of Question and answering reveived.png" alt="" width="30" height="30" align="right" />
                  </a>
              </td>
              </tr>
            </table></td>
         
          
          </tr>
      </table>
      <?php } // Show if recordset not empty ?></td>
        </tr>
        <?php } while ($row_rSubjects = mysql_fetch_assoc($rSubjects)); ?>
    </table>
    
<?php if ($totalRows_rSubjects == 0 && isset($_GET['IdCategory'])) { // Show if recordset empty ?>
      <table width="100%" border="0" cellspacing="0" cellpadding="0" id="subjectsInCategory" class="leftPaddingNCategory">
        <tr>
          <th>&nbsp;</th>
        </tr>
        <tr>
          <td align="left" valign="top"><p>No subjects found in this category. </p></td>
        </tr>
      </table>
      <?php } // Show if recordset empty ?>
      
      
      
      <?php if (!isset($_GET['IdCategory'])) { // Show if recordset empty ?>
      <table width="100%" border="0" cellspacing="0" cellpadding="0" id="subjectsInCategory" class="leftPaddingNCategory">
        <tr>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td align="left" valign="top"><p>Select a category to show subjects. </p></td>
        </tr>
      </table>
      <?php } // Show if recordset empty ?>
      
      
    <?php
    mysql_free_result($rSubjects);
    ?>
<?php // } /*End if if else statement */ ?>	