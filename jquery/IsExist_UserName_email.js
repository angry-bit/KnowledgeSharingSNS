$('#CheckUserNameBtn').click(function(){
	var name = $('#UserName').val();
	
	$('#IsExistUserName').html("<img src=styles/ajax-loader.gif width=16 height=16 />");
	
	if(name == "")
	{
		$('#IsExistUserName').html("Enter user ID");
	}
	if(name != "")
	{
		$.ajax({
			url: 'jquery/IsExist_UserName_email.php',
			data: 'name='+name,
			success: function(data){
			$('#IsExistUserName').html(data);
			}
		}).error(function(){
			alert('An error occured');
		}).complete
	}
});