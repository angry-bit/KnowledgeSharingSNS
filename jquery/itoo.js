// JavaScript Document
function itoo(userId, IdQuestion)
{
	var DATA = "userId=" + userId + "&IdQuestion=" + IdQuestion + "&itoo=" + "yes"; 
	var me2Id= "#me2" + IdQuestion;
	
	$.ajax
	({
		type: "POST",
		url: "dll/itoo.php",
		data: DATA,
		success:function(data)
		{ 
			$(me2Id).html(data);
		} 
	 }).error(function(){alert("Error");})
}

function unitoo(userId, IdQuestion)
{
	var DATA = "userId=" + userId + "&IdQuestion=" + IdQuestion + "&unitoo=" + "yes"; 
	var me2Id= "#me2" + IdQuestion;
	
	$.ajax
	({
		type: "POST",
		url: "dll/itoo.php",
		data: DATA,
		success:function(data)
		{ 
			$(me2Id).html(data);				
		} 
	 }).error(function(){alert("Error");})
}

//////////////////////////////////////////////////////////////////////////////////////
//Functions for answer support

function AnswerSupport(userId, IdAnswer, SupporterLevelInSubject)
{
	var DATA = "userId=" + userId + "&IdAnswer=" + IdAnswer + "&SupporterLevelInSubject=" + SupporterLevelInSubject + "&support=yes";
	var AnsSId = "#AnsS" + IdAnswer;
	//alert(AnsSId);
	$.ajax
	({
		type: "POST",
		url: "dll/AnswerSupport.php",
		data: DATA,
		success:function(data)
		{ 
			$(AnsSId).html(data);
		} 
	}).error(function(){alert("Error");})
}

function UndoAnswerSupport(userId, IdAnswer, SupporterLevelInSubject)
{
	var DATA = "userId=" + userId + "&IdAnswer=" + IdAnswer + "&SupporterLevelInSubject=" + SupporterLevelInSubject +  "&unsupport=yes";
	var AnsSId = "#AnsS" + IdAnswer;
	//alert(DATA);
	
	$.ajax
	({
		type: "POST",
		url: "dll/AnswerSupport.php",
		data: DATA,
		success: function(data)
		{
			$(AnsSId).html(data)
		}
	}).error(function(){alert("Error");})
}