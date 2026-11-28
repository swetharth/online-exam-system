
  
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
include 'time2.php';
	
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
  $id1=$_GET['id1'];  
  $id2=$_GET['id2']; 
  $id3=$_GET['id3']; 
  $id4=$_GET['id4']; 
  $id5=$_GET['id5']; 
   $id6=$_GET['id6'];  
  $id7=$_GET['id7']; 
  $id8=$_GET['id8']; 
  $id9=$_GET['id9']; 
  $id10=$_GET['id10']; 
  $id11=$_GET['id11'];  
  $id12=$_GET['id12']; 
  $id13=$_GET['id13']; 
  $id14=$_GET['id14']; 
  $id15=$_GET['id15']; 
   $id16=$_GET['id16'];  
  $id17=$_GET['id17']; 
  $id18=$_GET['id18']; 
  $id19=$_GET['id19']; 
  $id20=$_GET['id20']; 
  
include 'db1.php';
$ids=mysqli_query($connection,"SELECT * FROM qbank  WHERE id='$idr'" );
   $rid=mysqli_fetch_array($ids,MYSQLI_ASSOC); 

${'qt'.$counter}=$rid['question'];
	  ${'a'.$counter}=$rid['a'];
	   ${'b'.$counter}=$rid['b'];
	    ${'c'.$counter}=$rid['c'];
		 ${'d'.$counter}=$rid['d'];
		  ${'ans'.$counter}=$rid['answer'];
		   
		  ${'imgq'.$counter}=$rid['imgq'];
		${'ima'.$counter}=$rid['ima'];
		${'imb'.$counter}=$rid['imb'];
		${'imc'.$counter}=$rid['imc'];
		${'imd'.$counter}=$rid['imd'];
		  $qs=mysqli_query($connection,"SELECT * FROM quiz  WHERE username='$uname' and ran='$ran'");
	   $rs=mysqli_fetch_array($qs,MYSQLI_ASSOC);
	 
