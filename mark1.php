  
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
<style>
table, th, td {
  border: 1px solid;
}
</style>
 <?php 
 
 $ran= $_GET['ran'];  
 
 
 include 'db1.php';
 
       
	   $t=mysqli_query($connection,"SELECT * FROM quiz  WHERE ran='$ran'" );?>
     <div id="tblCustomers">
		<table>
  <tr>
    <th>STUDENT ROLL NO</th>
    <th>MARKS</th>
	
  </tr>  <?php
	   while($row1=mysqli_fetch_array($t))
	   
	   {?>
   
  <tr>
    <td><?php echo $row1['username'];?></td>
    <td><?php echo $row1['marks']	;?></td>
	
  </tr>
   <?php 
	   }
	   
	   
 ?>
</table>
<br> <input type="button" class="btn btn-success" id="btnExport" value="Export To Excel" />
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

    <!-- Template Javascript -->
  
	

 