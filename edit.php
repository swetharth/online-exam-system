 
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
 
 $id= $_GET["id"];  
 
 
 include 'db1.php';
 
 $tt=mysqli_query($connection,"SELECT * FROM qbank  WHERE id='$id'" );
       
	  
       
	   $row1=mysqli_fetch_array($tt);
	   
 
    
if(isset($_POST['update']))
{
	$qn=$_POST['qt'];
	$a= $_POST['a1'];
	$b=$_POST['b1'];
	$c=$_POST['c1'];
	$d=$_POST['d1'];
	$ans=$_POST['ans'];
		$target_dir = "upload/";
 

 $filename = $_FILES['imgq']['name'];
 $filename1 = $_FILES['ima']['name'];
 $filename2 = $_FILES['imb']['name'];
 $filename3 = $_FILES['imc']['name'];
 $filename4 = $_FILES['imd']['name'];
 
 
 

// Loop through each file

  $tmpFilePath = $_FILES['imgq']['tmp_name'];
  $tmpFilePath1 = $_FILES['ima']['tmp_name'];
  $tmpFilePath2 = $_FILES['imb']['tmp_name'];
  $tmpFilePath3 = $_FILES['imc']['tmp_name'];
  $tmpFilePath4 = $_FILES['imd']['tmp_name'];

  //Make sure we have a file path
  
    $newFilePath = "./upload/" . $_FILES['imgq']['name'];
	$newFilePath1 = "./upload/" . $_FILES['ima']['name'];
	$newFilePath2 = "./upload/" . $_FILES['imb']['name'];
	$newFilePath3 = "./upload/" . $_FILES['imc']['name'];
	$newFilePath4 = "./upload/" . $_FILES['imd']['name'];
 
 
 
 move_uploaded_file($tmpFilePath, $newFilePath);
 move_uploaded_file($tmpFilePath1, $newFilePath1);
 move_uploaded_file($tmpFilePath2, $newFilePath2);
 move_uploaded_file($tmpFilePath3, $newFilePath3);
 move_uploaded_file($tmpFilePath4, $newFilePath4);
	if(empty($filename))
	{
		$newFilePath=$row1['imgq'];
	}
	
	if(empty($filename1))
	{
		$newFilePath1=$row1['ima'];
	}
	
	if(empty($filename2))
	{
		$newFilePath2=$row1['imb'];
	}
	if(empty($filename3))
	{
		$newFilePath3=$row1['imc'];
		
		}
		
		if(empty($filename4))
	{
		$newFilePath4=$row1['imd'];
	}

 $tt=mysqli_query($connection,"UPDATE qbank SET question='$qn',a='$a',b='$b',c='$c',d='$d',answer='$ans',imgq='$newFilePath',ima='$newFilePath1',imb='$newFilePath2',imc='$newFilePath3',imd='$newFilePath4' WHERE id='$id'");
 
 //$tt=mysqli_query($connection,"INSERT INTO qbank (question,a,b,c,d,answer,ran,imgq,ima,imb,imc,imd)
//VALUES ('$qn','$a','$b','$c','$d','$ans','$ran','$newFilePath','$newFilePath1','$newFilePath2','$newFilePath3','$newFilePath4')");
  $t=mysqli_query($connection,"SELECT * FROM qbank  WHERE id='$id'" );
  $rowt=mysqli_fetch_array($t);

	?>
	
	
 
 <p class="text-success">Updated Successfully&nbsp;&nbsp;<a href="review.php?ran=<?php echo $rowt['ran'];?>" class="text-success"><u>GO BACK</u></a></p>
 <?php
 
}
 
		
		
		
       
  
		
		
?>		
 
 
 
 
 
 
 <form action="" method="post" enctype="multipart/form-data">
        
                           
                            <h4 class="mt-1 ml-2">Question:<input type="text" name="qt" placeholder="Type question here" value="<?php echo $row1['question'];?>"></h4><?php if($row1['imgq']=='./upload/' or $row1['imgq']=='')
		{
			
		}else
		{?>
		
		<img src="<?php echo $row1['imgq']; ?>" width="1000" height="150"> <br>
	<?php	}?>	<div class="file btn btn-lg btn-primary"><i class="bi bi-images"></i>
							<input type="file" name="imgq" accept="image/*"></div>
							
						
                      
						
		 <br><br>
		<b> A)</b><input name="a1" type="text"  placeholder="add option A" value="<?php echo $row1['a'];?>"><div class="file btn btn-lg btn-primary"><i class="bi bi-images"></i>
							<input type="file" name="ima" accept="image/*"></div><br>
							
  

<b>B)</b><input name="b1" type="text" placeholder="add option B" value="<?php echo $row1['b'];?>"><div class="file btn btn-lg btn-primary"><i class="bi bi-images"></i>
							<input type="file" name="imb" accept="image/*"></div><br>
							
  
						
		 <b>C)</b><input type="text" name="c1" placeholder="add option C" value="<?php echo $row1['c'];?>"><div class="file btn btn-lg btn-primary"><i class="bi bi-images"></i>
							<input type="file" name="imc" accept="image/*"></div><br>
							
  


<b>D)</b> <input type="text" name="d1" placeholder="add option D" value="<?php echo $row1['d'];?>"><div class="file btn btn-lg btn-primary"><i class="bi bi-images"></i>
							<input type="file" name="imd" accept="image/*"></div><br>
							
  <br><br>

						
<b>CORRECR ANSWER:</b> <input type="text" name="ans"  value=<?php echo $row1['answer']; ?>>
                 <input type="submit" name="update" value="ADD" >
         
		</form>
	
		
		
		
	
 <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>