if($counter==1)
{	
	 
	?> 
	 

			 <div class="row">
<div class="hlo" >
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
                            
                             <h5 class="mt-1 ml-2"><?php echo $counter.${'qt'.$counter};?></p><?php if(${'imgq'.$counter}=='./upload/'or ${'imgq'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imgq'.$counter}; ?>" width="500" height="150"> <br>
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
 <label class="radio"> <input type="radio" name="opt" value="A" <?php if('A'==$rs['opt'.$counter]){ echo "checked=checked";}  ?> > <span><?php echo ${'a'.$counter}?></span>
</label>  <?php if(${'ima'.$counter}=='./upload/'or ${'ima'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'ima'.$counter}; ?>" width="500" height="150"> <br>
	<?php	}?>  
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="B" <?php if('B'==$rs['opt'.$counter]){ echo "checked=checked";}  ?>  > <span><?php echo ${'b'.$counter}?></span>
</label><?php if(${'imb'.$counter}=='./upload/'or ${'imb'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imb'.$counter}; ?>" width="500" height="150"> <br>
	<?php	}?> </div>   <div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="C" <?php if('C'==$rs['opt'.$counter]){ echo "checked=checked";}  ?>  > <span><?php echo ${'c'.$counter}?></span>
</label>   <?php if(${'imc'.$counter}=='./upload/'or ${'imc'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imc'.$counter}; ?>" width="500" height="150"> <br>
	<?php	}?> 
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="D" <?php if('D'==$rs['opt'.$counter]){ echo "checked=checked";}  ?>  > <span><?php echo ${'d'.$counter}?></span>
</label> <?php if(${'imd'.$counter}=='./upload/'or ${'imd'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imd'.$counter}; ?>" width="500" height="150"> <br>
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
{?>

	<a class="cell cell-2" href="quiz4.php?id=<?php echo $roz['id'.$i];?>&counter=<?php echo $i;?>&ran=<?php echo $ran;?>&id1=<?php echo $id1;?>&id2=<?php echo $id2;?>&id3=<?php echo $id3;?>&id4=<?php echo $id4;?>&id5=<?php echo $id5;?>&id6=<?php echo $id6;?>&id7=<?php echo $id7;?>&id8=<?php echo $id8;?>&id9=<?php echo $id9;?>&id10=<?php echo $id10;?>&id11=<?php echo $id11;?>&id12=<?php echo $id12;?>&id13=<?php echo $id13;?>&id14=<?php echo $id14;?>&id15=<?php echo $id15;?>&id16=<?php echo $id16;?>&id17=<?php echo $id17;?>&id18=<?php echo $id18;?>&id19=<?php echo $id19;?>&id20=<?php echo $id20;?>"> <?php echo $i;?></a> <?php
}



}
 
?>
</div>
</div>




</div>
<?php

} 
else{
	?>
	 
	 
	 
	
			 <div class="row">
<div class="hlo" >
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
                            
                             <h5 class="mt-1 ml-2"><?php echo $counter.${'qt'.$counter};?></p><?php if(${'imgq'.$counter}=='./upload/'or ${'imgq'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imgq'.$counter}; ?>" width="500" height="150"> <br>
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
 <label class="radio"> <input type="radio" name="opt" value="A" <?php if('A'==$rs['opt'.$counter]){ echo "checked=checked";}  ?> > <span><?php echo ${'a'.$counter}?></span>
</label>  <?php if(${'ima'.$counter}=='./upload/'or ${'ima'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'ima'.$counter}; ?>" width="500" height="150"> <br>
	<?php	}?>  
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="B" <?php if('B'==$rs['opt'.$counter]){ echo "checked=checked";}  ?>  > <span><?php echo ${'b'.$counter}?></span>
</label><?php if(${'imb'.$counter}=='./upload/'or ${'imb'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imb'.$counter}; ?>" width="500" height="150"> <br>
	<?php	}?> </div>   <div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="C" <?php if('C'==$rs['opt'.$counter]){ echo "checked=checked";}  ?>  > <span><?php echo ${'c'.$counter}?></span>
</label>   <?php if(${'imc'.$counter}=='./upload/'or ${'imc'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imc'.$counter}; ?>" width="500" height="150"> <br>
	<?php	}?> 
</div><div class="ans ml-2">
<label class="radio"> <input type="radio" name="opt" value="D" <?php if('D'==$rs['opt'.$counter]){ echo "checked=checked";}  ?>  > <span><?php echo ${'d'.$counter}?></span>
</label> <?php if(${'imd'.$counter}=='./upload/'or ${'imd'.$counter}=='')
		{
		}else{?>
		
		<img src="<?php echo ${'imd'.$counter}; ?>" width="500" height="150"> <br>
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
{?>

	<a class="cell cell-2" href="quiz4.php?id=<?php echo $roz['id'.$i];?>&counter=<?php echo $i;?>&ran=<?php echo $ran;?>&id1=<?php echo $id1;?>&id2=<?php echo $id2;?>&id3=<?php echo $id3;?>&id4=<?php echo $id4;?>&id5=<?php echo $id5;?>&id6=<?php echo $id6;?>&id7=<?php echo $id7;?>&id8=<?php echo $id8;?>&id9=<?php echo $id9;?>&id10=<?php echo $id10;?>&id11=<?php echo $id11;?>&id12=<?php echo $id12;?>&id13=<?php echo $id13;?>&id14=<?php echo $id14;?>&id15=<?php echo $id15;?>&id16=<?php echo $id16;?>&id17=<?php echo $id17;?>&id18=<?php echo $id18;?>&id19=<?php echo $id19;?>&id20=<?php echo $id20;?>"> <?php echo $i;?></a> <?php
}



}
 
?>
</div>
</div>




</div>
	 
	 <?php
} 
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
						
	
	


                    <button class="btn btn-primary border-success "  name="final" type="submit">SUBMIT<i class="fa fa-angle-right ml-2"></i></button>
                
		</form>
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