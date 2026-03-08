<?php include ('header.php'); ?>

        <div class="page-title">
            <div class="title_left">
                <h3>
                    <small>Home / Class</small>
                </h3>
            </div>
        </div>
        <div class="clearfix"></div>
 
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <!-- content starts here -->

                            <form method="post" enctype="multipart/form-data" class="form-horizontal form-label-left">
                                
                                <div class="form-group">
                                    <label class="control-label col-md-4 col-xs-4" for="first-name">Name <span class="required" style="color:red;">*</span>
                                    </label>
                                    <div class="col-md-3 col-xs-8">
                                        <input type="text" name="name" placeholder=" Name....." id="first-name2" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                               
                               
                                <div class="form-group">
                                    <label class="control-label col-md-4 col-xs-4" for="last-name">Status <span class="required" style="color:red;">*</span>
                                    </label>
                                    <div class="col-md-4 col-xs-8">
                                        <select name="status" class="select2_single form-control" required="required" tabindex="-1" >
                                            <option value="Active">Active</option>
                                            <option value="Inactive">Inactive</option>
                                        </select>
                                    </div>
                                </div>                              
                              
                                
                             
                      
                                <div class="ln_solid"></div>
                                <div class="form-group">
                                    <div class="col-md-9 col-sm-9 col-xs-12 col-md-offset-3">
                                        <a href="class.php"><button type="button" class="btn btn-primary"><i class="fa fa-times-circle-o"></i> Cancel</button></a>
                                        <button type="submit" name="submit" class="btn btn-success"><i class="fa fa-plus-square"></i> Submit</button>
                                    </div>
                                </div>
                            </form>
                            
                            <?php   
                            include ('include/dbcon.php');
                if (isset($_POST['submit'])){
                            
        //                  if (!isset($_FILES['image']['tmp_name'])) {
        //                  echo "";
        //                  }else{
        //                  $file=$_FILES['image']['tmp_name'];
        //                  $image = $_FILES["image"] ["name"];
        //                  $image_name= addslashes($_FILES['image']['name']);
        //                  $size = $_FILES["image"] ["size"];
        //                  $error = $_FILES["image"] ["error"];
        //                  
        //                  {
        //                              if($size > 10000000) //conditions for the file
        //                              {
        //                              die("Format is not allowed or file size is too big!");
        //                              }
        //                              
        //                          else
        //                              {
        //
        //                          move_uploaded_file($_FILES["image"]["tmp_name"],"upload/" . $_FILES["image"]["name"]);          
        //                          $profile=$_FILES["image"]["name"];
                                    $name = $_POST['name'];
                                    
                                    $status = $_POST['status'];
                    
                     mysqli_query($con,"insert into class (name, status)
                        values ('$name', '$status')")or die(mysqli_error());
                        echo "<script>alert('Class successfully added!'); window.location='class.php'</script>";
            //                      }
            //                      }
                            }
                                ?>
                        
                        <!-- content ends here -->
                    </div>
                </div>
            </div>
        </div>

<?php include ('footer.php'); ?>