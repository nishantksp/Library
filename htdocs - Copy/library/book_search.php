<?php require ('include/dbcon.php'); ?>
<!DOCTYPE html>
<html lang="en">


<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Library Management System</title>

    <!-- Bootstrap core CSS -->

    <link href="css/bootstrap.min.css" rel="stylesheet">

    <link href="fonts/css/font-awesome.min.css" rel="stylesheet">
    <link href="css/animate.min.css" rel="stylesheet">
    <!-- Custom styling plus plugins -->
    <link href="css/custom.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/maps/jquery-jvectormap-2.0.1.css" />
    <link href="css/icheck/flat/green.css" rel="stylesheet" />
    <link href="css/floatexamples.css" rel="stylesheet" type="text/css" />
    <link href="css/datatables/tools/css/dataTables.tableTools.css" rel="stylesheet">
    <!-- select2 -->
    <link href="css/select/select2.min.css" rel="stylesheet">
	
    <!-- Bootstrap core CSS -->

    <link href="css/bootstrap.min.css" rel="stylesheet">

    <link href="fonts/css/font-awesome.min.css" rel="stylesheet">
    <link href="css/animate.min.css" rel="stylesheet">

    <!-- Custom styling plus plugins -->
    <link href="css/custom.css" rel="stylesheet">
    <link href="css/icheck/flat/green.css" rel="stylesheet">
    <!-- ion_range -->
    <link rel="stylesheet" href="css/normalize.css" />
    <link rel="stylesheet" href="css/ion.rangeSlider.css" />
    <link rel="stylesheet" href="css/ion.rangeSlider.skinFlat.css" />

    <!-- colorpicker -->
    <link href="css/colorpicker/bootstrap-colorpicker.min.css" rel="stylesheet">
    

    <!-- ion_range -->
    <link rel="stylesheet" href="css/normalize.css" />
    <link rel="stylesheet" href="css/ion.rangeSlider.css" />
    <link rel="stylesheet" href="css/ion.rangeSlider.skinFlat.css" />
	<link id="bootstrap-style" href="css/slide.css" rel="stylesheet">
    
    
    <!--[if lt IE 9]>
        <script src="../assets/js/ie8-responsive-file-warning.js"></script>
        <![endif]-->

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
          <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
          <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->

</head>


<body class="nav-md">


    <div class="container body">
        <div class="main_container">

					<!-- page content -->
					<div class="right_col" role="main">
						<div class="right-side-content">


        <div class="page-title">
            <div class="title_left">
                <h3>
					Search Book Availability
                </h3>
            </div>
        </div>
        <div class="clearfix"></div>
 
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
					
                    <div class="x_content">
                        <!-- content starts here -->
                        <div class="row">
                        	
                        		<form method="post" action="">
                        			<div class="col-md-6 col-xs-12">
                                        <select name="book_title" class="select2_single form-control" required="required" tabindex="-1" >
										<option value="0">Select Book</option>
										<?php
										$result= mysqli_query($con,"select distinct book_title from book") or die (mysqli_error($con));
										while ($row= mysqli_fetch_array ($result) ){
										$id=$row['book_id'];
										?>
                                            <option value="<?php echo $row['book_title']; ?>"><?php echo $row['book_title']; ?></option>
										<?php } ?>
                                        </select>  
                                    </div>
                                    <div class="col-md-4 col-xs-12">
										<button name="submit" type="submit" class="btn btn-primary" style="width:100%;margin-top:5px;"><i class="glyphicon glyphicon-log-in"></i> Search Availability</button>
									</div>
								</form>
                        	
                        </div>
                        
						<?php
						if(isset($_POST['submit'])){
                        $book_title = $_POST['book_title'];
						//		$category = $_POST['category'];
						//		$author = $_POST['author'];
						//$book_pub = $_POST['book_pub'];
                    	$result= mysqli_query($con,"SELECT * from book where book_title='$book_title' ") OR die (mysqli_error($con));
                    	$row=mysqli_fetch_assoc($result);
                    	//$count=$row['book_copies'];
                        echo "<span style='color:red;font-size:16px;font-weight:bold;Times New Roman, Times, serif';>Total Available Copies =  </span>";
                        echo $row['book_copies'];
                    }
                        ?>
                        <br><br><br>


                        <!-- Showing Search Result of books -->
                       
	
							
							<?php
									if(isset($_POST['submit'])){
							$result= mysqli_query($con,"SELECT * from book where book_title='$book_title' order by book_id DESC ") OR die (mysqli_error($con));
						}
						else{
							//$result= mysqli_query($con,"SELECT * from book where book_title='$book_title' order by book_id DESC ") OR die (mysqli_error($con));
							}

							while ($row= mysqli_fetch_array ($result) ){
							$id=$row['book_id'];

							?>
								<p><strong>Title:</strong> <?php echo $row['book_title']; ?></p>
                                <p><strong>Barcode:</strong> <?php echo $row['book_barcode']; ?></p>
								<p><strong>Authors:</strong> <?php echo $row['author']."<br />".$row['author_2']; ?></p>
								<p><strong>Status:</strong> <?php echo $row['remarks']; ?></p>
							<?php  }?>
						
						
                        <!-- books end -->

						
                        <!-- content ends here -->
                    </div>
                </div>
            </div>
        </div>

<?php include ('footer.php'); ?>