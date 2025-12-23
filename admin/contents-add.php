<?php include("header.php");
if(isset($_REQUEST["contentid"])){
  $contentobj = $obj->getContent($_REQUEST[contentid]);
  $cnt=0;
  $curr_date = date("Y-m-d");
}
?>
  <div class="content-wrapper">
		<div class="container-fluid">
			<!-- Breadcrumbs-->
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">Contents</a></li>
				<li class="breadcrumb-item active">Add New Content</li>
			</ol>
		  <!-- Icon Cards-->
			<div class="matter">
				<div class="card mb-3">
					<div class="card-header"><i class="fa fa-info-circle"></i> Content Details</div>
					<div class="card-body">
						  <form role="form" id="addcontentform" enctype="multipart/form-data">
							<div class="col-md-12">
							  <div class="widget boxed">

								<div class="widget-content">
								  <div class="padd">
									<div class="form-group col-md-12">
									  <label for="proplocs">Content Title <span class="req_star">*</span></label>
									  <input type="text" class="form-control" id="contenttitle" name="contenttitle" placeholder="Content Title" value="<?php if(isset($contentobj)) echo $contentobj[0][contenttitle]; ?>">
									  <input type="hidden" id="content_id" name="content_id" value="<?php if(isset($contentobj)) echo $contentobj[0][content_id]; ?>">
									  <input type="hidden" id="addcontentdetails" name="addcontentdetails" value="addcontent">
									</div>
									<div class="clearfix"></div>
									<div class="form-group col-md-4">
									  <label for="proplocs">Content Image <span class="req_star">*</span></label>
									  <input type="file" class="form-control" id="contentimg" name="contentimg" placeholder="Content Name" value="">
									  <?php	if(isset($contentobj) && $contentobj[0][contentimg]!=""){ ?>
									  		<img class="preview_img" src="<?php echo SITE_URL."images/contents/".$contentobj[0][contentimg];?>">
									  <?php } ?>
									</div>
									<div class="clearfix"></div>
									<div class="form-group col-md-12">
									  <label for="propdesc">Description</label>
									  <small>( This is visible on website )</small>
									  <textarea  class="cleditor form-control" rows="3" id="contentdesc" name="contentdesc" pcontent_desilaceholder="Description"><?php if(isset($contentobj)) echo $contentobj[0][contentdesc]; ?></textarea>
									</div>
									<div class="clearfix"></div>
									<div class="form-group col-md-4">
										<label for="dogtype">Is Active</label>
										<select class="form-control" id="content_isactive" name="content_isactive">
											<option value="1" <?php if(isset($contentobj)) if($contentobj[0][content_isactive] == "1"){ echo "selected"; } ?>>Active</option>
											<option value="0" <?php if(isset($contentobj)) if($contentobj[0][content_isactive] == "0"){ echo "selected"; } ?>>Inactive</option>
										</select>
									</div>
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
