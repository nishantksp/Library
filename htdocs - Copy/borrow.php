<?php include ('header.php'); ?>

        <div class="page-title">
            <div class="title_left">
                <h3>
					<small>Home /</small> Borrow
                </h3>
            </div>
        </div>
        <div class="clearfix"></div>

        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    
                    <div class="x_content">
                        <!-- content starts here -->

<div class="">
<div class="row">
	<div class="col-md-4"></div>
	<div class="col-md-4">
	
	 <div id="reader" style="width:100%;min-width:330px;"></div>
		 <script src="js/html5-qrcode.min.js"></script>
	<script>
	  var html5QrcodeScanner = new Html5QrcodeScanner(
	    "reader", { fps: 20, qrbox: 250 });
	function onScanSuccess(decodedText, decodedResult) {
	   // console.log(`Scan result: ${decodedText}`, decodedResult);
	   location.assign("./borrow_book.php?school_number=" + decodedText);
	    html5QrcodeScanner.clear();
	}

	html5QrcodeScanner.render(onScanSuccess);
	</script>
						<form method="post" action="">
                                        <select name="school_number" class="select2_single form-control" required="required" tabindex="-1" >
										<option value="0">Select School ID Number</option>
										<?php
										$result= mysqli_query($con,"select * from user where status = 'Active' ") or die (mysqli_error());
										while ($row= mysqli_fetch_array ($result) ){
										$id=$row['user_id'];
										?>
                                            <option value="<?php echo $row['school_number']; ?>"><?php echo $row['school_number']; ?> - <?php echo $row['firstname']; ?></option>
										<?php } ?>
                                        </select>
				<br />
				<br />
						<button name="submit" type="submit" class="btn btn-primary" style="margin-left:110px;"><i class="glyphicon glyphicon-log-in"></i> Submit</button>
						</form>

<?php
	include ('include/dbcon.php');

	if (isset($_POST['submit'])) {

	$school_number = $_POST['school_number'];

	$sql = mysqli_query($con,"SELECT * FROM user WHERE school_number = '$school_number' ");
	$count = mysqli_num_rows($sql);
	$row = mysqli_fetch_array($sql);

		if($count <= 0){
			echo "<div class='alert alert-success'>".'No match found for the School ID Number'."</div>";
		}else{
			$school_number = $_POST['school_number'];
			echo ('<script> location.href="borrow_book.php?school_number='.$school_number.'";</script');
		}
	}
?>

	</div>
	<div class="col-md-4"></div>
</div>
</div>			
                        <!-- content ends here -->
                    </div>
                </div>
            </div>
        </div>

<?php include ('footer.php'); ?>