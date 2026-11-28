 <?php
 include 'db1.php';
 session_start();

   include 'db1.php';
  if(!isset($_SESSION['uname'])){
   header("Location:login.php");


}
 $uname=$_SESSION['uname'];
  if(isset($_POST['final']))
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
	  ${'qt'.$j}=$rows['question'];
	  ${'a'.$j}=$rows['a'];
	   ${'b'.$j}=$rows['b'];
	    ${'c'.$j}=$rows['c'];
		 ${'d'.$j}=$rows['d'];
		  ${'ans'.$j}=$rows['answer'];
		
       	
			
		}
		
	   ?>
	   <style>
	   
	   .hlo{
display:block;	
}
</style>
<?php
$ran=$_POST['ran']; 
	   $qz=mysqli_query($connection,"SELECT * FROM quiz  WHERE username='$uname' and ran='$ran'");
	   $roz=mysqli_fetch_array($qz);
	   $marks=0;
	   
for($k=1;$k<=20;$k++)
{
	if($roz['opt'.$k]==$roz['crt'.$k])
	{
		$marks++;
	}
	
}?>
<center><p class="text-suceess"> * Your Score is &nbsp;<?php echo $marks;?>&nbsp;outof 20 </p></center>
<?php


mysqli_query($connection,"UPDATE quiz SET marks='$marks' WHERE username='$uname' and ran='$ran'");



		}	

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
	  ${'qt'.$j}=$rows['question'];
	  ${'a'.$j}=$rows['a'];
	   ${'b'.$j}=$rows['b'];
	    ${'c'.$j}=$rows['c'];
		 ${'d'.$j}=$rows['d'];
		  ${'ans'.$j}=$rows['answer'];
		
       	
			
		}
		
	   ?>
	   <style>
	   
	   .hlo{
display:block;	
}
</style>
<?php
$ran=$_POST['ran']; 
	   $qz=mysqli_query($connection,"SELECT * FROM quiz  WHERE username='$uname' and ran='$ran'");
	   $roz=mysqli_fetch_array($qz);
	   $marks=0;
	   
for($k=1;$k<=20;$k++)
{
	if($roz['opt'.$k]==$roz['crt'.$k])
	{
		$marks++;
	}
	
}?>
<center><p class="text-suceess"> * Your Score is &nbsp;<?php echo $marks;?>&nbsp;outof 20 </p></center>
<?php


mysqli_query($connection,"UPDATE quiz SET marks='$marks' WHERE username='$uname' and ran='$ran'");

?>
<a href="student.php">GO BACK TO INDEX PAGE</a>