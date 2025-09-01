<?php
$config["fb_app_id"] = "XXXX";
$config["fb_app_secret"] = "XXXX";
$config["base_url"] = "http://localhost/app_name/";
$config["fb_fields"] = array(
    array("name" => "name"),
    array("name" => "email"),
    array("name" => "location"),
    array("name" => "gender"),
    array("name" => "birthday")
);


/* Database Settings */
$dbhost = "localhost";
$dbname = "db_name";
$dbuser = "user";
$dbpass = "pass";

mysql_connect($dbhost, $dbuser, $dbpass) or die("MySQL Error: " . mysql_error());
mysql_select_db($dbname) or die("MySQL Error: " . mysql_error());