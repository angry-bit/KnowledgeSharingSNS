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
$counterChapter = 1;
$IdSubject = $_GET['IdSubject'];
mysql_select_db($database_CqnaConnection, $CqnaConnection);
$query_rChapters = "SELECT subjects.IdSubject, subjects.SubjectName, chapters.IdChapter, chapters.ChapterName FROM `cqna`.`subjects`, chapters
	WHERE subjects.IdSubject = chapters.IdSubject 
	AND chapters.IdSubject = '$IdSubject' ";
$rChapters = mysql_query($query_rChapters, $CqnaConnection) or die(mysql_error());
$row_rChapters = mysql_fetch_assoc($rChapters);
$totalRows_rChapters = mysql_num_rows($rChapters);

?>

<link href="../styles/default.css" rel="stylesheet" type="text/css">

<?php if ($totalRows_rChapters > 0) { // Show if recordset not empty ?>

<table width="200" border="0" cellpadding="1" cellspacing="0">
  <tr>
    <th></th>
  </tr>
  <tr>
    <td> 
  <div id="main">  
  <div id="sidetree">
  <div class="treeheader treeSubjectName"><?php echo $row_rChapters['SubjectName']; ?></div>
  <!--<div id="sidetreecontrol"> <a href="?#">Collapse All</a> | <a href="?#">Expand All</a> </div>-->
      
  <ul  class="treeview" id="tree">
      
        <?php do { ?>
 
<!-- To count the number of questions in a chapter --> 

<?php 

$IdChapter = $row_rChapters['IdChapter'];

	require_once("dll/UserMatesNetwork.php");

	mysql_select_db($database_CqnaConnection, $CqnaConnection);
	$query_rTotalQnChapter = "SELECT COUNT(DISTINCT questions.IdQuestion) AS QuestionsNChapter 
							FROM questions
							JOIN user 
								ON questions.IdSubject='$IdSubject' 
								AND questions.IdChapter='$IdChapter' 
								AND questions.userId IN ($mateNW)	
								AND questions.userId = user.userId 
								AND questions.IsQuestionResolved='0'
								LIMIT 1";
	$rTotalQnChapter = mysql_query($query_rTotalQnChapter, $CqnaConnection) or die(mysql_error());
	$row_rTotalQnChapter = mysql_fetch_assoc($rTotalQnChapter);
	$totalRows_rTotalQnChapter = mysql_num_rows($rTotalQnChapter);

	mysql_free_result($rTotalQnChapter);
?>

<li <?php 
                    if($counterChapter == $totalRows_rChapters)
                    { 
                        echo "class=lastCollapsable";
                    } 
                    else 
                    { 
                        echo "class=expandable";
                    } 
                    ?>  >
                <div class="hitarea expandable-hitarea"></div><a href="?IdSubject=<?php echo $_GET['IdSubject']; ?>&IdChapter=<?php echo $row_rChapters['IdChapter']; ?>"> <?php echo $row_rChapters['ChapterName']; ?></a><?php 
					if($row_rTotalQnChapter['QuestionsNChapter'] != 0)
					{
						echo " (" . $row_rTotalQnChapter['QuestionsNChapter'] . ")";
					}
				?> 
            
<?php 
$counterTopics = 1;
$query_rTopics = "SELECT * FROM topics where IdChapter = '$IdChapter'";
$rTopics = mysql_query($query_rTopics, $CqnaConnection) or die(mysql_error());
$row_rTopics = mysql_fetch_assoc($rTopics);
$totalRows_rTopics = mysql_num_rows($rTopics); ?>



                <ul style="display: none;">
                
<!-- Chapter level questions -->
                    <li><a href="?IdSubject=<?php echo $_GET['IdSubject']; ?>&IdChapter=<?php echo $row_rChapters['IdChapter']; ?>&q">My Questions</a> | <a href="?IdSubject=<?php echo $_GET['IdSubject']; ?>&IdChapter=<?php echo $row_rChapters['IdChapter']; ?>&a">My Answers</a></li>


                  <?php do { ?>
                  
<?php
// To count the number of questions in a topic
$IdTopic = $row_rTopics['IdTopic'];
	mysql_select_db($database_CqnaConnection, $CqnaConnection);
	$query_rQnTopics = "SELECT COUNT(DISTINCT questions.IdQuestion) AS QuestionsNTopic 
						FROM questions
						JOIN user	
							ON questions.IdSubject='$IdSubject' 
							AND questions.IdChapter='$IdChapter' 
							AND questions.IdTopic='$IdTopic' 
							AND questions.userId IN ($mateNW)
							AND Questions.userId = user.userId 
							AND questions.IsQuestionResolved='0'";
							
	$rQnTopics = mysql_query($query_rQnTopics, $CqnaConnection) or die(mysql_error());
	$row_rQnTopics = mysql_fetch_assoc($rQnTopics);
	$totalRows_rQnTopics = mysql_num_rows($rQnTopics);

mysql_free_result($rQnTopics);


?>
                    <li
							<?php 
                                if($counterTopics == $totalRows_rTopics)
                                { 
                                    echo "class=lastCollapsable";
                                }
                                else 
                                {
                                    echo "class=expandable";
                                } 
                            ?>
                         >
                        <div class="hitarea expandable-hitarea"></div><a href="?IdSubject=<?php echo $_GET['IdSubject']; ?>&IdChapter=<?php echo $row_rChapters['IdChapter']; ?>&IdTopic=<?php echo $row_rTopics['IdTopic']; ?>"> <?php echo $row_rTopics['TopicName']; ?></a>
						<?php 
							if($row_rQnTopics['QuestionsNTopic'] != 0)
							{
								echo " (" . $row_rQnTopics['QuestionsNTopic'] . ")";                        
                            } 
						?>
                              <ul style="display: none;">
                                <li>
                                	<a href="?IdSubject=<?php echo $_GET['IdSubject']; ?>&IdChapter=<?php echo $row_rChapters['IdChapter']; ?>&IdTopic=<?php echo $row_rTopics['IdTopic']; ?>&q">My Questions
                                	</a>
                                </li>
                              	<li  class="last"><a href="?IdSubject=<?php echo $_GET['IdSubject']; ?>&IdChapter=<?php echo $row_rChapters['IdChapter']; ?>&IdTopic=<?php echo $row_rTopics['IdTopic']; ?>&a">My Answers</a></li>
                                
                              </ul> 
                      </li> 
                    <?php $counterTopics = $counterTopics + 1; ?> 
                    <?php } while ($row_rTopics = mysql_fetch_assoc($rTopics)); ?> 
                </ul>  
          </li>
          <?php $counterChapter = $counterChapter + 1; ?>
          <?php } while ($row_rChapters = mysql_fetch_assoc($rChapters)); ?>
  </ul> 
  </div>
  </div>
    </td>
  </tr>
</table>
<?php } // Show if recordset not empty ?>
<?php

if ($totalRows_rChapters > 0) { // Show if recordset not empty 
	mysql_free_result($rChapters);
	mysql_free_result($rTopics);
}

?>