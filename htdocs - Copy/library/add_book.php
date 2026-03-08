
<?php

            include ('include/dbcon.php');
                        $query = mysqli_query($con,"SELECT * FROM `barcode` ORDER BY mid_barcode DESC ") or die (mysqli_error());
                        $fetch = mysqli_fetch_array($query);
                        $mid_barcode = $fetch['mid_barcode'];
                        
                        $new_barcode =  $mid_barcode + 1;
                        $pre_barcode = "VNHS";
                        $suf_barcode = "LMS";
                        $generate_barcode = $pre_barcode.$new_barcode.$suf_barcode;
?>

<?php include ('header.php'); ?>

        <div class="page-title">
            <div class="title_left">
                <h3>
                    <small>Home / Books /</small> Add Book
                </h3>
            </div>
        </div>
        <div class="clearfix"></div>
 
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2><i class="fa fa-plus"></i> Add Book</h2>
                        
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <!-- content starts here -->

                            <form method="post" enctype="multipart/form-data" class="form-horizontal form-label-left">
                            <input type="hidden" name="new_barcode" value="<?php echo $new_barcode; ?>">
                                 
                                  <div class="form-group">
                                    <label class="control-label col-md-4" for="last-name">S.H.No.
                                    </label>
                                   <div class="col-md-4">
                                        <input type="text" name="shno" id="last-name2" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="first-name">Title <span class="required" style="color:red;">*</span>
                                    </label>
                                    <div class="col-md-4">
                                        <input type="text" name="book_title" id="first-name2" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="first-name">Author 1 <span class="required" style="color:red;">*</span>
                                    </label>
                                    <div class="col-md-4">
                                        <input type="text" name="author" id="first-name2" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="first-name">Author 2
                                    </label>
                                    <div class="col-md-4">
                                        <input type="text" name="author_2" id="first-name2" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="first-name">Author 3
                                    </label>
                                    <div class="col-md-4">
                                        <input type="text" name="author_3" id="first-name2" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="first-name">Purchase Date
                                    </label>
                                    <div class="col-md-4">
                                        <input type="date" style="color:black;" value="<?php echo date('Y-m-d'); ?>" name="purchase_date" class="form-control has-feedback-left" placeholder="Date To" aria-describedby="inputSuccess2Status4" />
                                            <span class="fa fa-calendar-o form-control-feedback left" aria-hidden="true"></span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="first-name">Price
                                    </label>
                                    <div class="col-md-4">
                                        <input type="number" name="price" id="first-name2" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="last-name">Publication
                                    </label>
                                    <div class="col-md-4">
                                        <input type="text" name="book_pub" id="last-name2" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="last-name">Publisher
                                    </label>
                                    <div class="col-md-4">
                                        <input type="text" name="publisher_name" id="last-name2" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="last-name">ISBN <span class="required" style="color:red;">*</span>
                                    </label>
                                    <div class="col-md-4">
                                        <input type="text" name="isbn" id="last-name2" class="form-control col-md-7 col-xs-12" required="required">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="last-name">Copies <span class="required" style="color:red;">*</span>
                                    </label>
                                    <div class="col-md-4">
                                        <input type="text" name="book_copies" id="last-name2" class="form-control col-md-7 col-xs-12" required="" >
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="last-name">Bill Number
                                    </label>
                                    <div class="col-md-4">
                                        <input type="text" name="bill_number" id="last-name2" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                               
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="last-name">Status <span class="required" style="color:red;">*</span>
                                    </label>
                                    <div class="col-md-4">
                                        <select name="status" class="select2_single form-control" tabindex="-1" required="required">
                                            <option value="New">New</option>
                                            <option value="Old">Old</option>
                                            <option value="Lost">Lost</option>
                                            <option value="Damaged">Damaged</option>
                                            <option value="Replacement">Replacement</option>
                                            <option value="Hardbound">Hardbound</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="last-name">Category
                                    </label>
                                     <div class="col-md-4">
                                        <input type="text" name="category_id" id="last-name2" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="last-name">Book Image
                                    </label>
                                    <div class="col-md-4">
                                        <input type="file" style="height:44px;" name="image" id="last-name2" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="ln_solid"></div>
                                <div class="form-group">
                                    <div class="col-md-9 col-sm-9 col-xs-12 col-md-offset-3">
                                        <a href="book.php"><button type="button" class="btn btn-primary"><i class="fa fa-times-circle-o"></i> Cancel</button></a>
                                        <button type="submit" name="submit" class="btn btn-success"><i class="fa fa-plus-square"></i> Submit</button>
                                    </div>
                                </div>
                            </form>
                            
            <?php

            include ('include/dbcon.php');
            if (!isset($_FILES['image']['tmp_name'])) {
            echo "";
            }else{
            $file=$_FILES['image']['tmp_name'];
            $image = $_FILES["image"] ["name"];
            $image_name= addslashes($_FILES['image']['name']);
            $size = $_FILES["image"] ["size"];
            $error = $_FILES["image"] ["error"];
            {
                        if($size > 10000000) //conditions for the file
                        {
                        die("Format is not allowed or file size is too big!");
                        }
                        
                    else
                        {

                    move_uploaded_file($_FILES["image"]["tmp_name"],"upload/" . $_FILES["image"]["name"]);          
                    $book_image=$_FILES["image"]["name"];
                    
                    $book_title=$_POST['book_title'];
                    $category_id=$_POST['category_id'];
                    $author=$_POST['author'];
                    $author_2=$_POST['author_2'];
                    $author_3=$_POST['author_3'];
                    $purchase_date=$_POST['purchase_date'];
                    $price=$_POST['price'];
                    $bill_number=$_POST['bill_number'];
                    $book_copies=$_POST['book_copies'];
                    $total_book_copies=$_POST['book_copies'];
                    $book_pub=$_POST['book_pub'];
                    $publisher_name=$_POST['publisher_name'];
                    $isbn=$_POST['isbn'];
                    $shno=$_POST['shno'];
                    $status=$_POST['status'];
                    
                    
                    $pre = "VNHS";
                    $mid = $_POST['new_barcode'];
                    $suf = "LMS";
                    $gen = $isbn;
                    
                    if ($status == 'Lost') {
                        $remark = 'Not Available';
                    } elseif ($status == 'Damaged') {
                        $remark = 'Not Available';
                    } else {
                        $remark = 'Available';
                    }
                    
                    {
                        if(isset($_POST['isbn'])){
$resultset_1 = mysqli_query($con,"SELECT * from book where isbn = '".$isbn."'") or die (mysqli_error());
$count = mysqli_num_rows($resultset_1);
   if($count == 0)
    {
       mysqli_query($con,"insert into book (book_title,category_id,author,author_2,author_3,purchase_date,price,bill_number,book_copies,total_book_copies,book_pub,publisher_name,isbn,shno,status,book_barcode,book_image,date_added,remarks)
                    values('$book_title','$category_id','$author','$author_2','$author_3','$purchase_date','$price','$bill_number','$book_copies','$total_book_copies','$book_pub','$publisher_name','$isbn','$shno','$status','$gen','$book_image',NOW(),'$remark')")or die(mysqli_error());
                    
                    mysqli_query($con,"insert into barcode (pre_barcode,mid_barcode,suf_barcode) values ('$pre', '$mid', '$suf') ") or die (mysqli_error());
                    echo "<script>window.location= 'book.php'</script>";
                    header("location:view_barcode.php?code=".$gen);
                    
    } else {
        echo "<script>alert('The Book is already present in the Book table!'); window.location='add_book.php'</script>";
     //  echo "The Book is already present in the Book table" ;
    }
}
                
                    }
                    
                    }
                }
            }
            ?>
                        
                        <!-- content ends here -->
                    </div>
                </div>
            </div>
        </div>

<?php include ('footer.php'); ?>