//Topic level question	
$( function(){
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

