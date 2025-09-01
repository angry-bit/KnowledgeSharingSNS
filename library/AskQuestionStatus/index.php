<!-- Created by Barrett at RRPowered.com -->
<html>
<head>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.4/jquery.min.js"></script>
<script type="text/javascript" src="jquery.elastic.js"></script>
<link rel="stylesheet" type="text/css" href="status.css">
  <title>FaceBook Style Status Update</title>
<script type="text/javascript">
/*
 * Auto Expanding Text Area 
 * by  Jan Jarfalk (www.unwrongest.com)
*/
$( function(){
$(".input_box").elastic().css("height","30px");


$(".input_box").focus(function(){
$(this).filter(function(){
return $(this).val() == "" || $(this).val() == "So what's on your mind?"
}).val("").css("color","#000000");
});
$(".input_box").blur(function(){
$(this).filter(function(){
return $(this).val() == ""
}).val("So what's on your mind?").css("color","#808080");
});

$("#share").click(function(){
var a_p = "";
var d = new Date();
var curr_hour = d.getHours();
if (curr_hour < 12){
a_p = "am";
}else{
a_p = "pm";
}
if (curr_hour == 0){
curr_hour = 12;
}
if (curr_hour > 12){
curr_hour = curr_hour - 12;
}
var curr_min = d.getMinutes();
curr_min = curr_min + "";
if (curr_min.length == 1){
curr_min = "0" + curr_min;
}
var m_names = new Array("Jan", "Feb", "Mar", 
"Apr", "May", "Jun", "Jul", "Aug", "Sep", 
"Oct", "Nov", "Dec");
var d = new Date();
var curr_date = d.getDate();
var curr_month = d.getMonth();
var curr_year = d.getFullYear();
var date = m_names[curr_month] +" "+ curr_date +" "+"at"+" "+ curr_hour + ":" + curr_min + " " + a_p;

$(".loading").show();
var status=$(".input_box").val();
if(status == "So what's on your mind?"){
$(".loading").hide();
}else{
var DATA = 'status=' + status + '&date=' +date;
$.ajax({
type: "POST",
url: "status_update.php",
data: DATA,
cache: false,
success: function(data){
$(".load_status_out").append(data);
$(".loading").hide();
$(".input_box").val("So what's on your mind?").css("color","#808080").css("height","30px");
}
});
}
return false;
});
});
</script>  
</head>
<body>
<h1>FaceBook style status update</h1>
<div class="con">
<div class="pd">
<div class="share">Share:</div>
<div class="status">Status</div>
<div class="loading"></div>
</div>
<div class="img_top"></div>
<div class="text_status">
<textarea class="input_box" />So what's on your mind?</textarea></div>
<div class="button_outside_border_blue" id="share">
<div class="button_inside_border_blue">
Share
</div>
</div>
<div class="clear"></div>
<div class="load_status_out"></div>
</div>
</body>
</html>