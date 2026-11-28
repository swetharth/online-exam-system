  
  <?php 
session_start();

   include 'db1.php';
  if(!isset($_SESSION['uname'])){
   header("Location:login.php");


}

$uname=$_SESSION['uname'];

date_default_timezone_set('Asia/Kolkata'); 
$date=date('Y-m-d');
$time=date('h:i');
$d1=$date.'T'.$time;
	
	
	?>
	

  
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>SITAM ONLINE EXAMINATIONS</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>
<style>
body{
margin-top:5%;
	
  background:lightblue;
}

 #thin {
            border-color: green;
            border-bottom-style: solid;
            border-bottom-width: thin;
        }
		
		
		

.container {
	
	margin-right:0%;
  height: 50vh;
  margin: 2rem;
  display: grid;
  grid-template-columns: 1fr 1fr 1fr 1fr 1fr;
  grid-template-rows: 1fr 1fr 1fr 1fr;
}
.cell {
	border-style:solid;
	border-color:coral;
  color: white;
  font-size: 1rem;
  text-align: center;
  padding: 1rem;
}
.cell-1 {
 
 background:grey;
}
.cell-2 {
  background:green;
}
		
</style>


 <?php 

 
 $ran= $_GET["ran"];  
 
 
 include 'db1.php';


 $r=mysqli_query($connection,"SELECT * FROM qbank  WHERE ran='$ran'" );
   $rr=mysqli_fetch_array($r);  
   
$t=$rr['start'];








 $tt=mysqli_query($connection,"SELECT COUNT(*) as cnt FROM qbank  WHERE ran='$ran'" );
       
	  $rows=mysqli_fetch_array($tt );
	
$cnt=$rows['cnt'];
	
	
	$st=mysqli_query($connection,"select id from qbank WHERE ran='$ran' order by RAND() limit 20");
	$a=array(); 
	
	
	$ts=mysqli_query($connection,"SELECT COUNT(*) as cnt1 FROM quiz WHERE ran='$ran' AND username='$uname'" );
       $rowl=mysqli_fetch_array($ts);
	
$cnt1=$rowl['cnt1'];


	
	 while($ro=mysqli_fetch_array($st))
	 {
		 $a[]=$ro;

?><br><?php
}
$id1=$a[0][0];
$id2=$a[1][0];
$id3=$a[2][0];
$id4=$a[3][0];
$id5=$a[4][0];
$id6=$a[5][0];
$id7=$a[6][0];
$id8=$a[7][0];
$id9=$a[8][0];
$id10=$a[9][0];
$id11=$a[10][0];
$id12=$a[11][0];
$id13=$a[12][0];
$id14=$a[13][0];
$id15=$a[14][0];
$id16=$a[15][0];
$id17=$a[16][0];
$id18=$a[17][0];
$id19=$a[18][0];
$id20=$a[19][0];





	
	for($j=1;$j<=20;$j++)
		
		{
			$p=mysqli_query($connection,"SELECT * FROM qbank  WHERE id=${'id'.$j}" );
		
       
	  $rows=mysqli_fetch_array($p);
	  
	  ${'qt'.$j}=$rows['question'];
	  ${'a'.$j}=$rows['a'];
	   ${'b'.$j}=$rows['b'];
	    ${'c'.$j}=$rows['c'];
		 ${'d'.$j}=$rows['d'];
		  ${'ans'.$j}=$rows['answer'];
		${'imgq'.$j}=$rows['imgq'];
		${'ima'.$j}=$rows['ima'];
		${'imb'.$j}=$rows['imb'];
		${'imc'.$j}=$rows['imc'];
		${'imd'.$j}=$rows['imd'];
       	
			
		}
	
	
	
?>

<style>
.hlo{
display:block;	
}

