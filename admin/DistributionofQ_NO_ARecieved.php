<?php include("adminaLogOut.php"); ?>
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
$query_rDQonA = "SELECT questions.IdQuestion, COUNT(DISTINCT answers.IdAnswer) AS AnswersForQuestion
				 	FROM questions, answers
					WHERE questions.IdQuestion=answers.IdQuestion
					GROUP BY questions.IdQuestion";
$rDQonA = mysql_query($query_rDQonA, $CqnaConnection) or die(mysql_error());
$row_rDQonA = mysql_fetch_assoc($rDQonA);
$totalRows_rDQonA = mysql_num_rows($rDQonA);
?>

<?php 

$zero = 0;
$one = 0;
$two = 0;
$three = 0;
$four = 0;
$five = 0;

do
{
	if($row_rDQonA['AnswersForQuestion'] ==  0)
	{
		$zero = $zero + 1;		
	}

	if($row_rDQonA['AnswersForQuestion'] == 1)
	{
		$one = $one + 1;		
	}
	
	if($row_rDQonA['AnswersForQuestion'] == 2)
	{
		$two = $two + 1;		
	}
	
	if($row_rDQonA['AnswersForQuestion'] == 3)
	{
		$three = $three + 1;		
	}
	
	if($row_rDQonA['AnswersForQuestion'] == 4)
	{
		$four = $four + 1;		
	}
	
	if($row_rDQonA['AnswersForQuestion'] >= 5)
	{
		$four = $four + 1;		
	}
	
  		
   } while ($row_rDQonA = mysql_fetch_assoc($rDQonA)); 

	//echo $zero . "<br/> " . $one . "<br/> " . $two . "<br/> " . $three . "<br/> " . $four . "<br/> " . $five;


?>
<!DOCTYPE HTML>
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<title>Highcharts Example</title>


<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.2/jquery.min.js"></script>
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
                text: 'Distribution of questions and number of answers received'
            },
            subtitle: {
                text: ''
            },
            xAxis: {
                categories: [
                    '0',
                    '1',
                    '2',
                    '3',
                    '4',
                    '5+',
                ]
            },
            yAxis: {
                min: 0,
                title: {
                    text: 'Questions'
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
			credits: {
                enabled: false
            },
            tooltip: {
                formatter: function() {
                    return ''+
                        this.y + ' Question(s) got ' + this.x + ' Answer(s)/question' ;
                }
            },
            plotOptions: {
                column: {
                    pointPadding: 0.2,
                    borderWidth: 0
                }
            },
                series: [{
                name: 'Answers',
                data: [<?php echo $zero . ", " . $one . ", " . $two . ", " . $three . ", " . $four . ", " . $five; ?>]
				//data: [49.9, 71.5, 106.4, 129.2, 144.0, 176.0, 135.6, 148.5, 216.4, 194.1, 95.6, 54.4]
    
            }]
        });
    });
    
});
		</script>
	</head>
	<body>
<script src="../library/charts/js/highcharts.js"></script>
<script src="../library/charts/js/modules/exporting.js"></script>

<div id="container" style="min-width: 400px; height: 400px; margin: 0 auto"></div>

	</body>
</html>


<?php
mysql_free_result($rDQonA);
?>
