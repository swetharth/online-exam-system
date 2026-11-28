
     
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
/* BTW alt-shift will pop a color picker 
  example color: followed  by alt shift will pop it
*/
/*
Hide the label if placeholder is supported
*/

body{
  background:#b4b4b4;
}

#registration-form {
  font-family:'Open Sans Condensed', sans-serif;
  width: 400px;
  min-width:250px;
  margin: 20px auto;
  position: relative;
}

#registration-form .fieldset {
  background-color:#d5d5d5;

  border-radius: 3px;
  
}

 #registration-form legend {
  text-align: center;
  background: #364351;
  width: 100%;
  padding: 30px 0;
  border-radius: 3px 3px 0 0;
  color: white;
font-size:2em;
}

.fieldset form{
  border:1px solid #2f2f2f;
  margin:0 auto;
  display:block;
  width:100%;
  padding:30px 20px;
  box-sizing:border-box;
  border-radius:0 0 3px 3px;
}
.placeholder #registration-form label {
  display: none;
}
 .no-placeholder #registration-form label{
margin-left:5px;
  position:relative;
  display:block;
  color:grey;
  text-shadow:0 1px white;
  font-weight:bold;
}
/* all */
::-webkit-input-placeholder { text-shadow:1px 1px 1px white; font-weight:bold; }
::-moz-placeholder { text-shadow:0 1px 1px white; font-weight:bold; } /* firefox 19+ */
:-ms-input-placeholder { text-shadow:0 1px 1px white; font-weight:bold; } /* ie */
#registration-form input[type=text] {
  padding: 15px 20px;
  border-radius: 1px;
  margin:5px auto;
  background-color:#f7f7f7;
  border: 1px solid silver;

  -webkit-box-shadow: inset 0 1px 5px rgba(0,0,0,0.2);
  box-shadow: inset 0 1px 5px rgba(0,0,0,0.2), 0 1px rgba(255,255,255,.8);
  width: 100%;

  -webkit-box-sizing: border-box;
  -moz-box-sizing: border-box;
  -ms-box-sizing: border-box;
  box-sizing: border-box;
  -webkit-transition:background-color .5s ease;
-moz-transition:background-color .5s ease;
-o-transition:background-color .5s ease;
-ms-transition:background-color .5s ease;
transition:background-color .5s ease;
}
.no-placeholder #registration-form input[type=text] {
  padding: 10px 20px;
}

#registration-form input[type=text]:active, .placeholder #registration-form input[type=text]:focus {
  outline: none;
  border-color: silver;
  background-color:white;
}

#registration-form input[type=submit] {
  font-family:'Open Sans Condensed', sans-serif;
  text-transform:uppercase;
  outline:none;
  -webkit-box-sizing: border-box;
  -moz-box-sizing: border-box;
  -ms-box-sizing: border-box;
  box-sizing: border-box;
  width: 100%;
  background-color: #5C8CA7;
  padding: 10px;
  color: white;
  border: 1px solid #3498db;
  border-radius: 3px;
  font-size: 1.5em;
  font-weight: bold;
  margin-top: 5px;
  cursor: pointer;
  position:relative;
  top:0;
}

#registration-form input[type=submit]:hover {
  background-color: #2980b9;
}

#registration-form input[type=submit]:active {
background:#5C8CA7;
}


.parsley-error-list{
background-color:#C34343;
padding: 5px 11px;
margin: 0;
list-style: none;
border-radius: 0 0 3px 3px;
margin-top:-5px;
  margin-bottom:5px;
  color:white;
  border:1px solid #870d0d;
  border-top:none;
    -webkit-box-sizing: border-box;
  -moz-box-sizing: border-box;
  box-sizing: border-box;
  position:relative;
  top:-1px;
  text-shadow:0px 1px 1px #460909;
    font-weight:700;
  font-size:12px;
}
.parsley-error{
  border-color:#870d0d!important;
  border-bottom:none;
}
#registration-form select{
  width:100%;
  padding:5px;
}
::-moz-focus-inner {
  border: 0;
}
</style>
<?php 
$rand = rand(10, 10000);

include_once 'db1.php';

