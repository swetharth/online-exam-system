
  <?php 
session_start();

   include 'db1.php';
  if(!isset($_SESSION['uname'])){
   header("Location:login.php");


}
 include 'time2.php';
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
		
		

.hlo{
display:block;	
}



</style>
<?php 


	date_default_timezone_set('Asia/Kolkata'); 
$dat=date("h:i");




include'db1.php';






if (isset($_POST['next1'])) 
{
$ran=$_POST['ran']; 

$as=mysqli_query($connection,"SELECT * FROM qbank  WHERE ran='$ran'");
       
$rowas=mysqli_fetch_array($as);





	$id1=$_POST['id1']; 
	$id2=$_POST['id2']; 
	$id3=$_POST['id3']; 
	$id4=$_POST['id4']; 
	$id5=$_POST['id5']; 
	$id6=$_POST['id6']; 
	$id7=$_POST['id7']; 
	$id8=$_POST['id8']; 
	$id9=$_POST['id9']; 
	$id10=$_POST['id10']; 
	$id11=$_POST['id11']; 
	$id12=$_POST['id12']; 
	$id13=$_POST['id13']; 
	$id14=$_POST['id14']; 
	$id15=$_POST['id15']; 
	$id16=$_POST['id16']; 
	$id17=$_POST['id17']; 
	$id18=$_POST['id18']; 
	$id19=$_POST['id19']; 
	$id20=$_POST['id20']; 
	
	
	
	
	
	$counter=$_POST['counter']; 
	
	
	
	
	
	for($j=1;$j<=20;$j++)
		
		{
			$p=mysqli_query($connection,"SELECT * FROM qbank  WHERE id=${'id'.$j}" );
       
	  $rows=mysqli_fetch_array($p);
	  
	  ${'a'.$j}=mysqli_escape_string($connection,$rows['a']);
	   ${'b'.$j}=mysqli_escape_string($connection,$rows['b']);
	    ${'c'.$j}=mysqli_escape_string($connection,$rows['c']);
		 ${'d'.$j}=mysqli_escape_string($connection,$rows['d']);
		 ${'qt'.$j}=mysqli_escape_string($connection,$rows['question']);
		  ${'ans'.$j}=mysqli_escape_string($connection,$rows['answer']);
		${'imgq'.$j}=mysqli_escape_string($connection,$rows['imgq']);
		${'ima'.$j}=mysqli_escape_string($connection,$rows['ima']);
		${'imb'.$j}=mysqli_escape_string($connection,$rows['imb']);
		${'imc'.$j}=mysqli_escape_string($connection,$rows['imc']);
		${'imd'.$j}=mysqli_escape_string($connection,$rows['imd']);
       	
			
		}
	
	

	 

if(isset($_POST['opt']))
{
	$option=mysqli_real_escape_string($connection, $_POST['opt']);
}
else{
	$option="";
	
}
	
	

                     


 $qz=mysqli_query($connection,"SELECT * FROM quiz  WHERE username='$uname' and ran='$ran'");
	   $roz=mysqli_fetch_array($qz);


mysqli_query($connection,"UPDATE quiz SET opt$counter='$option' WHERE username='$uname' and ran='$ran'");

 
	$counter++;
		
?>	


<style>
.hlo{
  display:block;
}
	</style>	
	<?php

?>
			<div class="row">
<div class="hlo">
<div class="col-sm-9" style="position:absolute;top:0">

<form action="#" method="post">
        <div class="d-flex justify-content-center row">
            <div class="col-md-10 col-lg-10">
                <div class="border">
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row justify-content-between align-items-center mcq">
                            </div>
                    </div>
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row align-items-center question-title">
                             <h5 class="mt-1 ml-2"><?php echo $counter.${'qt'.$counter};?></p><?php if(${'imgq'.$counter}=='./upload/'or ${'imgq'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imgq'.$counter}; ?>" width="800" height="150"> <br>
	<?php	}?><br></h5>
							
							
                        </div><div class="ans ml-2">
						
	<input type="hidden" name="counter" value="<?php echo $counter; ?>">
	
	<input type="hidden" name="ran" value="<?php echo $ran; ?>">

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
 <label class="radio"> <input type="radio" name="opt" value="A" <?php if('A'==$roz['opt'.$counter]){ echo "checked=checked";}  ?> > <span><?php echo ${'a'.$counter}?></span>
</label>  <?php if(${'ima'.$counter}=='./upload/'or ${'ima'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'ima'.$counter}; ?>" width="800" height="150"> <br>
	<?php	}?>  
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="B" <?php if('B'==$roz['opt'.$counter]){ echo "checked=checked";}  ?>  > <span><?php echo ${'b'.$counter}?></span>
</label><?php if(${'imb'.$counter}=='./upload/'or ${'imb'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imb'.$counter}; ?>" width="800" height="150"> <br>
	<?php	}?> </div>   <div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="C" <?php if('C'==$roz['opt'.$counter]){ echo "checked=checked";}  ?>  > <span><?php echo ${'c'.$counter}?></span>
</label>   <?php if(${'imc'.$counter}=='./upload/'or ${'imc'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imc'.$counter}; ?>" width="800" height="150"> <br>
	<?php	}?> 
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="D" <?php if('D'==$roz['opt'.$counter]){ echo "checked=checked";}  ?>  > <span><?php echo ${'d'.$counter}?></span>
</label> <?php if(${'imd'.$counter}=='./upload/'or ${'imd'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imd'.$counter}; ?>" width="800" height="150"> <br>
	<?php	}?>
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

	 <a class="cell cell-1" href="quiz4.php?id=<?php echo $roz['id'.$i];?>&counter=<?php echo $i;?>&ran=<?php echo $ran;?>&id1=<?php echo $id1;?>&id2=<?php echo $id2;?>&id3=<?php echo $id3;?>&id4=<?php echo $id4;?>&id5=<?php echo $id5;?>&id6=<?php echo $id6;?>&id7=<?php echo $id7;?>&id8=<?php echo $id8;?>&id9=<?php echo $id9;?>&id10=<?php echo $id10;?>&id11=<?php echo $id11;?>&id12=<?php echo $id12;?>&id13=<?php echo $id13;?>&id14=<?php echo $id14;?>&id15=<?php echo $id15;?>&id16=<?php echo $id16;?>&id17=<?php echo $id17;?>&id18=<?php echo $id18;?>&id19=<?php echo $id19;?>&id20=<?php echo $id20;?>"> <?php echo $i;?></a>
	  <?php
}
else
{
?>
	<a class="cell cell-2" href="quiz4.php?id=<?php echo $roz['id'.$i];?>&counter=<?php echo $i;?>&ran=<?php echo $ran;?>&id1=<?php echo $id1;?>&id2=<?php echo $id2;?>&id3=<?php echo $id3;?>&id4=<?php echo $id4;?>&id5=<?php echo $id5;?>&id6=<?php echo $id6;?>&id7=<?php echo $id7;?>&id8=<?php echo $id8;?>&id9=<?php echo $id9;?>&id10=<?php echo $id10;?>&id11=<?php echo $id11;?>&id12=<?php echo $id12;?>&id13=<?php echo $id13;?>&id14=<?php echo $id14;?>&id15=<?php echo $id15;?>&id16=<?php echo $id16;?>&id17=<?php echo $id17;?>&id18=<?php echo $id18;?>&id19=<?php echo $id19;?>&id20=<?php echo $id20;?>"><?php echo $i;?></a> <?php
}



}?>
</div>
</div>
</div>




<?php

	}
	










	
if (isset($_POST['previous'])) {
	
	?>
	
	  <style>
	   
	   .hlo{
display:block;	
}
</style>
<?php
	$ran=$_POST['ran']; 
	$as=mysqli_query($connection,"SELECT * FROM qbank  WHERE ran='$ran'");
       
$rowas=mysqli_fetch_array($as);



	$id1=$_POST['id1']; 
	$id2=$_POST['id2']; 
	$id3=$_POST['id3']; 
	$id4=$_POST['id4']; 
	$id5=$_POST['id5']; 
	$id6=$_POST['id6']; 
	$id7=$_POST['id7']; 
	$id8=$_POST['id8']; 
	$id9=$_POST['id9']; 
	$id10=$_POST['id10']; 
	$id11=$_POST['id11']; 
	$id12=$_POST['id12']; 
	$id13=$_POST['id13']; 
	$id14=$_POST['id14']; 
	$id15=$_POST['id15']; 
	$id16=$_POST['id16']; 
	$id17=$_POST['id17']; 
	$id18=$_POST['id18']; 
	$id19=$_POST['id19']; 
	$id20=$_POST['id20']; 
	$counter=$_POST['counter']; 
	

	
		for($j=1;$j<=20;$j++)
		
		{
			$p=mysqli_query($connection,"SELECT * FROM qbank  WHERE id=${'id'.$j}" );
       
$p=mysqli_query($connection,"SELECT * FROM qbank  WHERE id=${'id'.$j}" );
       
	  $rows=mysqli_fetch_array($p);
	  ${'qt'.$j}= mysqli_escape_string($connection,$rows['question']);
	  ${'a'.$j}=mysqli_escape_string($connection,$rows['a']);
	   ${'b'.$j}=mysqli_escape_string($connection,$rows['b']);
	    ${'c'.$j}=mysqli_escape_string($connection,$rows['c']);
		 ${'d'.$j}=mysqli_escape_string($connection,$rows['d']);
		  ${'ans'.$j}=mysqli_escape_string($connection,$rows['answer']);
		${'imgq'.$j}=mysqli_escape_string($connection,$rows['imgq']);
		${'ima'.$j}=mysqli_escape_string($connection,$rows['ima']);
		${'imb'.$j}=mysqli_escape_string($connection,$rows['imb']);
		${'imc'.$j}=mysqli_escape_string($connection,$rows['imc']);
		${'imd'.$j}=mysqli_escape_string($connection,$rows['imd']);
			
		}
	
	 

if(isset($_POST['opt']))
{
	$option=mysqli_real_escape_string($connection, $_POST['opt']);
}
else{
	$option="";
	
}



mysqli_query($connection,"UPDATE quiz SET opt$counter='$option' WHERE username='$uname' and ran='$ran'");


$counter--;
 
		
		  $qz=mysqli_query($connection,"SELECT * FROM quiz  WHERE username='$uname' and ran='$ran'");
	   $roz=mysqli_fetch_array($qz);
		 
	
		 if($counter==1)
		 {
			 
			 ?>
		
	
			 <div class="row">
<div class="hlo" >
<div class="col-sm-9" style="position:absolute;top:0">

<form action="#" method="post">
        <div class="d-flex justify-content-center row">
            <div class="col-md-10 col-lg-10">
                <div class="border">
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row justify-content-between align-items-center mcq">
                            </div>
                    </div>
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row align-items-center question-title">
                            
                             <h5 class="mt-1 ml-2"><?php echo $counter.${'qt'.$counter};?></p><?php if(${'imgq'.$counter}=='./upload/'or ${'imgq'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imgq'.$counter}; ?>" width="800" height="150"> <br>
	<?php	}?><br></h5>
							
							
                        </div><div class="ans ml-2">
						
	<input type="hidden" name="counter" value="<?php echo $counter; ?>">
	
	<input type="hidden" name="ran" value="<?php echo $ran; ?>">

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
 <label class="radio"> <input type="radio" name="opt" value="A" <?php if('A'==$roz['opt'.$counter]){ echo "checked=checked";}  ?> > <span><?php echo ${'a'.$counter}?></span>
</label>  <?php if(${'ima'.$counter}=='./upload/'or ${'ima'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'ima'.$counter}; ?>" width="800" height="150"> <br>
	<?php	}?>  
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="B" <?php if('B'==$roz['opt'.$counter]){ echo "checked=checked";}  ?>  > <span><?php echo ${'b'.$counter}?></span>
</label><?php if(${'imb'.$counter}=='./upload/'or ${'imb'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imb'.$counter}; ?>" width="800" height="150"> <br>
	<?php	}?> </div>   <div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="C" <?php if('C'==$roz['opt'.$counter]){ echo "checked=checked";}  ?>  > <span><?php echo ${'c'.$counter}?></span>
</label>   <?php if(${'imc'.$counter}=='./upload/'or ${'imc'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imc'.$counter}; ?>" width="800" height="150"> <br>
	<?php	}?> 
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="D" <?php if('D'==$roz['opt'.$counter]){ echo "checked=checked";}  ?>  > <span><?php echo ${'d'.$counter}?></span>
</label> <?php if(${'imd'.$counter}=='./upload/'or ${'imd'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imd'.$counter}; ?>" width="800" height="150"> <br>
	<?php	}?>
</div></div>
                     <div class="d-flex flex-row justify-content-between align-items-center p-3 bg-white"><button class="btn btn-primary border-success align-items-center btn-success" name="next1" type="submit">Next<i class="fa fa-angle-right ml-2"></i></button></div>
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

	 <a class="cell cell-1" href="quiz4.php?id=<?php echo $roz['id'.$i];?>&counter=<?php echo $i;?>&ran=<?php echo $ran;?>&id1=<?php echo $id1;?>&id2=<?php echo $id2;?>&id3=<?php echo $id3;?>&id4=<?php echo $id4;?>&id5=<?php echo $id5;?>&id6=<?php echo $id6;?>&id7=<?php echo $id7;?>&id8=<?php echo $id8;?>&id9=<?php echo $id9;?>&id10=<?php echo $id10;?>&id11=<?php echo $id11;?>&id12=<?php echo $id12;?>&id13=<?php echo $id13;?>&id14=<?php echo $id14;?>&id15=<?php echo $id15;?>&id16=<?php echo $id16;?>&id17=<?php echo $id17;?>&id18=<?php echo $id18;?>&id19=<?php echo $id19;?>&id20=<?php echo $id20;?>"> <?php echo $i;?></a>
	  <?php
}
else
{
?>
	<a class="cell cell-2" href="quiz4.php?id=<?php echo $roz['id'.$i];?>&counter=<?php echo $i;?>&ran=<?php echo $ran;?>&id1=<?php echo $id1;?>&id2=<?php echo $id2;?>&id3=<?php echo $id3;?>&id4=<?php echo $id4;?>&id5=<?php echo $id5;?>&id6=<?php echo $id6;?>&id7=<?php echo $id7;?>&id8=<?php echo $id8;?>&id9=<?php echo $id9;?>&id10=<?php echo $id10;?>&id11=<?php echo $id11;?>&id12=<?php echo $id12;?>&id13=<?php echo $id13;?>&id14=<?php echo $id14;?>&id15=<?php echo $id15;?>&id16=<?php echo $id16;?>&id17=<?php echo $id17;?>&id18=<?php echo $id18;?>&id19=<?php echo $id19;?>&id20=<?php echo $id20;?>"><?php echo $i;?></a> <?php
}



}?>
</div>
</div>
</div>
			 
			 
			 
			 
			 
			 
		 
			<?php 
			
		 }
 
		 
		 else{
		 
		 
		 include'db1.php';
		 
		 
		 ?>

	
		 		<div class="row">
<div class="hlo" >
<div class="col-sm-9" style="position:absolute;top:0">

<form action="#" method="post">
        <div class="d-flex justify-content-center row">
            <div class="col-md-10 col-lg-10">
                <div class="border">
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row justify-content-between align-items-center mcq">
                            </div>
                    </div>
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row align-items-center question-title">
                            
                            <h5 class="mt-1 ml-2"><?php echo $counter.${'qt'.$counter};?></p><?php if(${'imgq'.$counter}=='./upload/'or ${'imgq'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imgq'.$counter}; ?>" width="800" height="150"> <br>
	<?php	}?><br></h5>
							
							
                        </div><div class="ans ml-2">
						
	<input type="hidden" name="counter" value="<?php echo $counter; ?>">
	
	<input type="hidden" name="ran" value="<?php echo $ran; ?>">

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
 <label class="radio"> <input type="radio" name="opt" value="A" <?php if('A'==$roz['opt'.$counter]){ echo "checked=checked";}  ?> > <span><?php echo ${'a'.$counter}?></span>
</label>  <?php if(${'ima'.$counter}=='./upload/'or ${'ima'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'ima'.$counter}; ?>" width="800" height="150"> <br>
	<?php	}?>  
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="B" <?php if('B'==$roz['opt'.$counter]){ echo "checked=checked";}  ?>  > <span><?php echo ${'b'.$counter}?></span>
</label><?php if(${'imb'.$counter}=='./upload/'or ${'imb'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imb'.$counter}; ?>" width="800" height="150"> <br>
	<?php	}?> </div>   <div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="C" <?php if('C'==$roz['opt'.$counter]){ echo "checked=checked";}  ?>  > <span><?php echo ${'c'.$counter}?></span>
</label>   <?php if(${'imc'.$counter}=='./upload/'or ${'imc'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imc'.$counter}; ?>" width="800" height="150"> <br>
	<?php	}?> 
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="D" <?php if('D'==$roz['opt'.$counter]){ echo "checked=checked";}  ?>  > <span><?php echo ${'d'.$counter}?></span>
</label> <?php if(${'imd'.$counter}=='./upload/'or ${'imd'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imd'.$counter}; ?>" width="800" height="150"> <br>
	<?php	}?>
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

	 <a class="cell cell-1" href="quiz4.php?id=<?php echo $roz['id'.$i];?>&counter=<?php echo $i;?>&ran=<?php echo $ran;?>&id1=<?php echo $id1;?>&id2=<?php echo $id2;?>&id3=<?php echo $id3;?>&id4=<?php echo $id4;?>&id5=<?php echo $id5;?>&id6=<?php echo $id6;?>&id7=<?php echo $id7;?>&id8=<?php echo $id8;?>&id9=<?php echo $id9;?>&id10=<?php echo $id10;?>&id11=<?php echo $id11;?>&id12=<?php echo $id12;?>&id13=<?php echo $id13;?>&id14=<?php echo $id14;?>&id15=<?php echo $id15;?>&id16=<?php echo $id16;?>&id17=<?php echo $id17;?>&id18=<?php echo $id18;?>&id19=<?php echo $id19;?>&id20=<?php echo $id20;?>"> <?php echo $i;?></a>
	  <?php
}
else
{
?>
	<a class="cell cell-2" href="quiz4.php?id=<?php echo $roz['id'.$i];?>&counter=<?php echo $i;?>&ran=<?php echo $ran;?>&id1=<?php echo $id1;?>&id2=<?php echo $id2;?>&id3=<?php echo $id3;?>&id4=<?php echo $id4;?>&id5=<?php echo $id5;?>&id6=<?php echo $id6;?>&id7=<?php echo $id7;?>&id8=<?php echo $id8;?>&id9=<?php echo $id9;?>&id10=<?php echo $id10;?>&id11=<?php echo $id11;?>&id12=<?php echo $id12;?>&id13=<?php echo $id13;?>&id14=<?php echo $id14;?>&id15=<?php echo $id15;?>&id16=<?php echo $id16;?>&id17=<?php echo $id17;?>&id18=<?php echo $id18;?>&id19=<?php echo $id19;?>&id20=<?php echo $id20;?>"><?php echo $i;?></a> <?php
}



}?>
</div>
</div>
</div>
<?php		
}
}






if(isset($_POST['next'])) 
{

$ran=$_POST['ran']; 
$as=mysqli_query($connection,"SELECT * FROM qbank  WHERE ran='$ran'");
       
$rowas=mysqli_fetch_array($as);


	$id1=$_POST['id1']; 
	$id2=$_POST['id2']; 
	$id3=$_POST['id3']; 
	$id4=$_POST['id4']; 
	$id5=$_POST['id5']; 
	$id6=$_POST['id6']; 
	$id7=$_POST['id7']; 
	$id8=$_POST['id8']; 
	$id9=$_POST['id9']; 
	$id10=$_POST['id10']; 
	$id11=$_POST['id11']; 
	$id12=$_POST['id12']; 
	$id13=$_POST['id13']; 
	$id14=$_POST['id14']; 
	$id15=$_POST['id15']; 
	$id16=$_POST['id16']; 
	$id17=$_POST['id17']; 
	$id18=$_POST['id18']; 
	$id19=$_POST['id19']; 
	$id20=$_POST['id20']; 
	
	
	
	
	
	$counter=$_POST['counter']; 
	
	
	
	
	
	for($j=1;$j<=20;$j++)
		
		{
			$p=mysqli_query($connection,"SELECT * FROM qbank  WHERE id=${'id'.$j}" );
       
	  $rows=mysqli_fetch_array($p);
	  ${'qt'.$j}= mysqli_escape_string($connection,$rows['question']);
	  ${'a'.$j}=mysqli_escape_string($connection,$rows['a']);
	   ${'b'.$j}=mysqli_escape_string($connection,$rows['b']);
	    ${'c'.$j}=mysqli_escape_string($connection,$rows['c']);
		 ${'d'.$j}=mysqli_escape_string($connection,$rows['d']);
		  ${'ans'.$j}=mysqli_escape_string($connection,$rows['answer']);
		${'imgq'.$j}=mysqli_escape_string($connection,$rows['imgq']);
		${'ima'.$j}=mysqli_escape_string($connection,$rows['ima']);
		${'imb'.$j}=mysqli_escape_string($connection,$rows['imb']);
		${'imc'.$j}=mysqli_escape_string($connection,$rows['imc']);
		${'imd'.$j}=mysqli_escape_string($connection,$rows['imd']);
       	
       	
			
		}
	
	

	 

if(isset($_POST['opt']))
{
	$option=mysqli_real_escape_string($connection, $_POST['opt']);
}
else{
	$option="";
	
}
	
	

                     


 $qz=mysqli_query($connection,"SELECT * FROM quiz  WHERE username='$uname' and ran='$ran'");
	   $roz=mysqli_fetch_array($qz);
if($counter==1)
{
 mysqli_query($connection,"INSERT INTO quiz(id1, id2, id3, id4, id5, id6, id7, id8, id9, id10, id11, id12, id13, id14, id15, id16, id17, id18, id19, id20, q1, q2, q3, q4, q5, q6, q7, q8, q9, q10, q11, q12, q13, q14, q15, q16, q17, q18, q19, q20, opt1,crt1, crt2, crt3, crt4, crt5, crt6, crt7, crt8, crt9, crt10, crt11, crt12, crt13, crt14, crt15, crt16, crt17, crt18, crt19, crt20, username, ran) VALUES ('$id1','$id2','$id3','$id4','$id5','$id6','$id7','$id8','$id9','$id10','$id11','$id12','$id13','$id14','$id15','$id16','$id17',
 '$id18','$id19','$id20','$qt1','$qt2','$qt3','$qt4','$qt5','$qt6','$qt7','$qt8','$qt9','$qt10','$qt11','$qt12','$qt13','$qt14','$qt15','$qt16','$qt17','$qt18','$qt19','$qt20','$option','$ans1','$ans2','$ans3','$ans4','$ans5','$ans6','$ans7','$ans8','$ans9','$ans10','$ans11','$ans12','$ans13','$ans14','$ans15','$ans16','$ans17','$ans18','$ans19','$ans20','$uname','$ran')");

}
elseif($counter>1&&$counter<=20)
{
	
mysqli_query($connection,"UPDATE quiz SET opt$counter='$option' WHERE username='$uname' and ran='$ran'");
}
 
	$counter++;
	 
	
	
	if($counter<=20)
	{
	?>


<style>
.hlo{
  display:block;
}
	</style>	
		<?php
	
?>
	
			<div class="row">
<div class="hlo">
<div class="col-sm-9" style="position:absolute;top:0">

<form action="" method="post">
        <div class="d-flex justify-content-center row">
            <div class="col-md-10 col-lg-10">
                <div class="border">
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row justify-content-between align-items-center mcq">
                            </div>
                    </div>
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row align-items-center question-title">
                            
                            <h5 class="mt-1 ml-2"><?php echo $counter .${'qt'.$counter};?></p>
							<?php if(${'imgq'.$counter}=='./upload/'or ${'imgq'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imgq'.$counter}; ?>" width="800" height="150"> <br>
	<?php	}?>  <br></h5>
							
							
                        </div><div class="ans ml-2">
						
	<input type="hidden" name="counter" value="<?php echo $counter; ?>">
	
	
	
	


	<input type="hidden" name="ran" value="<?php echo $ran ;?>">
	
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
	 <label class="radio"> <input type="radio" name="opt" value="A" <?php if('A'==$roz['opt'.$counter]){ echo "checked=checked";}  ?> > <span><?php echo ${'a'.$counter}?></span>
</label>  <?php if(${'ima'.$counter}=='./upload/'or ${'ima'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'ima'.$counter}; ?>" width="800" height="150"> <br>
	<?php	}?>  
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="B" <?php if('B'==$roz['opt'.$counter]){ echo "checked=checked";}  ?>  > <span><?php echo ${'b'.$counter}?></span>
</label><?php if(${'imb'.$counter}=='./upload/'or ${'imb'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imb'.$counter}; ?>" width="800" height="150"> <br>
	<?php	}?> </div>   <div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="C" <?php if('C'==$roz['opt'.$counter]){ echo "checked=checked";}  ?>  > <span><?php echo ${'c'.$counter}?></span>
</label>   <?php if(${'imc'.$counter}=='./upload/'or ${'imc'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imc'.$counter}; ?>" width="800" height="150"> <br>
	<?php	}?> 
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="D" <?php if('D'==$roz['opt'.$counter]){ echo "checked=checked";}  ?>  > <span><?php echo ${'d'.$counter}?></span>
</label> <?php if(${'imd'.$counter}=='./upload/'or ${'imd'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imd'.$counter}; ?>" width="800" height="150"> <br>
	<?php	}?>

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

	 <a class="cell cell-1" href="quiz4.php?id=<?php echo $roz['id'.$i];?>&counter=<?php echo $i;?>&ran=<?php echo $ran;?>&id1=<?php echo $id1;?>&id2=<?php echo $id2;?>&id3=<?php echo $id3;?>&id4=<?php echo $id4;?>&id5=<?php echo $id5;?>&id6=<?php echo $id6;?>&id7=<?php echo $id7;?>&id8=<?php echo $id8;?>&id9=<?php echo $id9;?>&id10=<?php echo $id10;?>&id11=<?php echo $id11;?>&id12=<?php echo $id12;?>&id13=<?php echo $id13;?>&id14=<?php echo $id14;?>&id15=<?php echo $id15;?>&id16=<?php echo $id16;?>&id17=<?php echo $id17;?>&id18=<?php echo $id18;?>&id19=<?php echo $id19;?>&id20=<?php echo $id20;?>"> <?php echo $i;?></a>
	  <?php
}
else
{
?>
	<a class="cell cell-2" href="quiz4.php?id=<?php echo $roz['id'.$i];?>&counter=<?php echo $i;?>&ran=<?php echo $ran;?>&id1=<?php echo $id1;?>&id2=<?php echo $id2;?>&id3=<?php echo $id3;?>&id4=<?php echo $id4;?>&id5=<?php echo $id5;?>&id6=<?php echo $id6;?>&id7=<?php echo $id7;?>&id8=<?php echo $id8;?>&id9=<?php echo $id9;?>&id10=<?php echo $id10;?>&id11=<?php echo $id11;?>&id12=<?php echo $id12;?>&id13=<?php echo $id13;?>&id14=<?php echo $id14;?>&id15=<?php echo $id15;?>&id16=<?php echo $id16;?>&id17=<?php echo $id17;?>&id18=<?php echo $id18;?>&id19=<?php echo $id19;?>&id20=<?php echo $id20;?>"><?php echo $i;?></a> <?php
}



}
}?>
</div>
</div>
</div>




<?php

	
	

		
		if($counter>20)
			
		{
		



   ?>
  
  
  

	<div class="mt-5">
<form action="#" name="myForm1" method="post" id="dateForm">
        <div class="d-flex justify-content-center row">
            <div class="col-md-10 col-lg-10">
                <div class="border">
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row justify-content-between align-items-center mcq">
                            </div>
                    </div>
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row align-items-center question-title">
                            
                           
						<input type="hidden" name="ran" value="<?php echo $ran; ?>">
						<input type="hidden" name="counter" value="<?php echo $counter; ?>">
						
						
						
					
						
	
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
	

	
                        </div><div class="ans ml-2">
						
						<p class="text-success">Click back button to Review Your Answers</p>
						
	
	<div class="d-flex flex-row justify-content-between align-items-center p-3 bg-white"><button class="btn btn-primary d-flex align-items-center btn-danger" type="submit" name="previous"><i class="fa fa-angle-left mt-1 mr-1"></i>&nbsp;BACK</button>
</div></div>

                    </div>
                </div>
            </div>
        </div>
		</form>
    </div>	
	<?php
}}



?>
<style>
#footer {
	
   position:absolute;
   bottom:0;
   margin-left:40%;
   margin-right:40%;
   width:100%;
   height:60px;
}
</style>
<div class="mt-5" id="footer">
<form action="act.php" id="myForm" name="myForm" method="post">
        
                           
						<input type="hidden" name="ran" value="<?php echo $ran; ?>">
						<input type="hidden" name="counter" value="<?php echo $counter; ?>">
						
						
						
					
						
	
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
	

	
                        
						
						<p class="text-success">Please Click Submit button to Submit all your answers</p>
						
	
	


                    <button class="btn btn-primary border-success "  id="Mform" name="final" type="submit">SUBMIT<i class="fa fa-angle-right ml-2"></i></button>
                
		</form>
    </div>	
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








