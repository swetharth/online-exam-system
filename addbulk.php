 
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
	margin-left:5%;
	margin-top:5%;
	margin-bottom:5%;
	margin-right:5%;
	
  background:lightblue;
}

 #thin {
            border-color: green;
            border-bottom-style: solid;
            border-bottom-width: thin;
        }
		
.file{
	position: relative;
  overflow: hidden;
}
	

input[type=file]{
  
  position: absolute;
  font-size: 50px;
  opacity: 0;
  right: 0;
  top: 0;
}
</style>
<style>
input[type=text], select {
  width: 100%;
  padding: 12px 20px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #ccc;
  border-radius: 4px;
  box-sizing: border-box;
}

input[type=submit] {
  width: 100%;
  background-color: #4CAF50;
  color: white;
  padding: 14px 20px;
  margin: 8px 0;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

input[type=submit]:hover {
  background-color: #45a049;
}

div {
  border-radius: 5px;
  background-color: #f2f2f2;
  padding: 20px;
}
</style>
 <?php 
 
 
 
 include 'db1.php';
 

       
	  
       
 
    
if(isset($_POST['submit']))
	

{
	
	$ran=$_POST['ran'];
	$target_dir = "upload/";
 

 $filename = $_FILES['file']['name'];

 
 $qz=mysqli_query($connection,"SELECT distinct examname FROM qbank  WHERE  ran='$ran'");
	   $roz=mysqli_fetch_array($qz);
 $qz1=mysqli_query($connection,"SELECT distinct sub FROM qbank  WHERE  ran='$ran'");
	   $roz1=mysqli_fetch_array($qz1);
	   $qz2=mysqli_query($connection,"SELECT distinct class FROM qbank  WHERE  ran='$ran'");
	   $roz2=mysqli_fetch_array($qz2);
	   $qz3=mysqli_query($connection,"SELECT distinct start FROM qbank  WHERE  ran='$ran'");
	   $roz3=mysqli_fetch_array($qz3);
	   $qz4=mysqli_query($connection,"SELECT distinct end FROM qbank  WHERE  ran='$ran'");
	   $roz4=mysqli_fetch_array($qz4);
	   
	   
 
$name=$roz['examname'];
$sub=$roz1['sub'];
$class=$roz2['class'];
$start=$roz3['start'];
$end=$roz4['end'];
// Loop through each file

  $tmpFilePath = $_FILES['file']['tmp_name'];

  //Make sure we have a file path
  
    $newFilePath = "./upload/" . $_FILES['file']['name'];
 
 

 move_uploaded_file($tmpFilePath, $newFilePath);
 
 
 $file = $newFilePath;
 $file_open = fopen($file,"r");

 while(($csv = fgetcsv($file_open, 1000, ",")) !== false)
 { 
	
	
  $sno= mysqli_real_escape_string($connection,$csv[0]);
  $question = mysqli_real_escape_string($connection,$csv[1]);
  $a=mysqli_real_escape_string($connection,$csv[2]);
  $b=mysqli_real_escape_string($connection,$csv[3]);
  $c=mysqli_real_escape_string($connection,$csv[4]);
  $d=mysqli_real_escape_string($connection,$csv[5]);
   $answer=mysqli_real_escape_string($connection,$csv[6]);
   
   

 mysqli_query($connection,"INSERT INTO qbank(sno,question,a,b,c,d,answer,examname,sub,class,start,end,ran) VALUES ('$sno','$question','$a','$b','$c','$d','$answer','$name','$sub','$class','$start','$end',$ran)");

 }
	?>
	
	
 
 

	<p class="text-success">ADDED Successfully&nbsp;&nbsp;<a href="review.php?ran=<?php echo $ran;?>" class="text-success"><u>GO BACK</u><?php
}
 
		
		
		
       
  
		
		
?>		
 
 
 
 
 
	
 <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>