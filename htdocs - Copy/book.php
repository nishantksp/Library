<?php include ('header1.php'); ?>
 
          
        <!-- Script -->
       
        <div class="page-title">
            <div class="title_left">
                <h3>
					<small>Home /</small> Books
                </h3>
            </div>
        </div>
        <div class="clearfix"></div>
 
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
							<a href="book_print.php" target="_blank" style="background:none;">
							<button class="btn btn-danger pull-right"><i class="fa fa-print"></i> Print Books List</button>
							</a>

							 <?php	if(isset($_GET['search'])){ ?>
                            	<a href="print_barcode1.php?datefrom=<?php echo $_GET['datefrom']; ?>&dateto=<?php echo $_GET['dateto']; ?>&printsearch" target="_blank" style="background:none;">
                            		<button class="btn btn-danger  pull-right"><i class="fa fa-print"></i> Print Books Barcode</button>
							</a>
                            <?php	} else { ?>
							<a href="print_barcode1.php" target="_blank" style="background:none;">
							<button class="btn btn-danger pull-right"><i class="fa fa-print"></i> Print Books Barcode</button>
							</a>
						<?php } ?>




							
							<br />
							<br />
                    <div class="x_title">
                        <h2><i class="fa fa-book"></i> Book List</h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li>
							<a href="add_book.php" style="background:none;">
							<button class="btn btn-primary"><i class="fa fa-plus"></i> Add Book</button>
							</a>
							</li>
                            
                        </ul>
                        <div class="clearfix"></div>
							<ul class="nav nav-pills">
								<li role="presentation" class="active"><a href="book.php">All</a></li>
								<li role="presentation" ><a href="new_books.php">New Books</a></li>
								<li role="presentation"><a href="old_books.php">Old Books</a></li>
								<li role="presentation"><a href="lost_books.php">Lost Books</a></li>
								<li role="presentation"><a href="damage_books.php">Damaged Books</a></li>
								<li role="presentation"><a href="sub_rep.php">Subject for Replacement Books</a></li>
								<li role="presentation"><a href="hard_bound.php">Hardbound Books</a></li>
							</ul>
                        <div class="clearfix"></div>
                        <form method="POST" action="book1.php" class="form-inline">
                                <div class="control-group">
                                    <div class="controls">
                                        <div class="col-md-3">
                                            <input type="date" style="color:black;" value="<?php echo date('Y-m-d'); ?>" name="datefrom" class="form-control has-feedback-left" placeholder="Date From" aria-describedby="inputSuccess2Status4" required />
                                            <span class="fa fa-calendar-o form-control-feedback left" aria-hidden="true"></span>
                                            <span id="inputSuccess2Status4" class="sr-only">(success)</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="control-group">
                                    <div class="controls">
                                        <div class="col-md-3">
                                            <input type="date" style="color:black;" value="<?php echo date('Y-m-d'); ?>" name="dateto" class="form-control has-feedback-left" placeholder="Date To" aria-describedby="inputSuccess2Status4" required />
                                            <span class="fa fa-calendar-o form-control-feedback left" aria-hidden="true"></span>
                                            <span id="inputSuccess2Status4" class="sr-only">(success)</span>
                                        </div>
                                    </div>
                                </div>
                               
                               
                               
                               
								<button type="submit" name="search" class="btn btn-primary btn-outline"><i class="fa fa-calendar-o"></i> Search</button>
								
						</form>
                    </div>
                    <div class="x_content">
                        <!-- content starts here -->

						<div class="table-responsive" >
            <!-- Table -->
            <table cellpadding="0" cellspacing="0" border="0" class="display dataTable table-striped table-bordered" id='empTable' >
                <thead>
                <tr>
                                   
									
									 
									<th>Title</th>
									<th>ISBN</th>
									<th>Author/s</th>
									<th>Purchase date</th>
									<th>Price</th>
									<th>Bill No.</th>
									<th>Total Copies</th>
									<th>Avl Copies</th>
									<th>Category</th>
									<th>Status</th>
									<th>Added On</th>
									<th>Remarks</th>
									<th>Barcode</th>
									<th>Action</th>

                </tr>
                </thead>
                
            </table>
        </div>
        
<?php
							$result= mysqli_query($con,"select * from book order by book_id DESC ") or die (mysqli_error());
							while ($row= mysqli_fetch_array ($result) ){
							$id=$row['book_id'];
							$booktitle =$row['book_title'];
						
							?>
                <div class="modal fade" id="delete<?php  echo $id;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
									<div class="modal-dialog">
										<div class="modal-content">
										<div class="modal-header">
											<h4 class="modal-title" id="myModalLabel"><i class="glyphicon glyphicon-book"></i> <?php  echo $booktitle;?></h4>
										</div>
										<div class="modal-body">
												<div class="alert alert-danger">
													Are you sure you want to delete?
												</div>
												<div class="modal-footer">
												<button class="btn btn-inverse" data-dismiss="modal" aria-hidden="true"><i class="glyphicon glyphicon-remove icon-white"></i> No</button>
												<a href="delete_book.php<?php echo '?book_id='.$id; ?>" style="margin-bottom:5px;" class="btn btn-primary"><i class="glyphicon glyphicon-ok icon-white"></i> Yes</a>
												</div>
										</div>
										</div>
									</div>
									</div>
<?php } ?>

                        <!-- content ends here -->
                    </div>
                </div>
            </div>
        </div>
<?php
										
include('include/dbcon.php');
  	if(isset($_POST['addcopy'])){
  		$book_id1=$_POST['book_id'];
  		//echo "book_id"; die();
$result_book= mysqli_query($con,"SELECT * from book where book_id= $book_id1 ") or die (mysqli_error());
  while ($row_book= mysqli_fetch_array ($result_book) ){
  	$total_book_copies=$row_book['total_book_copies']+$_POST['addcopy'];
  	$book_copies=$row_book['book_copies']+$_POST['addcopy'];
  		mysqli_query($con," UPDATE book SET total_book_copies = '$total_book_copies', book_copies='$book_copies'  WHERE book_id = '$book_id1' ")or die(mysqli_error());
echo "<script>alert('Successfully Updated Book Info!'); window.location='book.php'</script>";
}
} 

  ?>

<?php include ('footer1.php'); ?>