<?php 

include('include/dbcon.php');

$get_id=$_GET['id'];

mysqli_query($con,"delete from section where id = '$get_id' ")or die(mysqli_error());

header('location:section.php');
?>