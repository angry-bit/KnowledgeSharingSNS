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
	$("#Mate").toggle();
	$("#Loader").toggle();
	
	var DATA = "acceptMate=" + acceptMate + "&userIdMate=" + userIdMate; 
			$.ajax
			({
				type: "POST",
				url: "dll/AcceptDenyMateRepuest.php",
				data: DATA,
				success:function(data)
				{ 
					$("#Loader").toggle();
					//$("#Mate").html(data).toggle();
					location.reload();
					
				} 
			 }).error(function(){alert("Error");
					})
	
	
}
//////////////////////////////////////////////////////////////////////////////////
// Mate rejected
function denyMate(userIdMate)
{
	var denyMate = "denyMate";
	
	var denyConfirm = confirm("Are you sure Unmate?");
	
	if(denyConfirm == true)
	{
		$("#Mate").toggle();
		$("#Loader").toggle();
		var DATA = "denyMate=" + denyMate + "&userIdMate=" + userIdMate; 
				$.ajax
				({
					type: "POST",
					url: "dll/AcceptDenyMateRepuest.php",
					data: DATA,
					success:function(data)
					{ 
						$("#Loader").toggle();
						//$("#Mate").html(data).toggle();
						//alert(data);
						location.reload();
					} 
				 }).error(function(){alert("Error");
						})
	}//End of if statement 
}