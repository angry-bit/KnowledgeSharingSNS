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

$userId= $_GET['id'];
$IdSubject= $_GET['IdSub'];

//Subject Level Best Answer
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rSubjectLevelBestAns = "SELECT COUNT(DISTINCT answers.IdAnswer) SubjectLevelBestAns  
								FROM questions, answers
								WHERE questions.IdQuestion=answers.IdQuestion 
									AND questions.IdSubject='$IdSubject'
								AND answers.userId='$userId' 
									AND answers.IsSelectedBestAnswer='1' 
									AND IdChapter IS NULL
								LIMIT 1";
$rSubjectLevelBestAns = mysql_query($query_rSubjectLevelBestAns, $CqnaConnection) or die(mysql_error());
$row_rSubjectLevelBestAns = mysql_fetch_assoc($rSubjectLevelBestAns);
$totalRows_rSubjectLevelBestAns = mysql_num_rows($rSubjectLevelBestAns);

$SubjectLevelBestAns = $row_rSubjectLevelBestAns['SubjectLevelBestAns'];

// Best Answers in chapter
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rBestAnsInChapters = "SELECT chapters.IdChapter, COUNT(DISTINCT answers.IdAnswer) AS BestAnswersInChapter
							FROM chapters
							LEFT JOIN questions ON chapters.IdChapter=questions.IdChapter AND questions.IdSubject='$IdSubject'
							LEFT JOIN answers ON answers.userId='$userId' 
								AND questions.IdQuestion=answers.IdQuestion 
								AND answers.IsSelectedBestAnswer='1'
							WHERE chapters.IdSubject='$IdSubject'
							GROUP BY chapters.IdChapter";
$rBestAnsInChapters = mysql_query($query_rBestAnsInChapters, $CqnaConnection) or die(mysql_error());
$row_rBestAnsInChapters = mysql_fetch_assoc($rBestAnsInChapters);
$totalRows_rBestAnsInChapters = mysql_num_rows($rBestAnsInChapters);

///////////////////////////////////////////////////////////////////////////////////////////////
// Total number of subject level questions
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rSubjectLevelQuestions = "SELECT COUNT(*) AS SubjectLevelQuestions 
								 FROM questions 
								 WHERE IdSubject='$IdSubject' 
									AND userId='$userId' 
									AND IdChapter IS NULL
									LIMIT 1";
$rSubjectLevelQuestions = mysql_query($query_rSubjectLevelQuestions, $CqnaConnection) or die(mysql_error());
$row_rSubjectLevelQuestions = mysql_fetch_assoc($rSubjectLevelQuestions);
$totalRows_rSubjectLevelQuestions = mysql_num_rows($rSubjectLevelQuestions);

$SubjectLevelQuestions = $row_rSubjectLevelQuestions['SubjectLevelQuestions'];

///////////////////////////////////////////////////////////////////////////////////////////////
// Total number of subject level questions.
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rSubjectLevelAnswers = "SELECT COUNT(DISTINCT answers.IdAnswer) SubjectLevelAnswers 
								FROM questions, answers
								WHERE questions.IdQuestion=answers.IdQuestion 
									AND questions.IdSubject='$IdSubject' 
									AND answers.userId='$userId' 
									AND IdChapter IS NULL
									LIMIT 1";
$rSubjectLevelAnswers = mysql_query($query_rSubjectLevelAnswers, $CqnaConnection) or die(mysql_error());
$row_rSubjectLevelAnswers = mysql_fetch_assoc($rSubjectLevelAnswers);
$totalRows_rSubjectLevelAnswers = mysql_num_rows($rSubjectLevelAnswers);

$SubjectLevelAnswers = $row_rSubjectLevelAnswers['SubjectLevelAnswers'];


// Answers in each chapter
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rAnswersInChapter = "SELECT chapters.IdChapter, COUNT(DISTINCT answers.IdAnswer) AS AnswersInChapter
							FROM chapters
							LEFT JOIN questions 
								ON chapters.IdChapter=questions.IdChapter 
								AND questions.IdSubject='$IdSubject'
							LEFT JOIN answers 
								ON answers.userId='$userId' 
								AND questions.IdQuestion=answers.IdQuestion
							WHERE chapters.IdSubject='$IdSubject'
							GROUP BY chapters.IdChapter";
$rAnswersInChapter = mysql_query($query_rAnswersInChapter, $CqnaConnection) or die(mysql_error());
$row_rAnswersInChapter = mysql_fetch_assoc($rAnswersInChapter);
$totalRows_rAnswersInChapter = mysql_num_rows($rAnswersInChapter);


