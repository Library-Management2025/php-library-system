<?php
$con=new mysqli('localhost','root','','Library',3307);
if(!$con)
{
    die ('couldnt connect:'.mysqli_error());
}
if(isset($_POST{'SUBMIT'}));
$id=$_POST["id"];
$a=$_POST["Name"];
$b=$_POST["author"];
$c=$_POST["edition"];
$d=$_POST["publisher"];
$e=$_POST["copy"];
$sql="update Bookregister set bkname='".$a."',bkauthor='".$b."',bkedition='".$c."',bkpublisher='".$d."',bkcopy='".$e."' where bkid='".$id."'";
$result=mysqli_query($con,$sql);
if($result)
{
 echo"<script>alert('Data updated ');
		 window.location.href ='Display.php';
		 </script>";
}
else{
echo"<script>alert('Data not updated ');
		 window.location.href ='Display.php';
		 </script>";
 } 
?>