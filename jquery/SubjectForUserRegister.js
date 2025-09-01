$(document).ready(function()
{
		
		$(".userSubjectRegister").live
		({
				click:function()
				{
					var IdSubject = $(this).attr("id");
					var Loader = "#"+IdSubject;
					$(Loader).html("<img src=styles/ajax-loader.gif width=16 height=16 />");
					//alert(Loader);	
					if(IdSubject != "")
					{
						$.ajax
						({
							url: "jquery/SubjectForUserRegister.php",
							data: "IdSubject="+IdSubject,
							success:function(data)
							{ 
								$("#operation").html(data);
							} 
						}).error(function(){alert("Error");
						}).complete(function()
							{ 
								$(Loader).html("Registered");
								$(Loader).removeClass("userSubjectRegister"); 
							});
					}
				}
		});
	
});