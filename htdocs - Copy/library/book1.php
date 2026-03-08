<?php include ('header.php'); ?>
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

							 <?php	if(isset($_POST['search'])){ ?>
                            	<a href="print_barcode1.php?datefrom=<?php echo $_POST['datefrom']; ?>&dateto=<?php echo $_POST['dateto']; ?>&printsearch" target="_blank" style="background:none;">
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
                      <!--   <form method="GET" action="" class="form-inline">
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
								
						</form> -->
                    </div>
                    <div class="x_content">
                        <!-- content starts here -->

						<div class="table-responsive">
							<table cellpadding="0" cellspacing="0" border="0" class="table table-striped table-bordered" id="example">
								
							<thead>
								<tr>
									<th>Barcode</th>
									<th>S.H. No.</th>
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
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								 
							
							<?php

							$where ="";
							
							if(isset($_POST['search'])){
								$where = " (date(date_added) between '".date("Y-m-d",strtotime($_POST['datefrom']))."' and '".date("Y-m-d",strtotime($_POST['dateto']))."' ) ";
								$result= mysqli_query($con,"SELECT * from book where $where order by book_id DESC ") or die (mysqli_error());
							while ($row= mysqli_fetch_array ($result) ){
							$id=$row['book_id'];
							$category_id=$row['category_id'];
							
							$cat_query = mysqli_query($con,"select * from category where category_id = '$category_id'")or die(mysqli_error());
							$cat_row = mysqli_fetch_array($cat_query); ?> 
							<tr>
								
								<td><a target="_blank" href="print_barcode_individual1.php?code=<?php echo $row['book_barcode']; ?>"><?php echo $row['book_barcode']; ?></a></td>
								<td><?php echo $row['shno']; ?></td>
								<td style="word-wrap: break-word; width: 10em;"><?php echo $row['book_title']; ?></td>
								<td style="word-wrap: break-word; width: 10em;"><?php echo $row['isbn']; ?></td>
								<td style="word-wrap: break-word; width: 10em;"><?php echo $row['author']."<br />".$row['author_2']."<br />".$row['author_3']; ?></td>
								<td><?php echo $row['purchase_date']; ?></td> 
								<td><?php echo $row['price']; ?></td> 
								<td><?php echo $row['bill_number']; ?></td> 
								<td><?php echo $row['total_book_copies']; ?></td>
								<td><?php echo $row['book_copies']; ?></td>
								<td><?php echo $row['category_id']; ?></td> 
								<td><?php echo $row['status']; ?></td>
								<td><?php echo date("M d, Y ", strtotime($row['date_added'])); ?></td> 
								<td><?php echo $row['remarks']; ?></td> 
								<td>
									<a class="btn btn-primary" for="ViewAdmin" href="view_book.php<?php echo '?book_id='.$id; ?>">
										<i class="fa fa-search"></i>
									</a>
									<a class="btn btn-warning" for="ViewAdmin" href="edit_book.php<?php echo '?book_id='.$id; ?>">
									<i class="fa fa-edit"></i>
									</a>
								<a class="btn btn-danger" for="DeleteAdmin" href="#delete<?php echo $id;?>" data-toggle="modal" data-target="#delete<?php echo $id;?>">
										<i class="glyphicon glyphicon-trash icon-white"></i>
									</a>
								
			
									<!-- delete modal user -->
									<div class="modal fade" id="delete<?php  echo $id;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
									<div class="modal-dialog">
										<div class="modal-content">
										<div class="modal-header">
											<h4 class="modal-title" id="myModalLabel"><i class="glyphicon glyphicon-user"></i> Book</h4>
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
								</td> 
							</tr><?php
							}  } else {

							$result= mysqli_query($con,"select * from book order by book_id DESC ") or die (mysqli_error());
							while ($row= mysqli_fetch_array ($result) ){
							$id=$row['book_id'];
							$category_id=$row['category_id'];
							
							$cat_query = mysqli_query($con,"select * from category where category_id = '$category_id'")or die(mysqli_error());
							$cat_row = mysqli_fetch_array($cat_query);
						
							?>
							<tr>
								
								<td><a target="_blank" href="print_barcode_individual1.php?code=<?php echo $row['book_barcode']; ?>"><?php echo $row['book_barcode']; ?></a></td>
								<td><?php echo $row['shno']; ?></td>
								<td style="word-wrap: break-word; width: 10em;"><?php echo $row['book_title']; ?></td>
								<td style="word-wrap: break-word; width: 10em;"><?php echo $row['isbn']; ?></td>
								<td style="word-wrap: break-word; width: 10em;"><?php echo $row['author']."<br />".$row['author_2']."<br />".$row['author_3']; ?></td>
								<td><?php echo $row['purchase_date']; ?></td> 
								<td><?php echo $row['price']; ?></td> 
								<td><?php echo $row['bill_number']; ?></td> 
								<td><?php echo $row['total_book_copies']; ?> <button class="btn btn-primary" data-toggle="modal" data-target="#addbookcopies<?php echo $id;?>" style="width:20px;height: 20px;padding:0;" title="Add More Copies"><i class="fa fa-plus"></i></button></td>
								<td><?php echo $row['book_copies']; ?></td>
								<td><?php echo $row['category_id']; ?></td> 
								<td><?php echo $row['status']; ?></td>
								<td><?php echo date("M d, Y ", strtotime($row['date_added'])); ?></td>  
								<td><?php echo $row['remarks']; ?></td> 
								<td>
									<a class="btn btn-primary" for="ViewAdmin" href="view_book.php<?php echo '?book_id='.$id; ?>">
										<i class="fa fa-search"></i>
									</a>
									<a class="btn btn-warning" for="ViewAdmin" href="edit_book.php<?php echo '?book_id='.$id; ?>">
									<i class="fa fa-edit"></i>
									</a>
								<a class="btn btn-danger" for="DeleteAdmin" href="#delete<?php echo $id;?>" data-toggle="modal" data-target="#delete<?php echo $id;?>">
										<i class="glyphicon glyphicon-trash icon-white"></i>
									</a>
								
									<!-- Add Book Copies modal -->
									<div class="modal fade" id="addbookcopies<?php echo $id;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
										<div class="modal-dialog">
											<div class="modal-content modal-sm" style="margin:0 auto;">
											<div class="modal-header">
												<p>Add more copies for <b><?php echo $row['book_title']; ?></b></p>
											</div>
											<div class="modal-body">
														
													<form  method="post" >
														<input type="hidden" name="book_id" value="<?php echo $row['book_id'];?>">
														<input type="number" class="form-control" name="addcopy" placeholder="Add more available copies">
														<div class="modal-footer d-flex">
															<button class="btn btn-inverse" data-dismiss="modal" aria-hidden="true"><i class="glyphicon glyphicon-remove icon-white"></i> Cancel</button>
															<button type="submit" name="addbook" class="btn btn-primary" ><i class="glyphicon glyphicon-plus icon-white"></i> Update</button>
															
														</div>
													</form>
												</div>
											</div>
										</div>
									</div>

									<!-- delete modal user -->
									<div class="modal fade" id="delete<?php  echo $id;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
									<div class="modal-dialog">
										<div class="modal-content">
										<div class="modal-header">
											<h4 class="modal-title" id="myModalLabel"><i class="glyphicon glyphicon-user"></i> Book</h4>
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
								</td> 
							</tr>
							<?php } } ?>
							</tbody>
							</table>
						</div>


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

<?php include ('footer.php'); ?>