
<?php if (isset($_POST['previous'])) 
 
 {
	 $idt=mysqli_real_escape_string($connection, $_POST['idt']);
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
	 $answer=$rowst['answer'];
	 $counter--;
	 
	?>



<div class="container mt-5">
<form action="demo1.php" method="post">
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
 



  

	else{
		echo "hi";
		
		$tt=mysqli_query($connection,"SELECT MAX(ID) FROM quiz WHERE username='$username'" );
 
   $rowtt=mysqli_fetch_array($tt);
  $idr =$rowtt[0];

	$squp=mysqli_query($connection, "UPDATE quiz SET id$counter ='$id',q$counter='$quest',opt$counter='$option',crt$counter='$ans' WHERE id='$idt'");
		//echo "UPDATE quiz SET id$counter ='$id1',q$counter='$quest',opt$counter='$option',crt$counter='$ans'";



		  

 if($option==$row1['answer'])
	 
	 {
		 $marks++;
		 
		 
		 }
		 $counter--;
		 
		 
		
		
 



$sqlr=mysqli_query($connection,"SELECT * FROM quiz WHERE id='$idt'" );
echo "SELECT * FROM quiz WHERE id='$idt'";

echo "hello", $idt;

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
	 $answert=$rowt['answer'];
	 
	 
	
	 
	 
	?>
<p>

<div class="container mt-5">
<form action="demo1.php" method="post">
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