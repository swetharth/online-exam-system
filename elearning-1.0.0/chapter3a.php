<?php 
session_start();

  if(!isset($_SESSION['uname'])){
   header("Location:login.php");
}
echo $_SESSION['uname'];        
	
	$uname=$_SESSION['uname'];
	
	
	
	include 'db1.php';
	
$sql="SELECT * from quiz WHERE username='$uname' AND marks>=15 AND quiznum=2";

$result=mysqli_query($connection,$sql);
  
  // Return the number of rows in result set
  $rowcount=mysqli_num_rows($result);
  
  if($rowcount==0)
	  
	  {
		  
		echo " Pass Level 2 to Unlock";  
		
		?><a href="chapter2a.php">click here </a> To Take Test Again
		<?php  
		  
	  }
	  else
	  {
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

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

<?php 

include 'db1.php';


 
$sql=mysqli_query($connection,"SELECT * FROM demo WHERE quiznum=3 ORDER BY RAND ( ) LIMIT 2 " );
$row=mysqli_fetch_array($sql);
 
	$sno= $row['sno'];
	$question=$row['question'];
	$optionA=$row['a'];
	 $optionB=$row['b'];
	 $optionC=$row['c'];
	 $optionD=$row['d'];
	
	 $answer=$row['answer'];
	 
	 
	?>


<div class="container mt-5">
<form action="chap3.php" method="post">
        <div class="d-flex justify-content-center row">
            <div class="col-md-10 col-lg-10">
                <div class="border">
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row justify-content-between align-items-center mcq">
                            </div>
                    </div>
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row align-items-center question-title">
                            
                            <h5 class="mt-1 ml-2"><?php echo '1.',$question?></p><br></h5>
							
							
                        </div><div class="ans ml-2">
						
						
						<input type="hidden" name="id" value="<?php echo $row['id'];?>">
	
	<input type="hidden" name="marks" value=0>
	<input type="hidden" name="counter" value=1>
	
	<input type="hidden" name="idt" value="">
	<input type="hidden" name="question" value="<?php echo $question?>">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionA?>"> <span><?php echo $optionA?></span>
</label>    
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionB?>"> <span><?php echo $optionB?></span>
</label></div>  <div class="ans ml-2">  
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionC?>"> <span><?php echo $optionC?></span>
</label>    
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionD?>"> <span><?php echo $optionD?></span>
</label> 
    
</div></div>
                    <div class="d-flex flex-row justify-content-between align-items-center p-3 bg-white"><button class="btn btn-primary border-success align-items-center btn-success" name="next" type="submit">Next<i class="fa fa-angle-right ml-2"></i></button></div>
                </div>
            </div>
        </div>
		</form>
    </div>
	
	
 <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
		  
		
		<?PHP  
		  
		  
	  }
	  ?>



	
	
