<?php include("header.php");
if(isset($_REQUEST["galleryid"])){
  $galleryobj = $obj->getGallery($_REQUEST[galleryid]);
  $cnt=0;
  $curr_date = date("Y-m-d");
}
?>
  <div class="content-wrapper">
		<div class="container-fluid">
			<!-- Breadcrumbs-->
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">Home</a></li>
				<li class="breadcrumb-item active">Add Gallery</li>
			</ol>
		  <!-- Icon Cards-->
			<div class="matter">
				<div class="card mb-3">
					<div class="card-header"><i class="fa fa-info-circle"></i> Gallery Details</div>
					<div class="card-body">
						  <form role="form" id="addgalleryform" enctype="multipart/form-data">
							<div class="col-md-12">
							  <div class="widget boxed">

								<div class="widget-content">
								  <div class="padd">

									<div class="form-group col-md-12">
									  <label for="proplocs">Gallery Title <span class="req_star">*</span></label>
									  <input type="text" class="form-control" placeholder="Gallery Title" id="gallerytitle" name="gallerytitle" value="<?php if(isset($galleryobj)) echo $galleryobj[0][gallerytitle]; ?>">
									   <input type="hidden" id="gallery_id" name="gallery_id" value="<?php if(isset($galleryobj)) echo $galleryobj[0][gallery_id]; ?>">
									  <input type="hidden" id="addgallerydetails" name="addgallerydetails" value="addgallery">
									</div>
									<div class="clearfix"></div>
						
					   
									<div class="form-group col-md-4">
									  <label for="proplocs">Gallery Image <span class="req_star">*</span></label>
									  <input type="file" class="form-control" id="galleryimg" name="galleryimg" placeholder="Gallery Name" value="">
									  <?php	if(isset($galleryobj) && $galleryobj[0][galleryimg]!=""){ ?>
									  		<img class="preview_img" src="<?php echo SITE_URL."images/gallery/".$galleryobj[0][galleryimg];?>">
									  <?php } ?>
									</div>

							
					
						
									<div class="form-group col-md-12">
									  <label for="propdesc">Description</label>
									  <small>( This is visible on website )</small>
									  <textarea  class="cleditor form-control" rows="3" id="gallerydesc" name="gallerydesc" pblog_desilaceholder="Description"><?php if(isset($galleryobj)) echo $galleryobj[0][gallerydesc]; ?></textarea>
									</div>
									<div class="clearfix"></div>
							
						
						

									<div class="form-group col-md-4">
										<label for="dogtype">Is Active</label>
										<select class="form-control" id="gallery_isactive" name="gallery_isactive">
											<option value="1" <?php if(isset($galleryobj)) if($galleryobj[0][gallery_isactive] == "1"){ echo "selected"; } ?>>Active</option>
											<option value="0" <?php if(isset($galleryobj)) if($galleryobj[0][gallery_isactive] == "0"){ echo "selected"; } ?>>Inactive</option>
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