<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"

$hostname_CqnaConnection = "molecular-systematics.org";
$database_CqnaConnection = "cqna";
$username_CqnaConnection = "zabta";
$password_CqnaConnection = "zabta";

/*
$hostname_CqnaConnection = "molecular-systematics.org";
$database_CqnaConnection = "cqna";
$username_CqnaConnection = "zabta";
$password_CqnaConnection = "zabta";
*/


$CqnaConnection = mysql_pconnect($hostname_CqnaConnection, $username_CqnaConnection, $password_CqnaConnection) or trigger_error(mysql_error(),E_USER_ERROR); 
?>