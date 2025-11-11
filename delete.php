<?php
$id=$_REQUEST['id'];
$con=new mysqli('localhost','root','','Library',3307);
if(!$con)
{
    die ('couldnt connect:'.mysqli_error());
}
$query = "DELETE FROM bookregister WHERE bkid='".$id."'"; 
$result = mysqli_query($con,$query) ;
if($result)
{
 echo"<script>alert('Data Deleted ');
		 window.location.href ='Display.php';
		 </script>";
}
else{
echo"<script>alert('Data not deleted ');
		 window.location.href ='Display.php';
		 </script>";
 } 
?>