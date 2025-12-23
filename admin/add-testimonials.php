<?php include("header.php");
if(isset($_REQUEST["blogid"])){
  $blogobj = $obj->getBlog($_REQUEST[blogid]);
  $cnt=0;
  $curr_date = date("Y-m-d");
}
?>
  <div class="content-wrapper">
		<div class="container-fluid">
			<!-- Breadcrumbs-->
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">Home</a></li>
				<li class="breadcrumb-item active">Add Testimonials</li>
			</ol>
		  <!-- Icon Cards-->
			<div class="matter">
				<div class="card mb-3">
					<div class="card-header"><i class="fa fa-info-circle"></i> Testimonials Details</div>
					<div class="card-body">
						  <form role="form" id="addblogform" enctype="multipart/form-data">
							<div class="col-md-12">
							  <div class="widget boxed">

								<div class="widget-content">
								  <div class="padd">

									<div class="form-group col-md-12">
									  <label for="proplocs">Testimonials Title <span class="req_star">*</span></label>
									  <input type="text" class="form-control" placeholder="Testimonials Title" id="blogtitle" name="blogtitle" value="<?php if(isset($blogobj)) echo $blogobj[0][blogtitle]; ?>">
									   <input type="hidden" id="blog_id" name="blog_id" value="<?php if(isset($blogobj)) echo $blogobj[0][blog_id]; ?>">
									  <input type="hidden" id="addblogdetails" name="addblogdetails" value="addblog">
									</div>
									<div class="clearfix"></div>
						
					   
									<div class="form-group col-md-4">
									  <label for="proplocs">Testimonials Image <span class="req_star">*</span></label>
									  <input type="file" class="form-control" id="blogimg" name="blogimg" placeholder="Blog Name" value="">
									  <?php	if(isset($blogobj) && $blogobj[0][blogimg]!=""){ ?>
									  		<img class="preview_img" src="<?php echo SITE_URL."images/blogs/".$blogobj[0][blogimg];?>">
									  <?php } ?>
									</div>

							
					
						
									<!-- <div class="form-group col-md-12">
									  <label for="propdesc">Description</label>
									  <small>( This is visible on website )</small>
									  <textarea  class="cleditor form-control" rows="3" id="blogdesc" name="blogdesc" pblog_desilaceholder="Description"><?php if(isset($blogobj)) echo $blogobj[0][blogdesc]; ?></textarea>
									</div>
									<div class="clearfix"></div> -->
							
						
						

									<div class="form-group col-md-4">
										<label for="dogtype">Is Active</label>
										<select class="form-control" id="blog_isactive" name="blog_isactive">
											<option value="1" <?php if(isset($blogobj)) if($blogobj[0][blog_isactive] == "1"){ echo "selected"; } ?>>Active</option>
											<option value="0" <?php if(isset($blogobj)) if($blogobj[0][blog_isactive] == "0"){ echo "selected"; } ?>>Inactive</option>
										</select>
									</div>
									<div class="clearfix"></div>
					
					
			                        <div class="clearfix"></div>
									<div class="form-group col-md-12">
									  <button type="submit" class="btn btn-success pull-right" style="margin-left:25px;">Save It</button>
									  <button type="button" class="btn btn-default pull-right">Cancel</button>
									</div>
									<div class="clearfix"></div>
								  </div>
								</div>
							  </div>
							</div>
						  </form>
						</div>
					</div>
			</div>
		</div><!-- /.container-fluid-->
	</div><!-- /.content-wrapper-->
   <?php include("footer.php");?>