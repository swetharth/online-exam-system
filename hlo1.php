

<?php 
date_default_timezone_set('Asia/Kolkata'); 
$date=date('Y-m-d');
$time=date('h:i');
$d1=$date.'T'.$time;


	$originalDate = "2024-01-03T15:30";
$newDate = date("Y-m-d h:i", strtotime($originalDate));
$newDate1 = date("Y-m-d h:i", strtotime($d1));
 

$diff = abs(strtotime($newDate) - strtotime($newDate1));
echo $diff;

$h=floor($diff/3600);
$m=floor(($diff%3600)/60);

echo  $h."hours and ".$m."minutes to Start";

  
?>