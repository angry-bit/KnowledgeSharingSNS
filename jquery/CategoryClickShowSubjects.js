/*$("IdCategory").click(function(){

	//To remove class from the menu.
	var previousSelectedCategory = $('#selectedCategoryField').val()
	$(previousSelectedCategory).removeClass("menuSelected");
		
	//To get dynamic id
	var IdCategory = $(this).attr("id");
	var selectedCategory = "#IdCategory_"+IdCategory;
	//alert(id);

	$('#subjects').html("<img src=styles/ajax-loader.gif width=16 height=16 />");
	
	if(IdCategory == ""){}
	if(IdCategory != "")
	{
		$.ajax({
				url: 'jquery/CategoryClickShowSubjects.php',
				data: 'IdCategory='+IdCategory,
				success: function(data){ $('#subjectsInCategory').html(data); }
			}).error(function(){ alert('Error');
			}).complete(function(){ 
				$('#subjects').html(""); 
				$(selectedCategory).addClass("menuSelected"); 
				$('#selectedCategoryField').val(selectedCategory);
				
				

			});

	}
});
*/