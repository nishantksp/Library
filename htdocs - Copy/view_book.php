<?php include ('header.php'); ?>

        <div class="page-title">
            <div class="title_left">
                <h3>
					<small>Home / Books</small> / View Individual
                </h3>
            </div>
        </div>
        <div class="clearfix"></div>
 
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2><i class="fa fa-info"></i> Individual Information</h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li>
							<a href="book.php" style="background:none;">
							<button class="btn btn-primary"><i class="fa fa-arrow-left"></i> Back</button>
							</a>
							</li>
                           
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <!-- content starts here -->

						<div class="table-responsive">
							
<?php
			   
		if (isset($_GET['book_id']))
		$id=$_GET['book_id'];
		$result1 = mysqli_query($con,"SELECT * FROM book 
		LEFT JOIN category on book.category_id = category.category_id 
		WHERE book_id='$id'");
		while($row = mysqli_fetch_array($result1)){
		?>
							<ul class="detailslist">
								<li>
								<?php if($row['book_image'] != ""): ?>
								<img src="upload/<?php echo $row['book_image']; ?>" width="150px" height="180px" style="border:4px groove #CCCCCC; border-radius:5px;">
								<?php else: ?>
								<img src="images/book_image.jpg" width="150px" height="180px" style="border:4px groove #CCCCCC; border-radius:5px;">
								<?php endif; ?>
								</li> 
								<li><strong>Barcode</strong><?php echo $row['book_barcode']; ?></li>
								<li><strong>Title</strong><?php echo $row['book_title']; ?></li>
								<li><strong>Author/s</strong><?php echo $row['author']."&nbsp;".$row['author_2']."&nbsp;".$row['author_3']; ?></li>
								<li><strong>ISBN</strong><?php echo $row['isbn']; ?></li>
								<li><strong>Publication</strong><?php echo $row['book_pub']; ?></li>
								<li><strong>Publishers</strong><?php echo $row['publisher_name']; ?></li>
								<!--<li><strong>Copyright</strong><?php echo $row['copyright_year']; ?></li> -->
								<li><strong>Copies</strong><?php echo $row['book_copies']; ?></li> 
								<li><strong>category</strong><?php echo $row['classname']; ?></li> 
								<li><strong>Status</strong><?php echo $row['status']; ?></li> 
							</ul>
							<?php } ?>
							
						</div>
						
                        <!-- content ends here -->
                    </div>
                </div>
            </div>
        </div>

<?php include ('footer.php'); ?>