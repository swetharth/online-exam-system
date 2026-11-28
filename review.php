  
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
	margin-top:10%;
	
  background:lightblue;
}

 #thin {
            border-color: green;
            border-bottom-style: solid;
            border-bottom-width: thin;
        }
</style>
 <?php 
 
 $ran= $_GET['ran'];  
 
 
 include 'db1.php';
 
 $tt=mysqli_query($connection,"SELECT * FROM qbank  WHERE ran='$ran'" );
       
	   $t=mysqli_query($connection,"SELECT * FROM qbank  WHERE ran='$ran'" );
       
	   $row1=mysqli_fetch_array($t)?>
	   
	   <center><h2><?php echo $row1['sub'];?>&nbsp;&nbsp;<?php echo $row1['examname'];?></h2></center>
 <form action="addbulk.php" method ="post" enctype="multipart/form-data">
 <input type="hidden"  name="ran" value="<?php echo $ran; ?>">
 
 <input type="file" class="btn btn-success" name="file">
  <input type="submit" class="btn btn-success" name="submit">
 
 </form>
 <BR>
 <BR>
 <a href="addq.php?ran=<?php echo $ran;?>"><button type="button" class="btn btn-success">ADD QUESTION</button> </a>
	<?php 
	while($row=mysqli_fetch_array($tt))
	{
		  $imgq=$row['imgq'];
		  $ima=$row['ima'];
		  $imb=$row['imb'];
		  $imc=$row['imc'];
		  $imd=$row['imd'];
		  
	
		  ?>

		 <div id="thin">
		<?php
		
		echo $row['sno'].$row['question'];?><br>
		
		<?php if($imgq=='./upload/'or $imgq=='')
		{
		}else{?>
		
		<img src="<?php echo $imgq; ?>" width="500" height="150"> <br>
	<?php	}?>
	<?php echo "A.".$row['a'];?><BR>
	<?php if($ima=='./upload/' or $ima=='')
		{
			
		}else
		{?>
		
		<img src="<?php echo $ima; ?>" width="500" height="150"> <br>
	<?php	}?>
		<?php echo "B.".$row['b'];?><BR>
		<?php if($imb=='./upload/' or $imb=='')
		{
			
		}
		else{?>
		
		<img src="<?php echo $imb; ?>" width="500" height="150"> <br>
	<?php	}?>
	    <?php echo "C.".$row['c'];?><BR>
		<?php if($imc=='./upload/' or $imc=='')
		{
		}else{?>
		
		<img src="<?php echo $imc; ?>" width="500" height="150"> <br>
	<?php	}?>
		<?php echo "D.".$row['d'];?><BR>
		<?php if($imd=='./upload/'or $imd=='')
		{
		}else{?>
		
		<img src="<?php echo $imd; ?>" width="500" height="150"> <br>
	<?php	}?>
		
		<?php $id=$row['id'];
		echo "CORRECT ANSWER:".$row['answer'];?><a href="edit.php?id=<?php echo $id; ?>"><BR><button type="button" class="btn btn-success"> <i class='fas fa-pen' style='font-size:12px'></i></button></a><a href="#" Onclick="confirmation1(<?php echo $row['id']?>)"><button type="button" class="btn btn-danger"><i class="fa fa-trash" aria-hidden="true"></i></button></a><br>
		
		
		
		
       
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
  	
 <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>