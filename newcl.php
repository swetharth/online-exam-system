<?php 
date_default_timezone_set('Asia/Kolkata'); 
$dat=date("h:i");
echo $dat;
header("refresh: 3"); 
if($dat=='11:11')
{
	echo "hi";
}