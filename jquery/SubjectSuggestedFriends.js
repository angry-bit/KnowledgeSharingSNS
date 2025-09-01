//Function for sending request to sunject mate.
//////////////////////////////////////////////////////////////////////////////
//Mate Request 
function addAsSubjectMate(userId, userIdMate, IdSubject)
{
	//alert("User Id = " + userId + "user mate id =" + userIdMate + "subject id =" + IdSubject);	
	if(userId != "" && userIdMate != "")
	{
			$(".MateRequestLoading").show();
			$("#"+userIdMate).hide();
			var DATA = "userId=" + userId + "&userIdMate=" + userIdMate + "&IdSubject=" + IdSubject ; 
			$.ajax
			({
				type: "POST",
				url: "dll/SuggestedSubjectMateRequests.php",
				data: DATA,
				success:function(data)
				{ 
				 	$(".MateRequestLoading").hide();
					$("#"+userIdMate).html(data).show();
					$('li#list'+userIdMate).delay(400).fadeOut('slow', function() {$(this).remove();});
				} 
			 }).error(function(){alert("Error");
					})
	}
}
///////////////////////////////////////////////////////////////////////////////////

//This function is called from profileEditAddFriendButton with two paramerters. 

function profileaddAsMate(userId, userIdMate)
{

	if(userId != "" && userIdMate != "")
	{
		$("#becomemate").toggle();
		$("#loader").toggle();
	
		var DATA = "userId=" + userId + "&userIdMate=" + userIdMate; 
		$.ajax
			({
				type: "POST",
				url: "dll/SuggestedSubjectMateRequests.php",
				data: DATA,
				success:function(data)
				{ 
				 	$("#loader").toggle();
					$("#becomemate").html(data).toggle();
					//$("#"+userIdMate).html(data);
					//$('li#list'+userIdMate).delay(400).fadeOut('slow', function() {$(this).remove();});
				} 
			 }).error(function(){alert("Error");
					})
	}
}

///////////////////////////////////////////////////////////////////////////////////

///////////////////////////////////////////////////////////////////////////////////
//Mate accepted
function acceptMate(userIdMate)
{	
	var acceptMate = "acceptMate";
	var Loader = "Loader" + userIdMate;
	var Mate = "mate" + userIdMate;
	$("#"+Mate).toggle();
	$("#"+Loader).toggle();
	
	var DATA = "acceptMate=" + acceptMate + "&userIdMate=" + userIdMate; 
			$.ajax
			({
				type: "POST",
				url: "dll/AcceptDenyMateRepuest.php",
				data: DATA,
				success:function(data)
				{ 
					$("#"+Mate).html(data).toggle();
					
				} 
			 }).error(function(){alert("Error");
					})
	
	$("#"+Loader).toggle();
	//$("#"+Mate).toggle();
	
}
//////////////////////////////////////////////////////////////////////////////////
// Mate rejected
function denyMate(userIdMate)
{
	var denyMate = "denyMate";
	var Loader = "Loader" + userIdMate;
	var Mate = "mate" + userIdMate;
	$("#"+Mate).toggle();
	$("#"+Loader).toggle();
	
	var DATA = "denyMate=" + denyMate + "&userIdMate=" + userIdMate; 
			$.ajax
			({
				type: "POST",
				url: "dll/AcceptDenyMateRepuest.php",
				data: DATA,
				success:function(data)
				{ 
					$("#"+Mate).html(data).toggle();
				} 
			 }).error(function(){alert("Error");
					})
	$("#"+Loader).toggle();
	//$("#"+Mate).toggle();
}

////////////////////////////////////////////////////////////////////////////////

$(document).ready(function() 
{

	$(".delete").click(function(){
	var element = $(this);
	var I = element.attr("id");
	$('li#list'+I).fadeOut('slow', function() {$(this).remove();}); 
	return false;
	});
});
	$(document).ready(function(){
  	$("#crystal").mouseover(function(){
    $(".del").show();
	});
  	$("#crystal").mouseout(function(){
    $(".del").hide();
  	});
	});