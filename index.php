<?php
include 'header.php';
?>
<div id="main-content">
    <h2>ALL RECORDS</h2>
<?php
  $conn=mysqli_connect("localhost","root","","crud") or die("Connection Failed");
  $sql="select * from students join studentclass where students.sclass=studentclass.cid";
  $result= mysqli_query($conn,$sql) or die("query failed");
  if(mysqli_num_rows($result)>0) {
 ?>
   <table width='900px'>
    <tr>
        <th>ID</th>                                          
        <th>NAME</th> 
        <th>ADDRESS</th> 
        <th>CLASS</th> 
        <th>PHONE</th> 
        <th>ACTION</th>
</tr>
<?php
while($row=mysqli_fetch_assoc($result)){
  ?>
<tr>
     <td><?php echo $row['sid'];?></td>
     <td><?php echo $row['sname'];?></td>
     <td><?php echo $row['saddress'];?></td>
     <td><?php echo $row['cname'];?></td>
     <td><?php echo $row['sphone'];?></td>
     <td>
        <a href="edit.php?id=<?php echo $row['sid'];?>">Edit</a>
        <a href="delete-inline.php?id=<?php echo $row['sid'];?>">Delete</a>
     </td>
</tr>
<?php } ?>
</table>
  <?php
  }
  ?>
</div>
</body>
</html>