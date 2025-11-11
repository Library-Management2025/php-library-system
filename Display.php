<html>

</html>
<?php
session_start();
$con=new mysqli('localhost','root','','Library',3307);
if(!$con)
{
    die ('couldnt connect:'.mysqli_error());
}

$sql="SELECT * FROM bookregister ";
if($data=mysqli_query($con,$sql))
{

    echo "<table border='2' width=70%  height=40% align=center>";
    echo "<tr>";
   echo "<th>Id</th>";
   echo "<th>Book Name</th>";
    echo "<th>Author Name</th>";
    echo "<th>Edition</th>";
   echo "<th>Publisher</th>";
    echo "<th>No of copy</th>";
  echo "<th colspan=2>Operations</th>";
      echo "</tr>";

    while ($row = mysqli_fetch_array($data))
    {
//$_SESSION['id']=$row['bkid'];
/* echo"<tr>";
    echo"<td>".$row['bkid']."</td>";
    echo"<td>".$row['bkname']."</td>";
    echo"<td>".$row['bkauthor']."</td>";
    echo"<td>".$row['bkedition']."</td>";
    echo"<td>".$row['bkpublisher']."</td>";
    echo"<td>".$row['bkcopy']."</td>";
    "<td><a href='edit.php?id=<?php echo $row["bkid"]; ?>'>EDIT</a></td>";
"<td><a href='delete.php?id=<?php echo $row["bkid"]; ?>'>DELETE</a></td>";

echo"</tr>";
 */   
?>
<tr>
<td><?php echo $row["bkid"]; ?></td>
<td><?php echo $row["bkname"]; ?></td>
<td><?php echo $row["bkauthor"]; ?></td>
<td><?php echo $row["bkedition"]; ?></td>
<td><?php echo $row["bkpublisher"]; ?></td>
<td><?php echo $row["bkcopy"]; ?></td>
<td><a href="edit.php?id=<?php echo $row["bkid"]; ?>">Edit</a></td>
<td><a href="delete.php?id=<?php echo $row["bkid"]; ?>">Delete</a></td>
</tr>
<?php 
 }  
}
?>