if (isset($_POST['submit'])) {
    $name  = mysqli_real_escape_string($connection, isset($_POST['name']) ? $_POST['name'] : '');
    $sub   = mysqli_real_escape_string($connection, isset($_POST['sub']) ? $_POST['sub'] : '');
    $class = mysqli_real_escape_string($connection, isset($_POST['class']) ? $_POST['class'] : '');
    $start = mysqli_real_escape_string($connection, isset($_POST['start']) ? $_POST['start'] : '');
    $end   = mysqli_real_escape_string($connection, isset($_POST['end']) ? $_POST['end'] : '');
    $ran   = isset($_POST['ran']) && $_POST['ran'] != '' ? (int)$_POST['ran'] : $rand;

    $tmpFilePath = $_FILES['file']['tmp_name'];
    $newFilePath = "./upload/" . basename($_FILES['file']['name']);

    if (move_uploaded_file($tmpFilePath, $newFilePath)) {
        $file_open = fopen($newFilePath, "r");
        $i = 0;
        $inserted = 0;

        while (($csv = fgetcsv($file_open, 1000, ",")) !== FALSE) {
            if ($i > 0) {
                // Skip blank rows at the end of the CSV
                if (!isset($csv[1]) || trim($csv[1]) == '') {
                    continue;
                }

                $sno      = mysqli_real_escape_string($connection, isset($csv[0]) ? $csv[0] : '');
                $question = mysqli_real_escape_string($connection, isset($csv[1]) ? $csv[1] : '');
                $a        = mysqli_real_escape_string($connection, isset($csv[2]) ? $csv[2] : '');
                $b        = mysqli_real_escape_string($connection, isset($csv[3]) ? $csv[3] : '');
                $c        = mysqli_real_escape_string($connection, isset($csv[4]) ? $csv[4] : '');
                $d        = mysqli_real_escape_string($connection, isset($csv[5]) ? $csv[5] : '');
                $answer   = mysqli_real_escape_string($connection, isset($csv[6]) ? $csv[6] : '');

                $sql = "INSERT INTO qbank(sno,question,a,b,c,d,answer,examname,sub,class,start,end,ran) 
                        VALUES ('$sno','$question','$a','$b','$c','$d','$answer','$name','$sub','$class','$start','$end',$ran)";

                if (mysqli_query($connection, $sql)) {
                    $inserted++;
                } else {
                    echo "<p class='text-danger'>Row $i Error: " . mysqli_error($connection) . "</p>";
                }
            }
            $i++;
        }
        fclose($file_open);

        if ($inserted > 0) {
?>
<p class="text-success"><?php echo "$inserted questions added Successfully"; ?></p>
<a href="review.php?ran=<?php echo $ran; ?>"><button type="button" class="btn btn-primary">REVIEW AND EDIT</button></a>
<?php
        }
    } else {
        echo "<p class='text-danger'>Failed to upload CSV file.</p>";
    }
}
?>


	
<div id="registration-form">
  <div class='fieldset'>
    <legend>ADD EXAM</legend>
	
    <form action="upload.php" method="post" data-validate="parsley" enctype="multipart/form-data" >
      <div class='row'>
	  

<select  placeholder="SELECT EXAM"  name='name' data-required="true" data-type="text" data-error-message="Name of exam is required">
<option value="">SELECT EXAM </option>
  <option value="MID1">MID1</option>
  <option value="MID2">MID2</option>

</select>
        
      </div>
	  <BR>

      <div class='row'>
        
<select  placeholder="SELECT CLASS"  name='class' data-required="true" data-type="text" data-error-message="Name of Class is required">
 <option value="">SELECT CLASS</option>
  <option value="CSE2-1">CSE2-1</option>
  <option value="CSE2-2">CSE2-2</option>
   <option value="CSE3-1">CSE3-1</option>
  <option value="CSE3-2">CSE3-2</option> 
  <option value="CSE4-1">CSE4-1</option>
  <option value="CSE4-2">CSE4-2</option>
    <option value="CSE-AI&DS2-1">CSE-AI&DS2-1</option>
  <option value="CSE-AI&DS2-2">CSE-AI&DS2-2</option>
   <option value="CSE-AI&DS3-1">CSE-AI&DS3-1</option>
  <option value="CSE-AI&DS3-2">CSE-AI&DS3-2</option> 
  <option value="CSE-AI&DS4-1">CSE-AI&DS4-1</option>
  <option value="CSE-AI&DS4-2">CSE-AI&DS4-2</option>

</select>
        </div><BR>
	        <div class='row'>
       <input type="text" placeholder="SUBJECT NAME"  name='sub' data-required="true" data-type="text" data-error-message="Subject name is required">
      </div><BR>
	  <div class="btn-lg btn-primary">
							Import Questions from .csv file
							<input type="file" name="file"/><a style="color:blue;font-size:14px" href="template.csv"><u>DOWNLOAD TEMPLATE</u></a> 
						</div><br>
						<div class='row'>
    
     
	 START TIME<input type="datetime-local" name="start" data-type="text"  data-error-message="start time required">  </div><BR>
	  <div class='row'> END TIME<input type="datetime-local"  name="end"   data-type="text" data-error-message="end time required"></div><BR>
	  <input type="hidden" name="ran" value="<?php echo $rand;?>">
	 <input type="submit" name="submit" value="SUBMIT">
    </form>
  </div>
</div>





<script>


function placeholderIsSupported() {
    test = document.createElement('input');
    return ('placeholder' in test);
  }

$(document).ready(function(){
  placeholderSupport = placeholderIsSupported() ? 'placeholder' : 'no-placeholder';
  $('html').addClass(placeholderSupport);  
});
</script>
  <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>