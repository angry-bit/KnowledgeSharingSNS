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