
  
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
    <title>LEF-Learn English With Fun</title>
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
		
		

.hlo{
display:block;	
}



</style>

    

<?php
 
  if(isset($_GET['id']))
  {
 
$idr= $_GET['id'];  
  }
  if(isset($_GET['counter']))
  {
$counter= $_GET['counter']; 
  } 
  if(isset($_GET['ran']))
  {
$ran=$_GET['ran']; 
  }
include 'db1.php';
$ids=mysqli_query($connection,"SELECT * FROM qbank  WHERE id='$idr'" );
   $rid=mysqli_fetch_array($ids,MYSQLI_ASSOC); 

${'qt'.$counter}=$rid['question'];
	  ${'a'.$counter}=$rid['a'];
	   ${'b'.$counter}=$rid['b'];
	    ${'c'.$counter}=$rid['c'];
		 ${'d'.$counter}=$rid['d'];
		  ${'ans'.$counter}=$rid['answer'];
		  $qs=mysqli_query($connection,"SELECT * FROM quiz  WHERE username='$uname' and ran='$ran'");
	   $rs=mysqli_fetch_array($qs,MYSQLI_ASSOC);
	   
	   echo $rs['opt'.$counter];
	   
	 ?>
	 
	 
	 
	 
	 <div class="row">
<div class="hlo">
<div class="col-sm-9" style="position:absolute;top:0">

<form action="quiz2.php" method="post">
        <div class="d-flex justify-content-center row">
            <div class="col-md-10 col-lg-10">
                <div class="border">
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row justify-content-between align-items-center mcq">
                            </div>
                    </div>
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row align-items-center question-title">
                            
                            <h5 class="mt-1 ml-2"><?php echo $counter .${'qt'.$counter};?></p><br></h5>
							
							
                        </div><div class="ans ml-2">
						
	<input type="hidden" name="counter" value="<?php echo $counter; ?>">
	
	


	<input type="hidden" name="ran" value="<?php echo $ran ;?>">
	                      
	
 <label class="radio"> <input type="radio" name="opt" value="A" <?php if('A'==$rs['opt'.$counter]){ echo "checked=checked";}  ?>  ><span><?php echo ${'a'.$counter}?></span>
</label>    
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="B" <?php if('B'==$rs['opt'.$counter]){ echo "checked=checked";}  ?> > <span><?php echo ${'b'.$counter}?></span>
</label> </div>   <div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="C" <?php if('C'==$rs['opt'.$counter]){ echo "checked=checked";}  ?> > <span><?php echo ${'c'.$counter}?></span>
</label>    
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="D" <?php if('D'==$rs['opt'.$counter]){ echo "checked=checked";}  ?>  > <span><?php echo ${'d'.$counter}?></span>
</label> 
</div></div>
                     <div class="d-flex flex-row justify-content-between align-items-center p-3 bg-white"><button class="btn btn-primary d-flex align-items-center btn-danger" type="submit" name="previous"><i class="fa fa-angle-left mt-1 mr-1"></i>&nbsp;previous</button><button class="btn btn-primary border-success align-items-center btn-success" name="next" type="submit">Next<i class="fa fa-angle-right ml-2"></i></button></div>
                </div>
            </div>
        </div>
		</form>
  
	</div>
</div>




<div class="col-sm-3" style="position:absolute;top: 0;margin-left:70%;">
<div class="container" ><?php


$qz=mysqli_query($connection,"SELECT * FROM quiz  WHERE username='$uname' and ran='$ran'");
	   $roz=mysqli_fetch_array($qz);
for($i=1;$i<=20;$i++)
{


if($roz['opt'.$i]=='')
{?>
	  <a class="cell cell-1" href="quiz4.php?id=<?php echo $roz['id'.$i]?> & counter=<?php echo $i;?> & ran=<?php echo $ran;?>">  <?php echo $i;?></a>
	  <?php
}
else
{?>

	<a class="cell cell-2" href="quiz4.php?id=<?php echo $roz['id'.$i]?> & counter=<?php echo $i;?> & ran=<?php echo $ran;?>"><?php echo $i;?></a> <?php
}



}
 
?>
</div>
</div>




</div>
	 
	 
	 
	 
	 
	 
	 
	 
	 
	 <!-- Template Javascript -->
    <script src="js/main.js"></script>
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
  	
 <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>