
   <?php
$id=$_REQUEST['id'];
$con=new mysqli('localhost','root','','Library',3307);
if(!$con)
{
    die ('couldnt connect:'.mysqli_error());
}
 $data = "SELECT * FROM bookregister WHERE bkid='".$id."'";
 $result= mysqli_query($con,$data);
 $row = mysqli_fetch_array($result);
 ?>
<html lang="en">
<head>
  <title>Document</title>
</head>
<body>
<h2>Update Record</h2>
<form method="POST" action="edit1.php"> 
<table>
<tr>
<td><input name="id" type="hidden" value="<?php echo $row['bkid'];?>" /></td>
</tr>
<tr>
<td>Book Name:</td>
<td> <input type=text name="Name" value="<?php echo $row['bkname'];?>"></td>
</tr>
<tr>
<td>Author Name:</td>
<td><input type=text name="author" value="<?php echo $row['bkauthor'];?>"></td>
</tr>
<tr>
<td>Edition: </td>
<td><input type=text name="edition" value="<?php echo $row['bkedition'];?>"></td>
</tr>
<tr>
<td>Publisher:</td>
<td> <input type=text name="publisher" value="<?php echo $row['bkpublisher'];?>"></td>
</tr>
<tr>
<td>No Of Copies:</td>
<td><input type=text name="copy" value="<?php echo $row['bkcopy'];?>"></td>
</tr>
<tr>
<td colspan=2 align=center><input type=SUBMIT value=Update id="submit"></td>
</tr>
</table>
</form>
