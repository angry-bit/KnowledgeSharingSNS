//Topic level question	
$(document).ready( function(){
	$(".question-title").elastic().css("height","30px");
	$(".question_details").elastic().css("height","30px");

	$(".question-title").focus(function(){
	$(this).filter(function()
	{
		return $(this).val() == "" || $(this).val() == "What's your question?"
	}).val("").css("color","#000000");
});



$(".question-title").blur(function(){
$(this).filter(function(){
return $(this).val() == ""
}).val("What's your question?").css("color","#808080");
});

$(".question_details").focus(function(){
$(this).filter(function(){
return $(this).val() == "" || $(this).val() == "Question details (optional)"
}).val("").css("color","#000000");
});
$(".question_details").blur(function(){
$(this).filter(function(){
return $(this).val() == ""
}).val("Question details (optional)").css("color","#808080");
});
});

// To calculte time
function timeQA()
{
		var a_p = "";
		var d = new Date();
		var curr_hour = d.getHours();
		if (curr_hour < 12){
		a_p = "am";
		}else{
		a_p = "pm";
		}
		if (curr_hour == 0){
		curr_hour = 12;
		}
		if (curr_hour > 12){
		curr_hour = curr_hour - 12;
		}
		var curr_min = d.getMinutes();
		curr_min = curr_min + "";
		if (curr_min.length == 1){
		curr_min = "0" + curr_min;
		}
		var m_names = new Array("Jan", "Feb", "Mar", 
		"Apr", "May", "Jun", "Jul", "Aug", "Sep", 
		"Oct", "Nov", "Dec");
		var d = new Date();
		var curr_date = d.getDate();
		var curr_month = d.getMonth();
		var curr_year = d.getFullYear();
		var date = m_names[curr_month] +" "+ curr_date +" "+"at"+" "+ curr_hour + ":" + curr_min + " " + a_p;
		return date;
}

// User question
function userQuestionIn(IdSubject, IdChapter, IdTopic)
{
	//alert(IdSubject + " " + IdChapter + " " + IdTopic);

	$(".loading").show();
	
	var QuestionTitle = $(".question-title").val();
	var QuestionDetails = $(".question_details").val();
	
	if(QuestionDetails == "Question details (optional)")
	{
		QuestionDetails = "";
	}
	if(QuestionTitle == "What's your question?")
	{
		$(".loading").hide();
	}
	else
	{
		var DATA = 'QuestionTitle=' + QuestionTitle + '&QuestionDetails=' + QuestionDetails + '&IdSubject=' + IdSubject + '&IdChapter=' + IdChapter + '&IdTopic=' + IdTopic;
		//alert(DATA);	
		$.ajax
		({
			type: "POST",
			url: "library/AskQuestionStatus/UserAskQuestionStoreStatusUpdate.php",
			data: DATA,
			cache: false,
			success: function(data)
			{
				$(".load_status_out").prepend(data);
				$(".loading").hide();
				$(".question-title").val("What's your question?").css("color","#808080").css("height","30px");
				$(".question_details").val("Question details (optional)").css("color","#808080").css("height","30px");
			}
		});
	}// End of else 
	return false;
}


