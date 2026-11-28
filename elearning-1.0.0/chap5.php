<?php 
session_start();

  if(!isset($_SESSION['uname'])){
   header("Location:login.php");
}
       
	$username=$_SESSION['uname'];     ?>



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
 if(isset($_POST['prev']))
   {
	   
	    
	    $idt=mysqli_real_escape_string($connection, $_POST['idt']);
	
	   		 
  $tt=mysqli_query($connection,"SELECT MAX(ID) FROM quiz WHERE username='$username'" );
 
   $rowtt=mysqli_fetch_array($tt);
  $idr =$rowtt[0];

$sqlr=mysqli_query($connection,"SELECT * FROM quiz WHERE id='$idt' AND username='$username'" );
	$rowr=mysqli_fetch_array($sqlr);

$id20=$rowr['id20']	;
	
	$sqlt=mysqli_query($connection,"SELECT * FROM demo WHERE id='$id20'");
	$rowt=mysqli_fetch_array($sqlt);  
	
	

?>
<div class="container mt-5">
<form action="chap5.php" method="post">
        <div class="d-flex justify-content-center row">
            <div class="col-md-10 col-lg-10">
                <div class="border">
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row justify-content-between align-items-center mcq">
                            </div>
                    </div>
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row align-items-center question-title">
                            
                            <h5 class="mt-1 ml-2"><?php echo '20.',$rowt['question'];?></p><br></h5>
							
							
                        </div><div class="ans ml-2">
						
		<input type="hidden" name="idt" value="<?php echo $idt;?>">				

	<input type="hidden" name="id" value="<?php echo $rowt['id'];?>">
	<input type="hidden" name="marks" value="<?php echo $marks;?>">
		<input type="hidden" name="question" value="<?php echo $rowt['question'];?>">
	<input type="hidden" name="counter" value=20>
<label class="radio"> <input type="radio" name="opt" value="<?php echo $rowt['a']?>" <?php if($rowt['a']==$rowr['opt20']){ echo "checked=checked";}  ?>> <span><?php echo $rowt['a']?></span>
</label>    
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $rowt['b']?>" <?php if($rowt['b']==$rowr['opt20']) { echo "checked=checked";} ?>> <span><?php echo $rowt['b']?></span>
</label> </div>   <div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $rowt['c']?>" <?php if($rowt['c']==$rowr['opt20']){ echo "checked=checked";}  ?>> <span><?php echo $rowt['a']?></span>
</label>    
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $rowt['d']?>" <?php if($rowt['d']==$rowr['opt20']) { echo "checked=checked";} ?>> <span><?php echo $rowt['b']?></span>
</label> 
</div></div>
                    <div class="d-flex flex-row justify-content-between align-items-center p-3 bg-white"><button class="btn btn-primary d-flex align-items-center btn-danger" type="submit" name="previous"><i class="fa fa-angle-left mt-1 mr-1"></i>&nbsp;previous</button><button class="btn btn-primary border-success align-items-center btn-success" name="next" type="submit">Next<i class="fa fa-angle-right ml-2"></i></button></div>
                </div>
            </div>
        </div>
		</form>
    </div><?php



   }
 
	 if(isset($_POST['final']))
   {

	   
	   $idt=mysqli_real_escape_string($connection, $_POST['idt']);
	 	
  $tt=mysqli_query($connection,"SELECT MAX(ID) FROM quiz WHERE username='$username'" );
 
   $rowtt=mysqli_fetch_array($tt);
  $idr =$rowtt[0];
$marks1=0;

$sqlr=mysqli_query($connection,"SELECT * FROM quiz WHERE id='$idt' AND username='$username'" );
	$rowr=mysqli_fetch_array($sqlr);  
for($i=1;$i<=20;$i++)
{

	if($rowr['crt'.$i]==$rowr['opt'.$i])
		
		{
			
			$marks1++;
		}
	else{
		
		
		$marks1=$marks1+0;
		
	}
}

	  
$sqll=mysqli_query($connection, "UPDATE quiz SET marks='$marks1' WHERE id='$idt'");


?><p class="text-success">TEST COMPLETED SUCCESSFULLY!!!  Your Marks are <?php echo $marks1;?> Out of 20 </p><button><a style="color:blue;" href="review.php?id=<?php echo $idt;?>">Review Your Exam</a> </button> 
<?php
		}	

		
 if (isset($_POST['next'])) {
	$counter=$_POST['counter']; 
	 
$idt=$_POST['idt']; 

$id=mysqli_real_escape_string($connection, $_POST['id']);
$marks=mysqli_real_escape_string($connection,$_POST['marks']);

$quest=mysqli_real_escape_string($connection,$_POST['question']);
if(isset($_POST['opt']))
{
$option=mysqli_real_escape_string($connection, $_POST['opt']);
}
else{
	$option="";
	
}

$sqla=mysqli_query($connection,"SELECT * FROM demo WHERE id='$id'" );
$row1 = mysqli_fetch_array($sqla);
$ans=mysqli_real_escape_string($connection,$row1['answer']);



if($counter==1)
{
	

// echo "INSERT INTO quiz(id$counter,q$counter,opt$counter,crt$counter)VALUES ('$id', '$quest', '$option','$ans')";
  $sqint=mysqli_query($connection, "INSERT INTO quiz(id$counter,q$counter,opt$counter,crt$counter,username,quiznum)VALUES ('$id', '$quest', '$option','$ans','$username',5)");

$idt = mysqli_insert_id($connection);

}

  

	else{
		


	$squp=mysqli_query($connection, "UPDATE quiz SET id$counter ='$id',q$counter='$quest',opt$counter='$option',crt$counter='$ans' WHERE id='$idt'");
		//echo "UPDATE quiz SET id$counter ='$id1',q$counter='$quest',opt$counter='$option',crt$counter='$ans'";
}



 if($option==$row1['answer'])
	 
	 {
		 $marks++;
		 
		 
		 }
		 $counter++;
		 
		 
		
		if($counter>20)
			
		
		{
			$tt=mysqli_query($connection,"SELECT MAX(ID) FROM quiz  WHERE username='$username'" );
 
   $rowtt=mysqli_fetch_array($tt);
  $idr =$rowtt[0];

   ?>
  
  
  
  
  
  
<div class="container mt-5">
<form action="chap5.php" method="post">
        <div class="d-flex justify-content-center row">
            <div class="col-md-10 col-lg-10">
                <div class="border">
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row justify-content-between align-items-center mcq">
                            </div>
                    </div>
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row align-items-center question-title">
                            
                           
							
                        </div><div class="ans ml-2">
						
						<p class="text-success">Please Click Submit button to Submit all your answers</p>
						
	
	
</div></div>
<input type="hidden" name="idr" value="<?php echo $idr?>">
   <input type="hidden" name="counter" value=21>
   <input type="hidden" name="idt" value="<?php echo $idt;?>">
<input type="hidden" name="marks" value="<?php echo $marks?>">
                    <div class="d-flex flex-row justify-content-between align-items-center p-3 bg-white"><button class="btn btn-primary d-flex align-items-center btn-danger" type="submit" name="prev"><i class="fa fa-angle-left mt-1 mr-1"></i>&nbsp;BACK</button><button class="btn btn-primary border-success align-items-center btn-success" name="final" type="submit">SUBMIT<i class="fa fa-angle-right ml-2"></i></button></div>
                </div>
            </div>
        </div>
		</form>
    </div>
   <?php
   
   
		}
	 else
	 {
		 
		 


		 
  $tt=mysqli_query($connection,"SELECT MAX(ID) FROM quiz WHERE username='$username'" );
 
   $rowtt=mysqli_fetch_array($tt);
  $idr =$rowtt[0];


$sqlr=mysqli_query($connection,"SELECT * FROM quiz WHERE id='$idt'AND username='$username'" );

	$rowr=mysqli_fetch_array($sqlr);
  $id1=$rowr['id1'];
  $id2=$rowr['id2'];
  $id3=$rowr['id3'];
  $id4=$rowr['id4'];
  $id5=$rowr['id5'];
    $id6=$rowr['id6'];
  $id7=$rowr['id7'];
  $id8=$rowr['id8'];
  $id9=$rowr['id9'];
  $id10=$rowr['id10'];
  $id11=$rowr['id11'];
  $id12=$rowr['id12'];
  $id13=$rowr['id13'];
  $id14=$rowr['id14'];
  $id15=$rowr['id15'];
    $id16=$rowr['id16'];
  $id17=$rowr['id17'];
  $id18=$rowr['id18'];
  $id19=$rowr['id19'];
  $id20=$rowr['id20'];
if(${'id'.$counter}=="")
	{

$sqlt=mysqli_query($connection,"SELECT * FROM demo WHERE id!='$id1'&&id!='$id2'&&id!='$id3'&&id!='$id4'&&id!='$id5'&&id!='$id6'&&id!='$id7'&&id!='$id8'&&id!='$id9'&&id!='$id10'&&id!='$id11'&&id!='$id12'&&id!='$id13'&&id!='$id14'&&id!='$id15'&&id!='$id16'&&id!='$id17'&&id!='$id18'&&id!='$id19'&&id!='$id20'&&quiznum=5 ORDER BY RAND ( ) LIMIT 20" );
$rowt=mysqli_fetch_array($sqlt);
 

 
	$snot= $rowt['sno'];
	$questiont=$rowt['question'];
	$optionAt=$rowt['a'];
	 $optionBt=$rowt['b'];
	 $optionCt=$rowt['c'];
	 $optionDt=$rowt['d'];
	 $answert=$rowt['answer'];
	?>
	
	

	
	
<div class="container mt-5">
<form action="chap5.php" method="post">
        <div class="d-flex justify-content-center row">
            <div class="col-md-10 col-lg-10">
                <div class="border">
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row justify-content-between align-items-center mcq">
                            </div>
                    </div>
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row align-items-center question-title">
                            
                            <h5 class="mt-1 ml-2"><?php echo $counter,'.',$questiont?></p><br></h5>
							
							
                        </div><div class="ans ml-2">
						
						
		<input type="hidden" name="idt" value="<?php echo $idt;?>">				
	<input type="hidden" name="id" value="<?php echo $rowt['id'];?>">
	<input type="hidden" name="marks" value="<?php echo $marks;?>">
		<input type="hidden" name="question" value="<?php echo $questiont?>">
	<input type="hidden" name="counter" value="<?php echo $counter;?>">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionAt?>"> <span><?php echo $optionAt?></span>
</label>    
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionBt?>"> <span><?php echo $optionBt?></span>
</label></div>  <div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionCt?>"> <span><?php echo $optionCt?></span>
</label>    
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionDt?>"> <span><?php echo $optionDt?></span>
</label>  
</div></div>
                    <div class="d-flex flex-row justify-content-between align-items-center p-3 bg-white"><button class="btn btn-primary d-flex align-items-center btn-danger" type="submit" name="previous"><i class="fa fa-angle-left mt-1 mr-1"></i>&nbsp;previous</button><button class="btn btn-primary border-success align-items-center btn-success" name="next" type="submit">Next<i class="fa fa-angle-right ml-2"></i></button></div>
                </div>
            </div>
        </div>
		</form>
    </div>
	
	
	
	

<?php		 
}
else{
	$sqlt=mysqli_query($connection,"SELECT * FROM demo WHERE id='${'id'.$counter}'");




$rowt=mysqli_fetch_array($sqlt);


 
	$snot= $rowt['sno'];
	$questiont=$rowt['question'];
	$optionAt=$rowt['a'];
	 $optionBt=$rowt['b'];
	 $optionCt=$rowt['c'];
	 $optionDt=$rowt['d'];
	 $answert=$rowt['answer'];
	?>

	



<div class="container mt-5">
<form action="chap5.php" method="post">
        <div class="d-flex justify-content-center row">
            <div class="col-md-10 col-lg-10">
                <div class="border">
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row justify-content-between align-items-center mcq">
                            </div>
                    </div>
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row align-items-center question-title">
                            
                            <h5 class="mt-1 ml-2"><?php echo $counter,'.',$questiont?></p><br></h5>
							
							
                        </div><div class="ans ml-2">
						
						<input type="hidden" name="idt" value="<?php echo $idt;?>">
						<input type="hidden" name="id" value="<?php echo $row['id'];?>">
	<input type="hidden" name="id" value="<?php echo $rowt['id'];?>">
	<input type="hidden" name="marks" value="<?php echo $marks;?>">
		<input type="hidden" name="question" value="<?php echo $questiont?>">
	<input type="hidden" name="counter" value="<?php echo $counter;?>">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionAt?>" <?php if($optionAt==$rowr['opt'.$counter]){ echo "checked=checked";}  ?>> <span><?php echo $optionAt?></span>
</label>    
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionBt?>" <?php if($rowr['opt'.$counter]==$optionBt){ echo "checked=checked";}  ?>> <span><?php echo $optionBt?></span>
</label> </div> <div class="ans ml-2">  
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionCt?>" <?php if($optionCt==$rowr['opt'.$counter]){ echo "checked=checked";}  ?>> <span><?php echo $optionCt?></span>
</label>    
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionDt?>" <?php if($rowr['opt'.$counter]==$optionDt){ echo "checked=checked";}  ?>> <span><?php echo $optionDt?></span>
</label> 
</div></div>
                    <div class="d-flex flex-row justify-content-between align-items-center p-3 bg-white"><button class="btn btn-primary d-flex align-items-center btn-danger" type="submit" name="previous"><i class="fa fa-angle-left mt-1 mr-1"></i>&nbsp;previous</button><button class="btn btn-primary border-success align-items-center btn-success" name="next" type="submit">Next<i class="fa fa-angle-right ml-2"></i></button></div></div>
            </div>
        </div>
		</form>
    </div>



<?php	
	
}

	 }
 }
 
 
 
 


 if (isset($_POST['previous'])) 
 
 {
	 $idt=$_POST['idt'];
	 
	 
$id=mysqli_real_escape_string($connection, $_POST['id']);
$marks=mysqli_real_escape_string($connection,$_POST['marks']);
$counter=$_POST['counter'];
$quest=mysqli_real_escape_string($connection,$_POST['question']);
if(isset($_POST['opt']))
{
$option=mysqli_real_escape_string($connection, $_POST['opt']);
}
else{
	$option="";
	
}

$sqla=mysqli_query($connection,"SELECT * FROM demo WHERE id='$id'" );
$row1 = mysqli_fetch_array($sqla);
$ans=mysqli_real_escape_string($connection,$row1['answer']);



$tt=mysqli_query($connection,"SELECT MAX(ID) FROM quiz WHERE username='$username'" );
 
   $rowtt=mysqli_fetch_array($tt);
  $idr =$rowtt[0];
  

if($counter==2)
{
	



 //echo "INSERT INTO quiz(id$counter,q$counter,opt$counter,crt$counter)VALUES ('$id', '$quest', '$option','$ans')";
  $sqint=mysqli_query($connection, "UPDATE quiz SET id$counter='$id',q$counter='$quest',opt$counter='$option',crt$counter='$ans' where id='$idt'");




 
$sqlss=mysqli_query($connection,"SELECT * FROM quiz WHERE id='$idt'" );

$rowss=mysqli_fetch_array($sqlss);
$id1= $rowss['id1'];
	
	$sqlst=mysqli_query($connection,"SELECT * FROM demo WHERE id='$id1'" );
	
	$rowst=mysqli_fetch_array($sqlst);

	$question=$rowst['question'];
	$optionA=$rowst['a'];
	 $optionB=$rowst['b'];
	 $optionC=$rowst['c'];
	 $optionD=$rowst['d'];
	 $answer=$rowst['answer'];
	 $counter--;
	 
	?>



<div class="container mt-5">
<form action="chap5.php" method="post">
        <div class="d-flex justify-content-center row">
            <div class="col-md-10 col-lg-10">
                <div class="border">
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row justify-content-between align-items-center mcq">
                            </div>
                    </div>
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row align-items-center question-title">
                            
                            <h5 class="mt-1 ml-2"><?php echo $counter,'.',$question?></p><br></h5>
							
							
                        </div><div class="ans ml-2">
						
						
						<input type="hidden" name="id" value="<?php echo $rowss['id1'];?>">
	<input type="hidden" name="idt" value="<?php echo $idt;?>">
	
	<input type="hidden" name="marks" value=0>
	<input type="hidden" name="counter" value=1>
	<input type="hidden" name="question" value="<?php echo $question?>">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionA?>" <?php if($optionA==$rowss['opt'.$counter]){ echo "checked=checked";}  ?>> <span><?php echo $optionA?></span>
</label>    
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionB?>" <?php if($rowss['opt'.$counter]==$optionB){ echo "checked=checked";}  ?>> <span><?php echo $optionB?></span>
</label></div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionC?>" <?php if($optionC==$rowss['opt'.$counter]){ echo "checked=checked";}  ?>> <span><?php echo $optionC?></span>
</label>    
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionD?>" <?php if($rowss['opt'.$counter]==$optionD){ echo "checked=checked";}  ?>> <span><?php echo $optionD?></span>
</label>    
</div></div>
                    <div class="d-flex flex-row justify-content-between align-items-center p-3 bg-white"></button><button class="btn btn-primary border-success align-items-center btn-success" name="next1" type="submit">Next<i class="fa fa-angle-right ml-2"></i></button></div>
                </div>
            </div>
        </div>
		</form>
    </div>



<?php

}
elseif($counter>2)
 
{
		
		
	
		
		$tt=mysqli_query($connection,"SELECT MAX(ID) FROM quiz WHERE username='$username'" );
 
   $rowtt=mysqli_fetch_array($tt);
  $idr =$rowtt[0];

	$squp=mysqli_query($connection, "UPDATE quiz SET id$counter ='$id',q$counter='$quest',opt$counter='$option',crt$counter='$ans' WHERE id='$idt'");
		//echo "UPDATE quiz SET id$counter ='$id1',q$counter='$quest',opt$counter='$option',crt$counter='$ans'";

//echo "UPDATE quiz SET id$counter ='$id',q$counter='$quest',opt$counter='$option',crt$counter='$ans' WHERE id='$idt'";


 if($option==$row1['answer'])
	 
	 {
		 $marks++;
		 
		 
		 }
		 $counter--;
		 
		 
		
		
 
		 
  $tt=mysqli_query($connection,"SELECT MAX(ID) FROM quiz  WHERE username='$username'" );
 
   $rowtt=mysqli_fetch_array($tt);
  $idr =$rowtt[0];


$sqlr=mysqli_query($connection,"SELECT * FROM quiz WHERE id='$idt'" );



	$rowr=mysqli_fetch_array($sqlr);
  $id1=$rowr['id1'];
  $id2=$rowr['id2'];
  $id3=$rowr['id3'];
  $id4=$rowr['id4'];
  $id5=$rowr['id5'];
    $id6=$rowr['id6'];
  $id7=$rowr['id7'];
  $id8=$rowr['id8'];
  $id9=$rowr['id9'];
  $id10=$rowr['id10'];
  $id11=$rowr['id11'];
  $id12=$rowr['id12'];
  $id13=$rowr['id13'];
  $id14=$rowr['id14'];
  $id15=$rowr['id15'];
    $id16=$rowr['id16'];
  $id17=$rowr['id17'];
  $id18=$rowr['id18'];
  $id19=$rowr['id19'];
  $id20=$rowr['id20'];

$sqlt=mysqli_query($connection,"SELECT * FROM demo WHERE id='${'id'.$counter}'" );
$rowt=mysqli_fetch_array($sqlt);
 

 
	$snot= $rowt['sno'];
	$questiont=$rowt['question'];
	$optionAt=$rowt['a'];
	 $optionBt=$rowt['b'];
	 $optionCt=$rowt['c'];
	 $optionDt=$rowt['d'];
	 $answert=$rowt['answer'];
	 
	 
	
	 
	 
	?>
<p>

<div class="container mt-5">
<form action="chap5.php" method="post">
        <div class="d-flex justify-content-center row">
            <div class="col-md-10 col-lg-10">
                <div class="border">
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row justify-content-between align-items-center mcq">
                            </div>
                    </div>
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row align-items-center question-title">
                            
                            <h5 class="mt-1 ml-2"><?php echo $counter,'.',$questiont?></p><br></h5>
							
							
                        </div><div class="ans ml-2">
						
						<input type="hidden" name="idt" value="<?php echo $idt?>">
						<input type="hidden" name="id" value="<?php echo $rowss['id1'];?>">
	
	<input type="hidden" name="id" value="<?php echo $rowt['id'];?>">
	<input type="hidden" name="marks" value="<?php echo $marks;?>">
		<input type="hidden" name="question" value="<?php echo $questiont?>">
	<input type="hidden" name="counter" value="<?php echo $counter;?>">

<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionAt?>" <?php if($optionAt==$rowr['opt'.$counter]){ echo "checked=checked";}  ?>> <span><?php echo $optionAt?></span>
</label>    
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionBt?>" <?php if($rowr['opt'.$counter]==$optionBt){ echo "checked=checked";}  ?>> <span><?php echo $optionBt?></span>
</label> </div>  <div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionCt?>" <?php if($optionCt==$rowr['opt'.$counter]){ echo "checked=checked";}  ?>> <span><?php echo $optionCt?></span>
</label>    
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionDt?>" <?php if($rowr['opt'.$counter]==$optionDt){ echo "checked=checked";}  ?>> <span><?php echo $optionDt?></span>
</label> 
</div></div>
                    <div class="d-flex flex-row justify-content-between align-items-center p-3 bg-white"><button class="btn btn-primary d-flex align-items-center btn-danger" type="submit" name="previous"><i class="fa fa-angle-left mt-1 mr-1"></i>&nbsp;previous</button><button class="btn btn-primary border-success align-items-center btn-success" name="next" type="submit">Next<i class="fa fa-angle-right ml-2"></i></button></div>
                </div>
            </div>
        </div>
		</form>
    </div>




<?php		 
}
 }
 
 
 if(isset($_POST['next1']))
 {
	 $idt=$_POST['idt'];
	 
	 $id=mysqli_real_escape_string($connection, $_POST['id']);
$marks=mysqli_real_escape_string($connection,$_POST['marks']);
$counter=$_POST['counter'];
$quest=mysqli_real_escape_string($connection,$_POST['question']);
if(isset($_POST['opt']))
{
$option=mysqli_real_escape_string($connection, $_POST['opt']);
}
else{
	$option="";
	
}

$sqla=mysqli_query($connection,"SELECT * FROM demo WHERE id='$id'" );
$row1 = mysqli_fetch_array($sqla);
$ans=mysqli_real_escape_string($connection,$row1['answer']);






		$tt=mysqli_query($connection,"SELECT MAX(ID) FROM quiz WHERE username='$username' " );
 
   $rowtt=mysqli_fetch_array($tt);
  $idr =$rowtt[0];

	$squp=mysqli_query($connection, "UPDATE quiz SET id$counter ='$id',q$counter='$quest',opt$counter='$option',crt$counter='$ans' WHERE id='$idt'");
		//echo "UPDATE quiz SET id$counter ='$id1',q$counter='$quest',opt$counter='$option',crt$counter='$ans'";



		  

 if($option==$row1['answer'])
	 
	 {
		 $marks++;
		 
		 
		 }
		 $counter++;
		 
		 
		
		if($counter>20)
		{
			$tt=mysqli_query($connection,"SELECT MAX(ID) FROM quiz WHERE username='$username' " );
 
   $rowtt=mysqli_fetch_array($tt);
  $idr =$rowtt[0];

   ?>
   
  
  
  
<div class="container mt-5">
<form action="chap5.php" method="post">
        <div class="d-flex justify-content-center row">
            <div class="col-md-10 col-lg-10">
                <div class="border">
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row justify-content-between align-items-center mcq">
                            </div>
                    </div>
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row align-items-center question-title">
                            
                            
							
							
                        </div><div class="ans ml-2">
						
						
						   <input type="hidden" name="idt" value="<?php echo $idt?>">
   
<input type="hidden" name="marks" value="<?php echo $marks?>">

   
</div></div>
                    <div class="d-flex flex-row justify-content-between align-items-center p-3 bg-white"><button class="btn btn-primary d-flex align-items-center btn-danger" type="submit" name="previous"><i class="fa fa-angle-left mt-1 mr-1"></i>&nbsp;previous</button><button class="btn btn-primary border-success align-items-center btn-success" name="final" type="submit">SUBMIT<i class="fa fa-angle-right ml-2"></i></button></div>
                </div>
            </div>
        </div>
		</form>
    </div>
	
   <?php
   
   
		}
	 else
	 {
		 
  $tt=mysqli_query($connection,"SELECT MAX(ID) FROM quiz WHERE username='$username'" );
 
   $rowtt=mysqli_fetch_array($tt);
  $idr =$rowtt[0];


$sqlr=mysqli_query($connection,"SELECT * FROM quiz WHERE id='$idt'" );

	$rowr=mysqli_fetch_array($sqlr);
  $id1=$rowr['id1'];
  $id2=$rowr['id2'];
  $id3=$rowr['id3'];
  $id4=$rowr['id4'];
  $id5=$rowr['id5'];
    $id6=$rowr['id6'];
  $id7=$rowr['id7'];
  $id8=$rowr['id8'];
  $id9=$rowr['id9'];
  $id10=$rowr['id10'];
  $id11=$rowr['id11'];
  $id12=$rowr['id12'];
  $id13=$rowr['id13'];
  $id14=$rowr['id14'];
  $id15=$rowr['id15'];
    $id16=$rowr['id16'];
  $id17=$rowr['id17'];
  $id18=$rowr['id18'];
  $id19=$rowr['id19'];
  $id20=$rowr['id20'];
if(${'id'.$counter}=="")
	{

$sqlt=mysqli_query($connection,"SELECT * FROM demo WHERE id!='$id1'&&id!='$id2'&&id!='$id3'&&id!='$id4'&&id!='$id5'&&id!='$id6'&&id!='$id7'&&id!='$id8'&&id!='$id9'&&id!='$id10'&&id!='$id11'&&id!='$id12'&&id!='$id13'&&id!='$id14'&&id!='$id15'&&id!='$id16'&&id!='$id17'&&id!='$id18'&&id!='$id19'&&id!='$id20'&&quiznum=5 ORDER BY RAND ( ) LIMIT 20" );
$rowt=mysqli_fetch_array($sqlt);
 

 
	$snot= $rowt['sno'];
	$questiont=$rowt['question'];
	$optionAt=$rowt['a'];
	 $optionBt=$rowt['b'];
	 	$optionCt=$rowt['c'];
	 $optionDt=$rowt['d'];
	 $answert=$rowt['answer'];
	?>


<div class="container mt-5">
<form action="chap5.php" method="post">
        <div class="d-flex justify-content-center row">
            <div class="col-md-10 col-lg-10">
                <div class="border">
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row justify-content-between align-items-center mcq">
                            </div>
                    </div>
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row align-items-center question-title">
                            
                            <h5 class="mt-1 ml-2"><?php echo $counter,'.',$questiont?></p><br></h5>
							
							
                        </div><div class="ans ml-2">
						<input type="hidden" name="idt" value="<?php echo $idt?>">
						
						<input type="hidden" name="id" value="<?php echo $rowss['id1'];?>">
	
	<input type="hidden" name="id" value="<?php echo $rowt['id'];?>">
	<input type="hidden" name="marks" value="<?php echo $marks;?>">
		<input type="hidden" name="question" value="<?php echo $questiont?>">
	<input type="hidden" name="counter" value="<?php echo $counter;?>">

<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionAt?>" <?php if($optionAt==$rowr['opt'.$counter]){ echo "checked=checked";}  ?>> <span><?php echo $optionAt?></span>
</label>    
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionBt?>" <?php if($rowr['opt'.$counter]==$optionBt){ echo "checked=checked";}  ?>> <span><?php echo $optionBt?></span>
</label></div>   <div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionCt?>" <?php if($optionCt==$rowr['opt'.$counter]){ echo "checked=checked";}  ?>> <span><?php echo $optionCt?></span>
</label>    
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionDt?>" <?php if($rowr['opt'.$counter]==$optionDt){ echo "checked=checked";}  ?>> <span><?php echo $optionDt?></span>
</label> 
</div></div>
                    <div class="d-flex flex-row justify-content-between align-items-center p-3 bg-white"><button class="btn btn-primary d-flex align-items-center btn-danger" type="submit" name="previous"><i class="fa fa-angle-left mt-1 mr-1"></i>&nbsp;previous</button><button class="btn btn-primary border-success align-items-center btn-success" name="next" type="submit">Next<i class="fa fa-angle-right ml-2"></i></button></div>
                </div>
            </div>
        </div>
		</form>
    </div>
	
	





<?php		 
}

	else{
	$sqlt=mysqli_query($connection,"SELECT * FROM demo WHERE id='${'id'.$counter}'");




$rowt=mysqli_fetch_array($sqlt);
 

 
	$snot= $rowt['sno'];
	$questiont=$rowt['question'];
	$optionAt=$rowt['a'];
	 $optionBt=$rowt['b'];
	 	$optionCt=$rowt['c'];
	 $optionDt=$rowt['d'];
	 $answert=$rowt['answer'];
	?>
<div class="container mt-5">
<form action="chap5.php" method="post">
        <div class="d-flex justify-content-center row">
            <div class="col-md-10 col-lg-10">
                <div class="border">
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row justify-content-between align-items-center mcq">
                            </div>
                    </div>
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row align-items-center question-title">
                            
                            <h5 class="mt-1 ml-2"><?php echo $counter,'.',$questiont?></p><br></h5>
							
							
                        </div><div class="ans ml-2">
						
						
						<input type="hidden" name="id" value="<?php echo $rowss['id1'];?>">
	<input type="hidden" name="idt" value="<?php echo $idt;?>">
	
	<input type="hidden" name="id" value="<?php echo $rowt['id'];?>">
	<input type="hidden" name="marks" value="<?php echo $marks;?>">
		<input type="hidden" name="question" value="<?php echo $questiont?>">
	<input type="hidden" name="counter" value="<?php echo $counter;?>">

<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionAt?>" <?php if($optionAt==$rowr['opt'.$counter]){ echo "checked=checked";}  ?>> <span><?php echo $optionAt?></span>
</label>    
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionBt?>" <?php if($rowr['opt'.$counter]==$optionBt){ echo "checked=checked";}  ?>> <span><?php echo $optionBt?></span>
</label> </div>  <div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionCt?>" <?php if($optionCt==$rowr['opt'.$counter]){ echo "checked=checked";}  ?>> <span><?php echo $optionCt?></span>
</label>    
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="<?php echo $optionDt?>" <?php if($rowr['opt'.$counter]==$optionDt){ echo "checked=checked";}  ?>> <span><?php echo $optionDt?></span>
</label>  
</div></div>
                    <div class="d-flex flex-row justify-content-between align-items-center p-3 bg-white"><button class="btn btn-primary d-flex align-items-center btn-danger" type="submit" name="previous"><i class="fa fa-angle-left mt-1 mr-1"></i>&nbsp;previous</button><button class="btn btn-primary border-success align-items-center btn-success" name="next" type="submit">Next<i class="fa fa-angle-right ml-2"></i></button></div>
                </div>
            </div>
        </div>
		</form>
    </div><?php	
	
}
	
	
	
}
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