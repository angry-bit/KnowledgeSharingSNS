<?php require_once('Connections/CqnaConnection.php'); ?>
<?php
if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  if (PHP_VERSION < 6) {
    $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;
  }

  $theValue = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($theValue) : mysql_escape_string($theValue);

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? doubleval($theValue) : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
}

mysql_select_db($database_CqnaConnection, $CqnaConnection);
function get_child($parentId)
{
$query_rTreeChild = "SELECT IdCategory, ParentId, CategoryName, Level FROM categories where ParentId = '$parentId'";
	$rTreeChild = mysql_query($query_rTreeChild) or die(mysql_error());
	$row_rTreeChild = mysql_fetch_assoc($rTreeChild);
	$totalRows_rTreeChild = mysql_num_rows($rTreeChild);
if($totalRows_rTreeChild > 0)
{	
	do {
 		$level =$row_rTreeChild['Level'];
		echo "";
 		for($i = 0; $i<= $level; $i=$i+1)
		{
			$stem .= "	-";
		}
		echo $stem;
		
    echo $row_rTreeChild['CategoryName'];
	
	echo "<br/>";
		$stem = NULL;
		get_Child($row_rTreeChild['IdCategory']);	
		    
     }  while ($row_rTreeChild = mysql_fetch_assoc($rTreeChild));	
}
}
$query_rTree = "SELECT IdCategory, ParentId, CategoryName, `Level` FROM categories";
$rTree = mysql_query($query_rTree, $CqnaConnection) or die(mysql_error());
$row_rTree = mysql_fetch_assoc($rTree);
$totalRows_rTree = mysql_num_rows($rTree);
			get_Child(0);	
mysql_free_result($rTree);

//mysql_free_result($rTreeChild);

?>