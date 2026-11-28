
<?php
if (isset($_POST['getLocalTime']))
{
    echo $_POST['localTime'].'<br>';
	echo $_POST['local'];
    $setLocalTime = "My Commandline String";
    exec($setLocalTime);
	
$diff=$_POST['local']-$_POST['localTime'];
echo $diff;

?>
<p id="demo"></p>
<p id="local"> </p>


 
<script>
// Set the date we're counting down to
 
  
var countDownDate=new Date().getTime()+<?php echo $diff;?> ;

// Update the count down every 1 second
var x = setInterval(function() {

  // Get today's date and time
 
 var now = new Date().getTime();

    
  // Find the distance between now and the count down date
  var distance =countDownDate - now;
    
  // Time calculations for days, hours, minutes and seconds
  
  var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  var seconds = Math.floor((distance % (1000 * 60)) / 1000);
    
  // Output the result in an element with id="demo"
  document.getElementById("demo").innerHTML =  hours + "h "
  + minutes + "m " + seconds + "s ";
    
  // If the count down is over, write some text 
  if (distance < 0) {
    clearInterval(x);
    document.getElementById("demo").innerHTML = "EXPIRED";
  }
}, 1000);
const d = new Date().getTime()+<?php echo $diff;?> ;
document.getElementById("local").innerHTML =d;
document.cookie ="name=" + d;
  
</script>
 <?php
echo "<form method='POST' onsubmit='getTime();' action=''>";
$start= $_COOKIE['name'];
?>

<input type="hidden" name="local" value="<?php echo $start ?>">

<input type="hidden" id="localTime" name="localTime">

<script language='JavaScript'>
function getTime() {
  var date =new Date().getTime()
  

  document.getElementById('localTime').value = date;
  
}
</script>



<input class="button" type="submit" name="getLocalTime" value="Copy Local Time">
</form>





<?php

}
?>