</style>

   
  

	<?php 
	if($cnt1>0)
	{?>
		<style>
		
		
	.hi
		{
			color:red;
		position:fixed;
          top:0;	
			text-align:center;
		}
		
		</style>
			<p class="hi"> *You have Already Submitted This quiz<a style="color:blue;" href="student.php">Go back</a></p> 
	
	<?php }
	else{
		include 'time2.php';
	
		?>



<div class="row">
<div class="hlo" >
<div class="col-sm-9" style="position:absolute;top:0">


<form action="quiz2.php" method="post">
<?php 

?>


	   <div class="d-flex justify-content-center row">
            <div class="col-md-10 col-lg-10">
                <div class="border">
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row justify-content-between align-items-center mcq">
                            </div>
                    </div>
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row align-items-center question-title">
                            
                            <h5 class="mt-1 ml-2"><?php echo '1.'.$qt1;?></p><br></h5>
							
		<?php if($imgq1=='./upload/'or $imgq1=='')
		{
		}else{?>
		
		<img src="<?php echo $imgq1; ?>" width="800" height="150"> <br>
	<?php	}?>
							
                        </div><div class="ans ml-2">
						<input type="hidden" name="ran" value="<?php echo $ran;?>">
						<input type="hidden" name="counter" value=1>
						
	<input type="hidden" name="id1" value="<?php echo $id1 ;?>">
	<input type="hidden" name="id2" value="<?php echo $id2 ;?>">
	<input type="hidden" name="id3" value="<?php echo $id3 ;?>">
	<input type="hidden" name="id4" value="<?php echo $id4 ;?>">
	<input type="hidden" name="id5" value="<?php echo $id5 ;?>">
	<input type="hidden" name="id6" value="<?php echo $id6 ;?>">
	<input type="hidden" name="id7" value="<?php echo $id7 ;?>">
	<input type="hidden" name="id8" value="<?php echo $id8;?>">
	<input type="hidden" name="id9" value="<?php echo $id9 ;?>">
	<input type="hidden" name="id10" value="<?php echo $id10;?>">
							
	<input type="hidden" name="id11" value="<?php echo $id11 ;?>">
	<input type="hidden" name="id12" value="<?php echo $id12;?>">
	<input type="hidden" name="id13" value="<?php echo $id13 ;?>">
	<input type="hidden" name="id14" value="<?php echo $id14 ;?>">
	<input type="hidden" name="id15" value="<?php echo $id15 ;?>">
	<input type="hidden" name="id16" value="<?php echo $id16 ;?>">
	<input type="hidden" name="id17" value="<?php echo $id17 ;?>">
	<input type="hidden" name="id18" value="<?php echo $id18;?>">
	<input type="hidden" name="id19" value="<?php echo $id19 ;?>">
	<input type="hidden" name="id20" value="<?php echo $id20;?>">
	


	
				
 <label class="radio"> <input type="radio" name="opt" value="A" > <span><?php echo $a1?></span>
</label>  					
		<?php if($ima1=='./upload/'or $ima1=='')
		{
		}else{?>
		
		<img src="<?php echo $ima1; ?>" width="800" height="150"> <br>
	<?php	}?>  
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="B" > <span><?php echo $b1?></span>
</label> 					
		<?php if($imb1=='./upload/'or $imb1=='')
		{
		}else{?>
		
		<img src="<?php echo $imb1; ?>" width="800" height="150"> <br>
	<?php	}?></div>   <div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="C" > <span><?php echo $c1?></span>
</label> 					
		<?php if($imc1=='./upload/'or $imc1=='')
		{
		}else{?>
		
		<img src="<?php echo $imc1; ?>" width="800" height="150"> <br>
	<?php	}?>   
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="D" > <span><?php echo $d1?></span>
</label> 					
		<?php if($imd1=='./upload/'or $imd1=='')
		{
		}else{?>
		
		<img src="<?php echo $imd1; ?>" width="800" height="150"> <br>
	<?php	}?>
</div></div>
                    <div class="d-flex flex-row justify-content-between align-items-center p-3 bg-white"><button class="btn btn-primary border-success align-items-center btn-success" name="next" type="submit">Next<i class="fa fa-angle-right ml-2"></i></button></div>
                </div>
            </div>
        </div>
		</form>
  
	</div>
</div>  

<div class="col-sm-3" style="position:absolute;top: 0;margin-left:70%;">
<div class="container" >
  <div class="cell cell-1">1</div>
  <div class="cell cell-1">2</div>
  <div class="cell cell-1">3</div>
  <div class="cell cell-1">4</div>
  <div class="cell cell-1">5</div>
  <div class="cell cell-1">6</div>
  <div class="cell cell-1">7</div>
  <div class="cell cell-1">8</div>
  <div class="cell cell-1">9</div> 
  <div class="cell cell-1">10</div>
  <div class="cell cell-1">11</div>
  <div class="cell cell-1">12</div>
  <div class="cell cell-1">13</div>
  <div class="cell cell-1">14</div>
  <div class="cell cell-1">15</div> 
  <div class="cell cell-1">16</div>
  <div class="cell cell-1">17</div>
  <div class="cell cell-1">18</div>
  <div class="cell cell-1">19</div> 
  
  <div class="cell cell-1">20</div> 
</div>
</div>
</div>
	<?php
	}
	?>
	
<script>

 
  function confirmation1(id) {
	 
	var val1 = id;  
	var answer = confirm("Delete Record?")
	if (!answer==true){
		
		window.location = "";
		}
         else
         {
               window.location = "del.php?id="+val1;
          }
}    
   </script> 	
   <script>
var countDownTarget;

if (document.readyState!="loading") docReady();
/* Modern browsers */
else document.addEventListener("DOMContentLoaded", docReady);
function docReady() {
  countDownTarget = parseInt(localStorage.getItem("countDownTarget"));
 console.debug("Initvalue: " + countDownTarget);
 if (isNaN(countDownTarget) == true || countDownTarget == "" || countDownTarget <= 0){  // If not defined
    countDownTarget = new Date().getTime() + 20* 60 * 1000;
    console.debug("is NaN sInitvalue: " + countDownTarget);
  //Update the count down every 1 second
   setInterval(countDown, 1000);
    } else {
    console.debug("else Initvalue: " + countDownTarget);
    setInterval(countDown, 1000);
    }
}

window.onbeforeunload = function() {
    localStorage.setItem("countDownTarget", countDownTarget);
};

// Functions you call
var x = setInterval(countDown() {

    var now = new Date().getTime();  
    //console.debug("now " + now);  
    var distance = countDownTarget - now;
    console.debug("distance " + distance);
    var mins = distance < 0 ? 0 : Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    var secs = distance < 0 ? 0 : Math.floor((distance % (1000 * 60)) / 1000);        
/** Add a zero in front of numbers<10 */
    mins = prependZero(mins);
    secs = prependZero(secs);
 // Output the results
    document.getElementById("minutes").innerHTML = mins;
    document.getElementById("seconds").innerHTML = secs;
   
    if (distance <= 0) {
	 document.createElement('form').submit.call(document.getElementById('myForm'));
    localStorage.removeItem("countDownTarget");
    clearInterval(countDown); 
    }

},1000);

function prependZero(i){
    if (i < 10) {
        i = "0" + i;
    }
    return i;
}
</script>
  	
 <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>