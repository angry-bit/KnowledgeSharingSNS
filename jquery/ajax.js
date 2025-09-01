$('#button').click(function(){
	var name = $('#name').val();
	$.ajax({
		url: 'ajax.php',
		data: 'name='+name,
		success: function(data){
			$('#content').html(data);
		}
	}).error(function(){
		alert('An error occured');
	}).complete
});