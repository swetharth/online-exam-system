<?php 
session_start();

  if(!isset($_SESSION['uname'])){
   header("Location:login.php");
}
    $id= $_GET["id"];  
	$username=$_SESSION['uname'];   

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
	

	$tt=mysqli_query($connection,"SELECT * FROM quiz WHERE username='$username' AND id='$id'" );
 
   $rowtt=mysqli_fetch_array($tt);
   
   
   for($i=1;$i<=20;$i++)
	   
	   {
        $quest  =$rowtt['q'.$i];
		
		$correct=$rowtt['crt'.$i];
		$opt=$rowtt['opt'.$i];
   
	   ?>
	   
	  <div class="container mt-5">

        <div class="d-flex justify-content-center row">
            <div class="col-md-10 col-lg-10">
                <div class="border">
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row justify-content-between align-items-center mcq">
                            </div>
                    </div>
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row align-items-center question-title">
                            
                            <h5 class="mt-1 ml-2"><?php echo $i,'.',$quest?></p><br></h5>
							
							
                        </div><div class="ans ml-2">
						
						<P class="text-success"> Correct answer ->&nbsp;&nbsp;  <?php echo $correct;?> </p>
      <P class="text-primary"> Your answer ->&nbsp;&nbsp;  <?php echo $opt;?> </p>						
					
   
</div></div>
                </div>
            </div>
        </div>
		</form>
    </div><?php 
	   
	  
		   
		   
		   
	   
   } $q = $rowtt['quiznum'];
   
     if($rowtt['marks']>=15)
		   {
			   
			
	   
	   ?>
		   <p class="text-success"> You have Passed chapter<?php echo $q;?> and chapter<?php echo $q+1;?> is unlocked for you.<a href="chapter<?php echo $q+1;?>.php"> go to chapter<?php echo $q+1;?></a></p>
	  <?php }
	else
	{?>

		<p class="text-danger"> You have Failed chapter<?php echo $q;?> <a href="chapter<?php echo $q;?>.php">Attempt again</a></p>
		
	<?php	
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