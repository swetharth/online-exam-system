
<?php
date_default_timezone_set('Asia/Kolkata'); 
$dat=date("h:i");
echo $dat;
header("refresh: 3"); 

	


if($dat=='09:31')
{?>
    <body onload="document.createElement('form').submit.call(document.getElementById('myForm'))">
	<?php
	
}
    ?>    <form id="myForm" name="myForm" action="act.php" method="POST">
            <input type="text" name="val1" id="val1" value="value1"/>
            <input type=hidden name="val2" id="val2" value="value2"/>
            <input type=hidden name="val3" id="val3" value="value3"/>
            <input type="submit" name="submit" id="submit" value="Continue"/>
        </form>
  
	