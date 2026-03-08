<?php 
//$print_r($_SESSION); 
include ('header.php');
//echo $_SESSION['id'];
//$print_r($SESSION); die();
 ?>
        <div class="clearfix"></div>
		
                <!-- top tiles -->
                <div class="row tile_count">
					<!-- <div class="animated flipInY col-md-2 col-sm-4 col-xs-6 tile_stats_count">
                        <div class="left"></div>
                     <a href="admin.php">   <div class="right">
							<?php
				// 			$result = mysqli_query($con,"SELECT * FROM admin");
				// 			$num_rows = mysqli_num_rows($result);
							?>
				
                            <span class="count_top"><i class="fa fa-users"></i> Admin</span>
				
                            <div class="count green"><?php echo $num_rows; ?></div>
							 <span class="count_bottom"> Total of Admin</span>
							 

                        </div>
                        </a>
                    </div>-->
					<div class="animated flipInY col-md-2 col-sm-4 col-xs-6 tile_stats_count">
                        <div class="left"></div>
                       <a href="user.php"> <div class="right">
							<?php
							$result = mysqli_query($con,"SELECT * FROM user");
							$num_rows = mysqli_num_rows($result);
							?>
				
                            <span class="count_top"><i class="fa fa-male"></i> <i class="fa fa-female"></i> Student & Teacher</span>
				
                            <div class="count green"><?php echo $num_rows; ?></div>
							 <span class="count_bottom">Total of Members</span>							
                        </div>
                        </a>
                    </div>
					<div class="animated flipInY col-md-2 col-sm-4 col-xs-6 tile_stats_count">
                        <div class="left"></div>
                       <a href="book.php"> <div class="right">
							<?php
							$result = mysqli_query($con,"SELECT * FROM book");
							$num_rows = mysqli_num_rows($result);
							?>
				
                            <span class="count_top"><i class="fa fa-book"></i> Books</span>
				
                            <div class="count green"><?php echo $num_rows; ?></div>
							 <span class="count_bottom ">Total of Books</span>                     
					  </div>
					  </a>
                    </div>
					<div class="animated flipInY col-md-2 col-sm-4 col-xs-6 tile_stats_count">
                        <div class="left"></div>
                       <a href="borrowed.php"> <div class="right">
							<?php
							$result = mysqli_query($con,"SELECT * FROM borrow_book where borrowed_status='borrowed'");
							$num_rows = mysqli_num_rows($result);
							?>
				
                            <span class="count_top"><i class="fa fa-book"></i> Book Borrowed</span>
				
                            <div class="count green"><?php echo $num_rows; ?></div>
							 <span class="count_bottom ">Total of Book Borrowed</span>
                        </div>
                        </a>
                    </div>
					<div class="animated flipInY col-md-2 col-sm-4 col-xs-6 tile_stats_count">
                      <div class="left"></div>
                       <a href="returned_book.php"> <div class="right">
							<?php
							$result = mysqli_query($con,"SELECT * FROM return_book");
							$num_rows = mysqli_num_rows($result);
							?>
				
                            <span class="count_top"><i class="fa fa-book"></i> Book Returned</span>
				
                            <div class="count green"><?php echo $num_rows; ?></div>
							 <span class="count_bottom ">Total of Book Returned</span>							
                        </div>
                        </a>
                    </div>

                </div>
                <div class="row">
                    <div class="col-xs-12 text-center"><br/>
                        <a href="borrow.php" class="btn btn-primary btn-large"><i class="fa fa-send"></i> Issue/Return Book</a>
                    </div>
                </div>
                <!-- /top tiles -->
				
				


				

<?php include ('footer.php'); ?>