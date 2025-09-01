<div class="statusQuestionAsk">
<div class="con">
<div class="pd">
<div class="share">Share:</div>
<div class="status">My Question</div>
<div class="loading"></div>
</div>
<div class="img_top"></div>
<div class="text_status">
<textarea class="question-title" />What's your question?</textarea></div>
<textarea class="question_details" />Question details (optional)</textarea></div>
<div class="button_outside_border_blue" id="share">
<div class="button_inside_border_blue" 
	onclick="<?php 
				
				if(isset($_GET['IdSubject']) && !isset($_GET['IdChapter']) && !isset($_GET['IdTopic']))
				{  
					$IdChapter = "-1";
					$IdTopic = "-1";
					echo "userQuestionIn(" . $_GET['IdSubject'] . ", " . $IdChapter . ", " . $IdTopic . ")" ;
				}
				
				if(isset($_GET['IdSubject']) && isset($_GET['IdChapter']) && !isset($_GET['IdTopic']))
				{  
					$IdTopic = "-1";
					echo "userQuestionIn(" . $_GET['IdSubject'] . ", " . $_GET['IdChapter'] . ", " .  $IdTopic . ")" ;
				}	
				
				if(isset($_GET['IdSubject']) && isset($_GET['IdChapter']) && isset($_GET['IdTopic']) )
				{  
					echo "userQuestionIn(" . $_GET['IdSubject'] . ", " . $_GET['IdChapter'] . ", " . $_GET['IdTopic'] . ")" ;
				}
									
			 ?>"
>Ask</div>
</div>
<div class="clear"></div>
</div>
</div>
