  
  
  <?php 
session_start();
   include 'db1.php';
  if(!isset($_SESSION['uname'])){
   header("Location:login.php");

}?>

<img src="gvplogo.jpg" width="90%" height="17%"><br>
<b><?php echo $_SESSION['uname'];   ?></p>     
	
	<?php
	$uname=$_SESSION['uname'];
	$r=mysqli_query($connection,"SELECT * FROM students WHERE roll='$uname'" );
	$ro=mysqli_fetch_array($r); ?>
	<b><?php echo $ro['name'];   ?></p>  <a href="logout.php" class="btn btn-success">LOGOUT   </a>
				
<?php
date_default_timezone_set('Asia/Kolkata'); 
$date=date('Y-m-d');
$time=date('h:i');
$d1=$date.'T'.$time;?>

	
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
	margin-left:10%;
	
	
  background:lightblue;
}

 #thin {
            border-color: green;
            border-bottom-style: solid;
            border-bottom-width: thin;
        }
</style>




<body onload="deleteItems()">


<button onclick="deleteItems()">Clear Browsing data Before Starting Quiz</button>





<script>



function deleteItems() {
  localStorage.clear();
  alert("Cleared Start Your Exam Now");
}

function displayItems() {
  var l, i;
  document.getElementById("demo").innerHTML = "";
  for (i = 0; i < localStorage.length; i++) {
  x = localStorage.key(i);
  document.getElementById("demo").innerHTML += x + "<br>";
  }
}
</script>
 <?php 
 
   
 
 
 include 'db1.php';
 

 $tt=mysqli_query($connection,"SELECT * FROM students WHERE roll='$uname'" );
      
	   
	   $row1=mysqli_fetch_array($tt);
	   
	   $class=$row1['class'];
	   $ts=mysqli_query($connection,"SELECT DISTINCT ran FROM qbank  WHERE class='$class'");
	   $i=0;
      while( $rowts=mysqli_fetch_array($ts))
	  {
	   $ran=$rowts['ran'];
	   
	   $r=mysqli_query($connection,"SELECT * FROM qbank  WHERE ran='$ran'" );
	 
   $rr=mysqli_fetch_array($r);  
   
$t=$rr['start'];

 $newDate = date("Y-m-d h:i", strtotime($t));
$newDate1 = date("Y-m-d h:i", strtotime($d1));

if($newDate>=$newDate1)
{
$diff = abs(strtotime($newDate) - strtotime($newDate1));

echo $diff;

	  
           if ($diff<=3600)
		   {
			 
			  $s=mysqli_query($connection,"SELECT DISTINCT sub FROM qbank  WHERE ran='$ran'");
			 
			while($rows=mysqli_fetch_array($s)) 
				
				{
		
		  
		  
	?>
	
   
	   <center><h2><u><a  style="color:blue;" href="quiz1.php?ran=<?php echo $ran;?>">START QUIZ(<?php  echo $rows['sub'];?>)</a></u></h2></center>
	  <?php
	  }
	  $i++;
		   }
		   
		   
		   else{
		   }
	  }
	
	  
	  }
	  if($i==0)
	  {
		 ?> 
		  <center><p class="text-danger">*NO Exams to Start"</p></center>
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
  	
 <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>