<?php include ('header.php'); ?>

        <div class="page-title">
            <div class="title_left">
                <h3>
					<small>Home /</small> Books Not in Use
                </h3>
            </div>
        </div>
        <div class="clearfix"></div>
 
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
<!--	<div class="col-xs-3">
		<form method="POST" action="sort_returned_book.php">
		<input type="date" class="form-control" name="sort" value="<?php //echo date('Y-m-d'); ?>">
		<button type="submit" class="btn btn-primary btn-outline" style="margin:-34px -195px 0px 0px; float:right;" name="ok"><i class="fa fa-calendar-o"></i> Sort By Date Returned</button>
		</form>
	</div>
-->
                        <h2><i class="fa fa-book"></i>  Books Not in Use</h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li>
                            <?php	if(isset($_GET['search'])){ ?>
                            	<a href="print_notinuse_books.php?datefrom=<?php echo $_GET['datefrom']; ?>&dateto=<?php echo $_GET['dateto']; ?>?>&printsearch" target="_blank" style="background:none;">
                            		<button class="btn btn-danger"><i class="fa fa-print"></i> Print</button>
							</a>
                            <?php	} else { ?>
							<a href="print_notinuse_books.php" target="_blank" style="background:none;">
							<button class="btn btn-danger"><i class="fa fa-print"></i> Print</button>
							</a>
						<?php } ?>
							</li>
                            
                        </ul>
                        <div class="clearfix"></div>
		<!--- sort -->
						<form method="GET" action="" class="form-inline">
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
                               
                               
                            
                               
                                    <div class="controls">
                                        <div class="col-md-3">
								<button type="submit" name="search" class="btn btn-primary btn-outline"><i class="fa fa-calendar-o"></i> Search</button>
							</div>
						</div>
								
						</form>
                    </div>
                       <!--         <div class="pull-right">
                                    <div class="span">
											<form method="POST" target="_blank" action="print_returned_book.php">
												<button name="print" class="btn btn-danger">
													<i class="fa fa-print"></i>
													Print
												</button>
											</form>
									</div>
                                </div>
							-->
                    <div class="x_content">
                        <!-- content starts here -->

						<div class="table-responsive">							
							<?php
							$where ="";
							
							if(isset($_GET['search'])){
								$where = " (date(b.date_borrowed) between '".date("Y-m-d",strtotime($_GET['datefrom']))."' and '".date("Y-m-d",strtotime($_GET['dateto']))."' ) ";
							
							}
							if($where!=null){
							// 	$return_query= mysqli_query($con,"SELECT * from borrow_book 
						 //   JOIN book ON borrow_book.book_id = book.book_id 
						 //   JOIN user ON borrow_book.user_id = user.user_id 
							// where $where order by borrow_book.borrow_book_id DESC") or die (mysqli_error());
							// 	$return_count = mysqli_num_rows($return_query);
								 $return_query= mysqli_query($con,"SELECT * FROM book a WHERE NOT EXISTS ( SELECT * FROM borrow_book b WHERE $where AND a.book_id = b.book_id )") or die (mysqli_error());
								$return_count = mysqli_num_rows($return_query);
								

							} else {
							// $return_query= mysqli_query($con,"SELECT * from book 
						 //    JOIN borrow_book ON book.book_id = borrow_book.book_id 
						 
						 // order by borrow_book.borrow_book_id DESC") or die (mysqli_error());
							// 	$return_count = mysqli_num_rows($return_query);


                              $return_query= mysqli_query($con,"SELECT * FROM book a WHERE NOT EXISTS ( SELECT * FROM borrow_book b WHERE a.book_id = b.book_id )") or die (mysqli_error());
								$return_count = mysqli_num_rows($return_query);



							}
								
							// $count_penalty = mysqli_query($con,"SELECT sum(book_penalty) FROM return_book ")or die(mysqli_error());
							// $count_penalty_row = mysqli_fetch_array($count_penalty);
							
							?>
							<table cellpadding="0" cellspacing="0" border="0" class="table table-striped table-bordered" id="example">
								
                                <!-- <div class="pull-left">
                                    <div class="span"><div class="alert alert-info"><i class="icon-credit-card icon-large"></i>&nbsp;Total Amount of Penalty:&nbsp;<?php echo "Rs ".$count_penalty_row['sum(book_penalty)'].".00"; ?></div></div>
                                </div> -->
								
							<thead>
								<tr>
									<th>Barcode</th>
									<!-- <th>Borrower Name</th> -->
									<th>Title</th>
								-	<th>Author</th>
									<th>ISBN</th>	
								<!-- 	<th>Date Borrowed</th>
									<th>Due Date</th> -->
									<!-- <th>Date Returned</th> -->
									<!-- <th>Penalty</th> -->
								</tr>
							</thead>
							<tbody>
<?php
							while ($return_row= mysqli_fetch_array ($return_query) ){
							$id=$return_row['book_id'];
?>
							<tr>
								<td><?php echo $return_row['book_barcode']; ?></td>
								<td style="text-transform: capitalize"><?php echo $return_row['book_title']; ?></td>
								<td style="text-transform: capitalize"><?php  echo $return_row['author']; ?></td>
								<td><?php  echo $return_row['isbn']; ?></td>
							</tr>
							
							<?php 
							}
							if ($return_count <= 0){
								echo '
									<table style="float:right;">
										<tr>
											<td style="padding:10px;" class="alert alert-danger">No Books found it this range</td>
										</tr>
									</table>
								';
							} 							
							?>
							</tbody>
							</table>
						</div>
						
                        <!-- content ends here -->
                    </div>
                </div>
            </div>
        </div>

<?php include ('footer.php'); ?>
 <script>
   $(document).on('change','#cat_change',function()
  {
    var value = $(this).val();
    
    $.ajax({
      type:'post',
      url:'getsub.php',
      data:
      {
        catid:value
      },
      success:function(data)
      {
        $('#sub_list').html(data);
      }
    });
  });
  </script>