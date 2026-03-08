<?php 
include('include/dbcon.php');
$get_id=$_GET['book_id'];
$result= mysqli_query($con,"SELECT * from book where book_id= $get_id order by book_id DESC ") or die (mysqli_error());
  while ($row= mysqli_fetch_array ($result) ){
  	if($row['total_book_copies']==$row['book_copies']){
mysqli_query($con,"delete from book where book_id = '$get_id' ")or die(mysqli_error($con));
header('location:book.php');	
} else {
echo "<script>alert('Book Cannot Delete At This Moment! It may have issued to Someone'); window.location='book.php'</script>";
}
}
?>