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
$query_rAnCPP = "select questions.IdQuestion from questions, answers
					WHERE 
					IdSubject='24' AND questions.IdQuestion=answers.IdQuestion";
$rAnCPP = mysql_query($query_rAnCPP, $CqnaConnection) or die(mysql_error());
$row_rAnCPP = mysql_fetch_assoc($rAnCPP);
$totalRows_rAnCPP = mysql_num_rows($rAnCPP);

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rAnRDB = "select questions.IdQuestion from questions, answers
					WHERE 
					IdSubject='21' AND questions.IdQuestion=answers.IdQuestion";
$rAnRDB = mysql_query($query_rAnRDB, $CqnaConnection) or die(mysql_error());
$row_rAnRDB = mysql_fetch_assoc($rAnRDB);
$totalRows_rAnRDB = mysql_num_rows($rAnRDB);

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rAnDS = "select questions.IdQuestion from questions, answers
					WHERE 
					IdSubject='23' AND questions.IdQuestion=answers.IdQuestion";
$rAnDS = mysql_query($query_rAnDS, $CqnaConnection) or die(mysql_error());
$row_rAnDS = mysql_fetch_assoc($rAnDS);
$totalRows_rAnDS = mysql_num_rows($rAnDS);

mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rQuestions = "select
						(select COUNT(IdQuestion) from questions where IdSubject='21') As QnRDB,
						(select COUNT(IdQuestion) from questions where IdSubject='23') AS QnDS,
						(select COUNT(IdQuestion) from questions where IdSubject='24') AS QnCPP";
$rQuestions = mysql_query($query_rQuestions, $CqnaConnection) or die(mysql_error());
$row_rQuestions = mysql_fetch_assoc($rQuestions);
$totalRows_rQuestions = mysql_num_rows($rQuestions);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><!-- InstanceBegin template="/Templates/index.admin.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!-- InstanceBeginEditable name="doctitle" -->
<title></title>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.2/jquery.min.js"></script>
<script type="text/javascript" src="../../jquery/jquery.js"></script>

<script type="text/javascript">
$(function () {
    var chart;
    $(document).ready(function() {
        chart = new Highcharts.Chart({
            chart: {
                renderTo: 'container',
                type: 'column'
            },
            title: {
                text: ''
            },
            subtitle: {
                text: ''
            },
			credits:{ 
				enabled: false
			},
				
            xAxis: {
                categories: [
                    'Relational Database',
                    'Data Structure',
                    'C++',
                ]
            },
            yAxis: {
                min: 0,
                title: {
                    text: 'Questions/Answers in a subject'
                }
            },
            legend: {
                layout: 'vertical',
                backgroundColor: '#FFFFFF',
                align: 'left',
                verticalAlign: 'top',
                x: 100,
                y: 70,
                floating: true,
                shadow: true
            },
            tooltip: {
                formatter: function() {
                    return ''+
                        this.x +': '+ this.y;
                }
            },
            plotOptions: {
                column: {
                    pointPadding: 0.2,
                    borderWidth: 0
                }
            },
                series: [{
                name: 'Questions',
                data: [<?php echo $row_rQuestions['QnRDB']; ?> , <?php echo $row_rQuestions['QnDS']; ?> , <?php echo $row_rQuestions['QnCPP']; ?> ]
    
            }, {
                name: 'Answers',
                data: [<?php echo $totalRows_rAnRDB ?>, <?php echo $totalRows_rAnDS ?>, <?php echo $totalRows_rAnCPP ?>]
    
            }]
        });
    });
    
});
		</script>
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
<script src="../library/charts/js/highcharts.js"></script>
<script src="../library/charts/js/modules/exporting.js"></script>
<div id="container" style="min-width: 400px; height: 400px; margin: 0 auto"></div>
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
<!-- InstanceEnd -->

</html>
<?php
mysql_free_result($rAnCPP);

mysql_free_result($rAnRDB);

mysql_free_result($rAnDS);

mysql_free_result($rQuestions);
?>