//Questions in each chapter
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rQuestionsInChapters = "SELECT chapters.IdChapter,
								COUNT(DISTINCT questions.IdQuestion) AS QuestionsInChapter
								FROM chapters
								LEFT JOIN questions 
									ON questions.IdSubject='$IdSubject' 
									AND questions.userId='$userId' 
									AND chapters.IdChapter=questions.IdChapter
								WHERE chapters.IdSubject='$IdSubject'
								GROUP BY chapters.IdChapter";
$rQuestionsInChapters = mysql_query($query_rQuestionsInChapters, $CqnaConnection) or die(mysql_error());
$row_rQuestionsInChapters = mysql_fetch_assoc($rQuestionsInChapters);
$totalRows_rQuestionsInChapters = mysql_num_rows($rQuestionsInChapters);

// Chapters in a subject
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rSubjectData = "SELECT user.userId, user_subjects.IdSubject, user_subjects.TotalQuestionInSubject, 			
						user_subjects.TotalAnswersInSubject, user_subjects.BestAnswersInSubject,
						user_subjects.TotalNoOfAnsISupported, user_subjects.TotalNoOfMyAnsSupported, subjects.SubjectName,
						COUNT(DISTINCT chapters.IdChapter) AS TotalChapters
						FROM user
						JOIN user_subjects 
							ON user.userId='$userId' 
							AND user_subjects.IdSubject='$IdSubject'
						JOIN subjects 
							ON subjects.IdSubject='$IdSubject'
						JOIN chapters 
							ON chapters.IdSubject='$IdSubject' 
							AND subjects.IdSubject=chapters.IdSubject
						GROUP BY subjects.IdSubject
						LIMIT 1";
$rSubjectData = mysql_query($query_rSubjectData, $CqnaConnection) or die(mysql_error());
$row_rSubjectData = mysql_fetch_assoc($rSubjectData);
$totalRows_rSubjectData = mysql_num_rows($rSubjectData);
?>

<!DOCTYPE HTML>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title></title>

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
                text: '<?php echo ucwords($row_rSubjectData['SubjectName']); ?>'
            },
            subtitle: {
                text: '(NOTE: Ch0 refers to subject level questions)'
            },
            xAxis: {
                categories: [
                    <?php
						for ($chapters=0; $chapters <= $row_rSubjectData['TotalChapters']; $chapters=$chapters+1)
						{
							echo "'Ch" . $chapters . "',";
						}			
					?>
                ]
            },
            yAxis: {
                min: 0,
                title: {
                    text: 'Numbers'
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
                        this.x +': '+ this.y +' ';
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
                data: [
						<?php 
							echo $SubjectLevelQuestions; 
							do 
							{ 
								echo ', ' . $row_rQuestionsInChapters['QuestionsInChapter'];
   	  						} 
   							while ($row_rQuestionsInChapters = mysql_fetch_assoc($rQuestionsInChapters)); 
						
						?>
						//71.5, 106.4, 129.2, 144.0, 176.0, 135.6, 148.5
						
						]
    
            }, {
                name: 'Answers',
                data: [
						<?php
							echo $SubjectLevelAnswers;
							do 
							{ 
								echo ', ' . $row_rAnswersInChapter['AnswersInChapter'];
   	  						} 
   							while ($row_rAnswersInChapter = mysql_fetch_assoc($rAnswersInChapter)); 
							
						?>
						]
    
            }, {
                name: 'Best Answers',
                data: [
						<?php
							echo $SubjectLevelBestAns;
							do 
							{ 
								echo ', ' . $row_rBestAnsInChapters['BestAnswersInChapter'];
   	  						} 
   							while ($row_rBestAnsInChapters = mysql_fetch_assoc($rBestAnsInChapters)); 
						?>
						
						]
            }]
        });
    });
    
});
		</script>
</head>
<body>
<script src="library/charts/js/highcharts.js"></script>
<script src="library/charts/js/modules/exporting.js"></script>

<div id="container" style="min-width: 400px; height: 400px; margin: 0 auto"></div>
</body>
</html>
<?php
mysql_free_result($rSubjectLevelBestAns);

mysql_free_result($rBestAnsInChapters);

mysql_free_result($rSubjectLevelAnswers);

mysql_free_result($rAnswersInChapter);

mysql_free_result($rQuestionsInChapters);

mysql_free_result($rSubjectLevelQuestions);

mysql_free_result($rSubjectData);
?>
