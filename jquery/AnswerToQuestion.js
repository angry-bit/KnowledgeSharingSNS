$(document).ready(function(){
		
		$(".answer").elastic().css("height","30px");
		$(".source").elastic().css("height","30px");
	
		$(".answer").focus(function(){
			$(this).filter(function()
			{ return $(this).val() == "" || $(this).val() == "What's your answer?" }).val("").css("color","#000000");
		});
	
		$(".answer").blur(function(){
			$(this).filter(function(){ return $(this).val() == "" }).val("What's your answer?").css("color","#808080");
			
			//////////////////////////////////////////////////////////////
			//To enable or disable submit button
			var ans = $(".answer").val();			
			if(ans == "" || ans == "What's your answer?" )
			{
				$("#ans_message").show();
				$("#answer_submit").attr("disabled","disabled");
			}
			else
			{
				$("#answer_submit").removeAttr('disabled');
					$("#ans_message").hide();
			}		
			////////////////////////////////////////////////////////////
		});
	
		$(".source").focus(function(){
			$(this).filter(function(){ return $(this).val() == "" || $(this).val() == "Source?" }).val("").css("color","#000000");
		});

		$(".source").blur(function(){
			$(this).filter(function(){ return $(this).val() == "" }).val("Source?").css("color","#808080");
		});
});

function sHSource(IdAnswer)
{
	var id = IdAnswer + "ans_source";
	$("#"+id).toggle();
}