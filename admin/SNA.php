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

$deleteSQL = sprintf("DELETE FROM sna");
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$Result1 = mysql_query($deleteSQL, $CqnaConnection) or die(mysql_error());
  
  
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rsMates = "SELECT * FROM subject_mates";
$rsMates = mysql_query($query_rsMates, $CqnaConnection) or die(mysql_error());
$row_rsMates = mysql_fetch_assoc($rsMates);
$totalRows_rsMates = mysql_num_rows($rsMates);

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
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;
                    <table border="1" cellpadding="0" cellspacing="0">
                      <tr>
                        <td width="38" align="center">S.No</td>
                        <td width="66">User Id</td>
                        <td width="85">User IdMate</td>
                        <td width="126" align="center">Answer(S-T)</td>
                        <td width="92" align="center">AnsSup(S-T)</td>
                        <td width="93" align="center" bgcolor="#CCCCCC">TIW(S-T)</td>
                        <td width="145" align="center">Answer (T-S)</td>
                        <td width="99" align="center">AnsSupport(T-S)</td>
                        <td width="100" align="center" bgcolor="#CCCCCC">TIW(T-S)</td>
                        </tr>
                      <?php $i=1; do { 
					 	
						$source = $row_rsMates['userId'];
						$target = $row_rsMates['userIdMate'];

						//IW of answers (From source -> Target)
						mysql_select_db($database_CqnaConnection, $CqnaConnection);
						$query_rsIWAns = "SELECT questions.IdQuestion, questions.userId, answers.userId, 
											SUM(answers.ImpactWeight) AS IMAns from questions
											JOIN answers 
												ON questions.IdQuestion=answers.IdQuestion 
												AND questions.userId='$source' 
												AND answers.userId='$target'
											GROUP BY  answers.userId";
						$rsIWAns = mysql_query($query_rsIWAns, $CqnaConnection) or die(mysql_error());
						$row_rsIWAns = mysql_fetch_assoc($rsIWAns);
						$totalRows_rsIWAns = mysql_num_rows($rsIWAns);
					  
					  	//Answer support from source -> target
						mysql_select_db($database_CqnaConnection, $CqnaConnection);
						$query_rsAnsSpST = "SELECT answers.userId, answer_support.userId, 
											SUM(answer_support.ImpactWeight) AS IWASupport
											FROM questions, answers, answer_support
											WHERE questions.IdQuestion=answers.IdQuestion 
												AND answers.IdAnswer=answer_support.IdAnswer 
												AND answers.UserId='$source' 
												AND answer_support.userId='$target'
											GROUP BY answers.userId";
						$rsAnsSpST = mysql_query($query_rsAnsSpST, $CqnaConnection) or die(mysql_error());
						$row_rsAnsSpST = mysql_fetch_assoc($rsAnsSpST);
						$totalRows_rsAnsSpST = mysql_num_rows($rsAnsSpST);

						//Total Impact Weight (source - > Target)
						
						$IWAns = round($row_rsIWAns['IMAns'], 2);
						$IWASupport = round($row_rsAnsSpST['IWASupport']);
					  	$TotalIWSD = round($row_rsIWAns['IMAns'] + $row_rsAnsSpST['IWASupport'], 2);
					  
					  
						//Storing to database (IW of s->t)
						$insertSQL = sprintf("INSERT INTO sna (Source, Target, IWAns, IWASupport, TotalIW) 
												VALUES ('$source', '$target', '$IWAns' ,'$IWASupport','$TotalIWSD')");

  						mysql_select_db($database_CqnaConnection, $CqnaConnection);
  						$Result1 = mysql_query($insertSQL, $CqnaConnection) or die(mysql_error());

						
						/////////////////////////////////////////////////////////////////////////////////////////////
						//IW of answers (From Target to Source)
					  	mysql_select_db($database_CqnaConnection, $CqnaConnection);
						$query_rsIWAnsTS = "SELECT questions.IdQuestion, questions.userId, answers.userId, 
											SUM(answers.ImpactWeight) AS IMAns from questions
											JOIN answers 
												ON questions.IdQuestion=answers.IdQuestion 
												AND questions.userId='$target' 
												AND answers.userId='$source'
											GROUP BY  answers.userId";
						$rsIWAnsTS = mysql_query($query_rsIWAnsTS, $CqnaConnection) or die(mysql_error());
						$row_rsIWAnsTS = mysql_fetch_assoc($rsIWAnsTS);
						$totalRows_rsIWAnsTS = mysql_num_rows($rsIWAnsTS);
						
																	  
					 	//Answer support from target -> source
						mysql_select_db($database_CqnaConnection, $CqnaConnection);
						$query_rsAnsSpTS = "SELECT answers.userId, answer_support.userId, 
											SUM(answer_support.ImpactWeight) AS IWASupport
											FROM questions, answers, answer_support
											WHERE questions.IdQuestion=answers.IdQuestion 
												AND answers.IdAnswer=answer_support.IdAnswer 
												AND answers.UserId='$target' 
												AND answer_support.userId='$source'
											GROUP BY answers.userId";
						$rsAnsSpTS = mysql_query($query_rsAnsSpTS, $CqnaConnection) or die(mysql_error());
						$row_rsAnsSpTS = mysql_fetch_assoc($rsAnsSpTS);
						$totalRows_rsAnsSpTS = mysql_num_rows($rsAnsSpTS);
					  
					  //Total Impact Weight (Target -> Source)
					  $IWAnsTS = round($row_rsIWAnsTS['IMAns'], 2);
					  $IWASupportTS = round($row_rsAnsSpTS['IWASupport'], 2);
					  $TotalIWDS = round($row_rsIWAnsTS['IMAns'] + $row_rsAnsSpTS['IWASupport'], 2);
					  
					  
					  //Storing to database (IW of t->s)
						$insertSQL = sprintf("INSERT INTO sna (Source, Target, IWAns, IWASupport, TotalIW) 
												VALUES ('$target', '$source', '$IWAnsTS' ,'$IWASupportTS','$TotalIWDS')");

  						mysql_select_db($database_CqnaConnection, $CqnaConnection);
  						$Result1 = mysql_query($insertSQL, $CqnaConnection) or die(mysql_error());

					  
					  ?>
                        <tr>
                          <td align="center"><?php  echo $i++; ?></td>
                          <td><?php $userId=$row_rsMates['userId']; echo $userId; ?></td>
                          <td><?php $userIdMate = $row_rsMates['userIdMate']; echo $userIdMate; ?></td>
                          <td align="center"><?php echo round($row_rsIWAns['IMAns'], 2); ?></td>
                          <td align="center"><?php echo round($row_rsAnsSpST['IWASupport'], 2); ?></td>
                          <td align="center" bgcolor="#CCCCCC"><?php echo round($TotalIWSD, 2); ?></td>
                          <td align="center"><?php echo round($row_rsIWAnsTS['IMAns'], 2); ?></td>
                          <td align="center"><?php echo round($row_rsAnsSpTS['IWASupport'], 2); ?></td>
                          <td align="center" bgcolor="#CCCCCC"><?php echo round($TotalIWDS, 2); ?></td>
                          </tr>
                        <?php } while ($row_rsMates = mysql_fetch_assoc($rsMates)); ?>
                    </table></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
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
		 ?><!-- InstanceEndEditable --></td>
      </tr>
    </table></td>
  </tr>
</table>
</body>
<!-- InstanceEnd --></html>
<?php
mysql_free_result($rsMates);

mysql_free_result($rsAnsSpTS);

mysql_free_result($rsAnsSpST);

mysql_free_result($rsIWAnsTS);

mysql_free_result($rsIWAns);
?>
