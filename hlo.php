<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script> 
<select name="select" id="select">    
<option value="">Select</option>
<?php 
$colors = array("A", "B", "C", "D"); 
foreach ($colors as $value) {
?>
  <option value="<?=$value?>"><?=$value?></option>
<?php
}
?>
</select>

<script type="text/javascript">
$(document).ready(function(){
  $("#select").change(function(){
    selectVal = $(this).val();
    myarray = ["red", "green", "blue", "yellow"];
    if($.inArray(selectVal, myarray) !== -1){
      alert(selectVal+' is your color');
    }
    else{
      alert(selectVal+' is not your color get out of here');
    }
  });
});
</script>