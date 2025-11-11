<?PHP
if(isset($_POST{'SUBMIT'}));
$a=$_POST["Name"];
$b=$_POST["author"];
$c=$_POST["edition"];
$d=$_POST["publisher"];
$e=$_POST["copy"];

 $con=new mysqli('localhost','root','','Library',3307);
    if(!$con)
    {
  die ('couldnot connect:'.mysqli_error());
  }
  echo '<script>alert("connect successfull")</script>';

	
$sql="INSERT INTO Bookregister(bkname,bkauthor,bkedition,bkpublisher,bkcopy) VALUES('$a','$b','$c','$d','$e')";
$result=mysqli_query($con,$sql);
if($result)
{
echo"<script>alert( 'data insert')</script>";
}
else{
    echo "<script>alert('not insert')</script>";
}
?>
