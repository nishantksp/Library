<?php include ('header.php'); ?>

        <div class="page-title">
            <div class="title_left">
                <h3>
					<small>Home /</small> Members
                </h3>
            </div>
        </div>
        <div class="clearfix"></div>
 
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
							

                             <?php	if(isset($_GET['search1'])){ ?>
                            	<a href="print_barcode_u.php?datefrom=<?php echo $_GET['datefrom']; ?>&dateto=<?php echo $_GET['dateto']; ?>&printsearch" target="_blank" style="background:none;">
                            		<button class="btn btn-danger  pull-right"><i class="fa fa-print"></i> Print Members Barcode</button>
							</a>
                            <?php	}
                             elseif(isset($_GET['search'])){ ?>
                            	<a href="print_barcode.php?level=<?php echo $_GET['level']; ?>&section=<?php echo $_GET['section']; ?>&printsearch" target="_blank" style="background:none;">
                            		<button class="btn btn-danger  pull-right"><i class="fa fa-print"></i> Print Members Barcode</button>
							</a>
                            <?php	} else { ?>
							<a href="print_barcode.php" target="_blank" style="background:none;">
							<button class="btn btn-danger pull-right"><i class="fa fa-print"></i> Print Members Barcode</button>
							</a>
						<?php } ?>








							<!-- <a href="print_barcode.php?<?php if(isset($_GET['search'])){ echo'level=';echo$_GET['level'];echo'&section=';echo$_GET['section'];} ?>" target="_blank" style="background:none;">
							<button class="btn btn-danger pull-right"><i class="fa fa-print"></i> Print Members Barcode</button>
							</a> -->
							<br />
							<br />
                    <div class="x_title">
                        <h2><i class="fa fa-users"></i> Members Information</h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li>
							<a href="add_user.php" style="background:none;">
							<button class="btn btn-primary btn-outline"><i class="fa fa-plus"></i> Add Member</button>
							</a>
							</li>
                            <li>
							<a href="import_members.php" style="background:none;">
							<button class="btn btn-success btn-outline"><i class="fa fa-upload"></i> Import Members</button>
							</a>
							</li>
                        </ul>
 <div class="clearfix"></div>
		<!--- sort -->
						<form method="GET" action="" class="form-inline">
                                <!-- <div class="control-group">
                                    <div class="controls">
                                        <div class="col-md-3">
                                            <input type="date" style="color:black;" value="<?php // echo date('Y-m-d'); ?>" name="datefrom" class="form-control has-feedback-left" placeholder="Date From" aria-describedby="inputSuccess2Status4" required />
                                            <span class="fa fa-calendar-o form-control-feedback left" aria-hidden="true"></span>
                                            <span id="inputSuccess2Status4" class="sr-only">(success)</span>
                                        </div>
                                    </div>
                                </div> -->
                               
                               
                                 <div class="control-group">
                                    <div class="controls">
                                        <div class="col-md-3">
                                            <select name="level" id="cat_change" tabindex="" class="select form-control" style="width: 90%" required>
                                           <option value="">Select Class</option>
                                         <?php 
                        $sk = mysqli_query($con,"select * from class");
                        while($h = mysqli_fetch_assoc($sk))
                        {
                        ?>
                        <option value="<?php echo $h['name'];?>" ><?php echo $h['name'];?></option>
                        <?php } ?>
                                        </select>
                                            <!-- <span class="fa fa-calendar-o form-control-feedback left" aria-hidden="true"></span>
                                            <span id="inputSuccess2Status4" class="sr-only">(success)</span> -->
                                        </div>
                                    </div>
                                </div>
                                <div class="control-group">
                                    <div class="controls">
                                        <div class="col-md-3">
                                            <select id="sub_list" name="section" class="form-control" required>
                      <option value="">Select Section</option>

                        <?php 
                        $sk = mysqli_query($con,"select * from section ");
                        while($h = mysqli_fetch_assoc($sk))
                        {
                        ?>
                        <!--<option value="<?php echo $h['section'];?>" ><?php echo $h['section'];?></option>-->
                        <?php } ?>
                        
                        
                      </select>
                                            
                                           
                                        </div>
                                    </div>
                                </div>
                               
								<button type="submit" name="search" class="btn btn-primary btn-outline"><i class="fa fa-calendar-o"></i> Search</button>
								
						</form>  
						<h4 class="text-left text-primary">OR</h4>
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
                               
                               
                               
                               
								<button type="submit" name="search1" class="btn btn-primary btn-outline"><i class="fa fa-calendar-o"></i> Search By Date</button>
								
						</form>







						                  </div>
                    <div class="x_content">
                        <!-- content starts here -->

						<div class="table-responsive">
							<table cellpadding="0" cellspacing="0" border="0" class="table table-striped table-bordered" id="example">
								
							<thead>
								<tr>
							<!---		<th>Image</th>	-->
									<th>School ID</th>
									<th>Member Full Name</th>
									<th>Level</th>
									<th>Section</th>
									<!--<th>Status</th>-->
									<th>Added On</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
							
							
							<?php
							$sec ="";
							$lvl="";
							$where ="";
							$dt ="";
							$df="";
							if(isset($_GET['search'])){
								$sec = $_GET['section'];
								$lvl=$_GET['level'];
							} elseif (isset($_GET['search1'])){
								$dt =$_GET['dateto'];
								$df=$_GET['datefrom'];
							}
							if($lvl!=null){
								$result= mysqli_query($con,"SELECT * FROM user where level = '$lvl' AND section ='$sec' order by user_id DESC") or die (mysqli_error());
							
								

							} elseif($df!=null){
								
							
							$where = " (date(user_added) between '".date("Y-m-d",strtotime($_GET['datefrom']))."' and '".date("Y-m-d",strtotime($_GET['dateto']))."' ) ";
								$result= mysqli_query($con,"SELECT * from user where $where order by user_id DESC ") or die (mysqli_error());
							
								

							}


							 else {
							$result= mysqli_query($con,"select * from user order by user_id DESC") or die (mysqli_error());
							
							}
							
							
						
								
							// $count_penalty = mysqli_query($con,"SELECT sum(book_penalty) FROM return_book ")or die(mysqli_error());
							// $count_penalty_row = mysqli_fetch_array($count_penalty);
							while ($row= mysqli_fetch_array ($result) ){
							$id=$row['user_id'];
							
							?>
							<tr>
						<!---		<td>
								<?php // if( $row['user_image'] != ""): ?>
								<img src="upload/<?php // echo $row['user_image']; ?>" width="100px" height="100px" style="border:4px groove #CCCCCC; border-radius:5px;">
								<?php // else: ?>
								<img src="images/user.png" width="100px" height="100px" style="border:4px groove #CCCCCC; border-radius:5px;">
								<?php // endif; ?>
								</td>  either this <td><a target="_blank" href="view_members_barcode.php?code=<?php // echo $row['school_number']; ?>"><?php // echo $row['school_number']; ?></a></td> -->
								<td><a target="_blank" href="print_barcode_individual.php?code=<?php echo $row['school_number']; ?>"><?php echo $row['school_number']; ?></a></td> 
								<td><?php echo $row['firstname']." ".$row['middlename']." ".$row['lastname']; ?></td>
								<td><?php echo $row['level']; ?></td> 
								<td><?php echo $row['section']; ?></td> 
								<!--<td><?php echo $row['status']; ?></td> -->
								<td><?php echo date("M d, Y ", strtotime($row['user_added'])); ?></td>
								<td>
									<a class="btn btn-primary" for="ViewAdmin" href="view_user.php<?php echo '?user_id='.$id; ?>">
										<i class="fa fa-search"></i>
									</a>
									<a class="btn btn-warning" for="ViewAdmin" href="edit_user.php<?php echo '?user_id='.$id; ?>">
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
											<h4 class="modal-title" id="myModalLabel"><i class="glyphicon glyphicon-user"></i> User</h4>
										</div>
										<div class="modal-body">
												<div class="alert alert-danger">
													Are you sure you want to delete?
												</div>
												<div class="modal-footer">
												<button class="btn btn-inverse" data-dismiss="modal" aria-hidden="true"><i class="glyphicon glyphicon-remove icon-white"></i> No</button>
												<a href="delete_user.php<?php echo '?user_id='.$id; ?>" style="margin-bottom:5px;" class="btn btn-primary"><i class="glyphicon glyphicon-ok icon-white"></i> Yes</a>
												</div>
										</div>
										</div>
									</div>
									</div>
								</td> 
							</tr>
							<?php } ?>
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