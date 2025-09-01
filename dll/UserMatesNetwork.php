<?php //require_once('../Connections/CqnaConnection.php'); ?>
<?php

$userId = $_SESSION['MM_UserId'];

// Select list of frineds (Network)
	mysql_select_db($database_CqnaConnection, $CqnaConnection);
	$query_rMatesNW = "SELECT user.userId FROM user
						JOIN subject_mates
							ON subject_mates.userId=user.userId
							OR subject_mates.userIdMate=user.userId
						WHERE (subject_mates.userId='$userId' OR subject_mates.userIdMate='$userId')
							AND user.userId <> '$userId'
							AND subject_mates.IsConfirm='1'";
	$rMatesNW = mysql_query($query_rMatesNW, $CqnaConnection) or die(mysql_error());
	$row_rMatesNW = mysql_fetch_assoc($rMatesNW);
	$totalRows_rMatesNW = mysql_num_rows($rMatesNW);


if($totalRows_rMatesNW == 0)
{
	$mateNW = $userId;
}
else
{
	$mateNW[] = $userId;

	do
	{
		$mateNW[] .= $row_rMatesNW['userId'];
	}
	while($row_rMatesNW = mysql_fetch_assoc($rMatesNW));

	$mateNW = implode("," , $mateNW);
}

//echo $mateNW;


?>