  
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
	margin-top:2%;
	
  background:lightblue;
}

 #thin {
            border-color: green;
            border-bottom-style: solid;
            border-bottom-width: thin;
        }
</style>
<style>
table, th, td {
  border: 1px solid;
}
</style>
 <?php 
 
 $ran= $_GET['ran'];  
 
 
 include 'db1.php';
 
       
	   $t=mysqli_query($connection,"SELECT distinct sub FROM qbank  WHERE ran='$ran'" );
	   
		   $ts=mysqli_query($connection,"SELECT distinct examname FROM qbank  WHERE ran='$ran'" );
	   $rows=mysqli_fetch_array($ts);
		  $row1=mysqli_fetch_array($t);
		  ?>
			
		   
     <div id="tblCustomers">
		<table><tr>
		<th><?php echo $row1['sub'].'-'.$rows['examname'];?></th></tr>
	
  <tr>
    <th>STUDENT ROLL NO</th>
	<th>Name</th>
    <th>MARKS</th>
	<th></th>
	
  </tr>  <?php
   $tt=mysqli_query($connection,"SELECT * FROM quiz  WHERE ran='$ran'" );
   while($row2=mysqli_fetch_array($tt))
	   {
  $use=$row2['username'];
    $tt1=mysqli_query($connection,"SELECT * FROM students  WHERE roll='$use'" );
	
		   $rowq=mysqli_fetch_array($tt1)
   ?>
           
		 
  <tr>
    <td><?php echo $row2['username'];?></td>
	<td><?php echo $rowq['name']	;?></td>
    <td><?php echo $row2['marks']	;?></td>
	<td><a href="#" Onclick="confirmation1(<?php echo $row2['id']?>)"><button type="button" class="btn btn-danger"><i class="fa fa-trash" aria-hidden="true"></i></button></a></td>
  </tr>
   <?php 
	   }
	   
 ?>
</table>
<br> <input type="button" class="btn btn-success" id="btnExport" value="Export To Excel" />
</div>

      


 
		
   
     
 <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
	<script src="js/main.js"></script>
  	<script src="https://cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
	 <script type="text/javascript">
    $(function () {
        $("#btnExport").click(function () {
            $("#tblCustomers").table2excel({
                filename: "Table.xls"
            });
        });
    });
</script>

		<script>

 
  function confirmation1(id) {
	 
	var val1 = id;  
	var answer = confirm("Delete Record?")
	if (!answer==true){
		
		window.location = "";
		}
         else
         {
               window.location = "dele.php?id="+val1;
          }
}    
   </script> 

    <!-- Template Javascript -->
  
	

 