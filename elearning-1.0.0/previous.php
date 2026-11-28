<?php

 if (isset($_POST['previous'])) 
 
 {
	 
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



$tt=mysqli_query($connection,"SELECT MAX(ID) FROM quiz " );
 
   $rowtt=mysqli_fetch_array($tt);
  $idr =$rowtt[0];
  

if($counter==2)
{
	



 //echo "INSERT INTO quiz(id$counter,q$counter,opt$counter,crt$counter)VALUES ('$id', '$quest', '$option','$ans')";
  $sqint=mysqli_query($connection, "UPDATE quiz SET id$counter='$id',q$counter='$quest',opt$counter='$option',crt$counter='$ans' where id='$idr'");




 
$sqlss=mysqli_query($connection,"SELECT * FROM quiz WHERE id='$idr'" );

$rowss=mysqli_fetch_array($sqlss);
$id1= $rowss['id1'];
	
	$sqlst=mysqli_query($connection,"SELECT * FROM demo WHERE id='$id1'" );
	
	$rowst=mysqli_fetch_array($sqlst);

	$question=$rowst['q1'];
	$optionA=$rowst['a'];
	 $optionB=$rowst['b'];
	 $answer=$rowst['answer'];
	 
	 
	?>
<p><form action="demo1.php" method="post">
	<?php $question?></p><br>
	<input type="hidden" name="id" value="<?php echo $rowss['id1'];?>">
	
	<input type="hidden" name="marks" value=0>
	<input type="hidden" name="counter" value=1>
	<input type="hidden" name="question" value="<?php echo $question?>">
<input type="radio" name="opt" value="<?php echo $optionA?>"  />
<label for="option"><?php echo $optionA?></label>

<input type="radio" name="opt" value="<?php echo $optionB?>" />
<label for="option"><?php echo $optionB?></label><br><br>
<input type="submit" name="next1" value="NEXT">

</form><?php

}
 



  

	else{
		
		$tt=mysqli_query($connection,"SELECT MAX(ID) FROM quiz " );
 
   $rowtt=mysqli_fetch_array($tt);
  $idr =$rowtt[0];

	$squp=mysqli_query($connection, "UPDATE quiz SET id$counter ='$id',q$counter='$quest',opt$counter='$option',crt$counter='$ans' WHERE id='$idr'");
		//echo "UPDATE quiz SET id$counter ='$id1',q$counter='$quest',opt$counter='$option',crt$counter='$ans'";
}


		  

 if($option==$row1['answer'])
	 
	 {
		 $marks++;
		 
		 
		 }
		 $counter++;
		 
		 
		
		if($counter>20)
		{
			$tt=mysqli_query($connection,"SELECT MAX(ID) FROM quiz " );
 
   $rowtt=mysqli_fetch_array($tt);
  $idr =$rowtt[0];

   echo "TOTAL MARKS=",$marks;
   ?>
   <form action="demo1.php" method ="post">
   <input type="hidden" name="idr" value="<?php echo $idr?>">
   
<input type="hidden" name="marks" value="<?php echo $marks?>">
   <input type="submit" name="final" value="SUBMIT">
   
   
  </form >
   <?php
   
   
		}
 
	 else
	 {
		 
  $tt=mysqli_query($connection,"SELECT MAX(ID) FROM quiz " );
 
   $rowtt=mysqli_fetch_array($tt);
  $idr =$rowtt[0];


$sqlr=mysqli_query($connection,"SELECT * FROM quiz WHERE id='$idr'" );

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


$sqlt=mysqli_query($connection,"SELECT * FROM demo WHERE id!='$id1'&&id!='$id2'&&id!='$id3'&&id!='$id4'&&id!='$id5'&&id!='$id6'&&id!='$id7'&&id!='$id8'&&id!='$id9'&&id!='$id10'&&id!='$id11'&&id!='$id12'&&id!='$id13'&&id!='$id14'&&id!='$id15'&&id!='$id16'&&id!='$id17'&&id!='$id18'&&id!='$id19'&&id!='$id20' ORDER BY RAND ( ) LIMIT 20" );
$rowt=mysqli_fetch_array($sqlt);
 

 
	$snot= $rowt['sno'];
	$questiont=$rowt['question'];
	$optionAt=$rowt['a'];
	 $optionBt=$rowt['b'];
	 $answert=$rowt['answer'];
	?>
<p><form action="demo1.php" method="post">
	<?php echo $counter,".",$questiont?></p><br>
	<input type="hidden" name="id" value="<?php echo $rowt['id'];?>">
	<input type="hidden" name="marks" value="<?php echo $marks;?>">
		<input type="hidden" name="question" value="<?php echo $questiont?>">
	<input type="hidden" name="counter" value="<?php echo $counter;?>">
<input type="radio" name="opt" value="<?php echo $optionAt?>"  />
<label for="option"><?php echo $optionAt?></label>

<input type="radio" name="opt" value="<?php echo $optionBt?>" />
<label for="option"><?php echo $optionBt?></label><br><br>
<input type="submit" name="previous" value="PREVIOUS">
<input type="submit" name="next" value="NEXT">

</form>
<?php		 
}
 }