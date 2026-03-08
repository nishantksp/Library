<?php 
include ('include/dbcon.php');
include ('session.php');
?>
<html>

<head>
		<title>Library Management System</title>
		
		<style>
		
		
.container {
	width:100%;
	margin:auto;
}
		
.table {
    width: 100%;
    margin-bottom: 20px;
}	

.table-striped tbody > tr:nth-child(odd) > td,
.table-striped tbody > tr:nth-child(odd) > th {
    background-color: #f9f9f9;
}

@media print{
#print {
display:none;
}
.barcode-list li{
    margin:10px;
}
}

#print {
	width: 90px;
    height: 30px;
    font-size: 18px;
    background: #000;
    color:#fff;
    border-radius: 4px;
	margin-left:28px;
	cursor:hand;
	position:relative;
	z-index:1;
}
		.barcode-list{
			display: block;
			flex-wrap: wrap;
			justify-content: left;
			padding: 0px;
		}
		.barcode-list li{
			list-style: none;
			width: 32%;
			display:inline-block;
			margin: 10px 0;
		}
		.barcode-list li div{
		    display:flex;
		    flex-direction:column;
		    align-items:start;
		    justify-content:center;
		}
		
		.barcode-list li p{
		    width:100%;
			margin: 0;
		}
		</style>
<script>
function printPage() {
    window.print();
}
</script>
		
</head>


<body>
	<div class = "container">
		<div id = "header">
		<br/>
				<?php include('print-header.php'); ?>
			
<button type="submit" id="print" onclick="printPage()">Print</button>	
			<p style = "margin-left:30px; margin-top:50px; font-size:14pt; font-weight:bold;">Members Barcode&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
        <div align="right">
		<b style="color:blue;">Date Prepared:</b>
		<?php include('currentdate.php'); ?>
        </div>			
		<br/>
		<br/>
<?php
if(isset($_GET['datefrom'])&& $_GET['datefrom']!=null){
	$result= mysqli_query($con,"SELECT * from user where user_added BETWEEN '".$_GET['datefrom']." 00:00:01' and '".$_GET['dateto']." 23:59:59' order by user_id DESC") or die (mysqli_error());
} else {
							$result= mysqli_query($con,"select * from book 
							LEFT JOIN category ON book.category_id = category.category_id 
							order by book_id DESC") or die (mysqli_error());
						}
?>

<?php
if(isset($_GET['level'])&& $_GET['level']!=null){
	$result= mysqli_query($con,"SELECT * from user where level='".$_GET['level']."' AND section='".$_GET['section']."' order by user_id DESC") or die (mysqli_error());
	?>
	Class <?php echo ($_GET['level']); ?> Section <?php echo ($_GET['section']); ?>
<?php
}
?>
						<ul class="barcode-list">
<?php
							while ($row= mysqli_fetch_array ($result) ){
							$id=$row['user_id'];
?>
							<li>
							    <div>
							        <p style="text-align:center;"><?php	echo "<img src = 'BCG/html/image.php?filetype=PNG&dpi=72&scale=2&rotation=0&font_family=Arial.ttf&font_size=10&text=".$row['school_number']."&thickness=30&start=NULL&code=BCGcode128' />";?></p>
    								<!--<p style="text-align:center;"><?php echo $row['school_number']; ?></p>-->
    								<p style="text-align:center;"><?php echo $row['firstname']." ".$row['middlename']." ".$row['lastname']; ?></p>
    								<!--<p style="text-align:center;"><?php echo $row['level']; ?></p>-->
    								<!--<p style="text-align:center;"><?php echo $row['section']; ?></p>-->
								</div>
							</li>
							
							<?php 
							}					
							?>
						
<br />
<br />
							<?php
								include('include/dbcon.php');
								$user_query=mysqli_query($con,"select * from admin where admin_id='$id_session'")or die(mysqli_error());
								$row=mysqli_fetch_array($user_query); {
							?>        <h2><i class="glyphicon glyphicon-user"></i> <?php echo '<span style="color:blue; font-size:15px;">Prepared by:'."<br /><br /> ".$row['firstname']." ".$row['lastname']." ".'</span>';?></h2>
								<?php } ?>


			</div>
	
	
	
	

	</div>
</body>


</html>