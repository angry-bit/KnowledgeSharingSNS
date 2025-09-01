<?php require_once('../Connections/CqnaConnection.php'); ?>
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

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rTotalBoosts = "SELECT * FROM question_boosts";
$rTotalBoosts = mysql_query($query_rTotalBoosts, $CqnaConnection) or die(mysql_error());
$row_rTotalBoosts = mysql_fetch_assoc($rTotalBoosts);
$totalRows_rTotalBoosts = mysql_num_rows($rTotalBoosts);

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rTotAnsSupports = "SELECT * FROM answer_support";
$rTotAnsSupports = mysql_query($query_rTotAnsSupports, $CqnaConnection) or die(mysql_error());
$row_rTotAnsSupports = mysql_fetch_assoc($rTotAnsSupports);
$totalRows_rTotAnsSupports = mysql_num_rows($rTotAnsSupports);

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rAnswer = "SELECT Answer, Source FROM answers";
$rAnswer = mysql_query($query_rAnswer, $CqnaConnection) or die(mysql_error());
$row_rAnswer = mysql_fetch_assoc($rAnswer);
$totalRows_rAnswer = mysql_num_rows($rAnswer);

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rTotalQuestionSupported = "select answers.IdAnswer, answer_support.IdAnswer from answers, answer_support where answers.IdAnswer=answer_support.IdAnswer
GROUP by answers.IdAnswer";
$rTotalQuestionSupported = mysql_query($query_rTotalQuestionSupported, $CqnaConnection) or die(mysql_error());
$row_rTotalQuestionSupported = mysql_fetch_assoc($rTotalQuestionSupported);
$totalRows_rTotalQuestionSupported = mysql_num_rows($rTotalQuestionSupported);

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rQBState = "SELECT questions.IdQuestion, IdQb FROM `cqna`.`questions`, 	question_boosts where questions.IdQuestion=question_boosts.IdQuestion
GROUP by questions.IdQuestion";
$rQBState = mysql_query($query_rQBState, $CqnaConnection) or die(mysql_error());
$row_rQBState = mysql_fetch_assoc($rQBState);
$totalRows_rQBState = mysql_num_rows($rQBState);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><!-- InstanceBegin template="/Templates/index.admin.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!-- InstanceBeginEditable name="doctitle" -->
<title></title>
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
              <table width="980" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td><table width="980" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                      <td><strong>Question Boosts Statistics</strong></td>
                    </tr>
                    <tr>
                      <td>Total Questions Boosted = <?php echo $totalRows_rQBState ?></td>
                    </tr>
                    <tr>
                      <td>Total Boosts = <?php echo $totalRows_rTotalBoosts ?></td>
                    </tr>
                  </table></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td><table width="980" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                      <td><strong>Answer Support Statistics</strong></td>
                    </tr>
                    <tr>
                      <td>Number of Answers Supported = <?php echo $totalRows_rTotalQuestionSupported ?></td>
                    </tr>
                    <tr>
                      <td>Total Answer Supports = <?php echo $totalRows_rTotAnsSupports ?></td>
                    </tr>
                  </table></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td><table width="980" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                      <td><strong>Question Analysis</strong></td>
                    </tr>
                    <tr>
                      <td><?php 
						  		$totalWords = 0; do 
								{ 	
									$totalWords = $totalWords + str_word_count($row_rAnswer['Answer']); 
									$arrWords[] .= str_word_count($row_rAnswer['Answer']);
							 	} 
								while($row_rAnswer = mysql_fetch_assoc($rAnswer)); 
								//echo $totalWords . "<br/>";
								$averageWorks = $totalWords/($totalRows_rAnswer);
								echo "Average words In answer = " . $averageWorks . "<br/>" ;	
								//print_r($arrWords);	
								 rsort($arrWords);
								 $middel = $totalRows_rAnswer/2;
								 $medinAnswer = $arrWords[$middel-1];
								 echo "Median answer length in words = " . $medinAnswer;
								
						?></td>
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
<?php
mysql_free_result($rTotalBoosts);

mysql_free_result($rTotAnsSupports);

mysql_free_result($rAnswer);

mysql_free_result($rTotalQuestionSupported);

mysql_free_result($rQBState);
?>
