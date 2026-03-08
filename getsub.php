<?php include ('include/dbcon.php');

$cid = $_POST['catid'];
//echo $cid;die();

$c = $con->query("select * from section where class='".$cid."'");
?>
<option value="">Select Section</option>
<?php 

while($row = $c->fetch_assoc())
{
	?>
	<option value="<?php echo $row['section'];?>"><?php echo $row['section'];?></option>
	<?php 
}