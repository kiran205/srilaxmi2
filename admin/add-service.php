<?php include("header.php");


if(isset($_REQUEST["serviceid"])){
  $blogobj = $obj->getServiceById($_REQUEST["serviceid"]);
  $cnt=0;
  $curr_date = date("Y-m-d");
}
?>
  <div class="content-wrapper">
		<div class="container-fluid">
			<!-- Breadcrumbs-->
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">Home</a></li>
				<li class="breadcrumb-item active">Add Service</li>
			</ol>
		  <!-- Icon Cards-->
			<div class="matter">
				<div class="card mb-3">
					<div class="card-header"><i class="fa fa-info-circle"></i> Service Details</div>
					<div class="card-body">
						  <form role="form" id="addwebserviceform" enctype="multipart/form-data">
							<div class="col-md-12">
							  <div class="widget boxed">

								<div class="widget-content">
								  <div class="padd">

									<div class="form-group col-md-12">
									  <label for="proplocs">Service Title <span class="req_star">*</span></label>
									  <input type="text" class="form-control" placeholder="Service Title" id="servicetitle" name="servicetitle" value="<?php if(isset($blogobj)) echo $blogobj[0][servicetitle]; ?>">
									   <input type="hidden" id="service_id" name="service_id" value="<?php if(isset($blogobj)) echo $blogobj[0][service_id]; ?>">
									  <input type="hidden" id="addwebservicedetails" name="addwebservicedetails" value="addwebService">
									</div>
									<div class="clearfix"></div>
						
					   
									<div class="form-group col-md-4">
									  <label for="proplocs">Service Image <span class="req_star">*</span></label>
									  <input type="file" class="form-control" id="serviceimg" name="serviceimg" placeholder="Service Name" value="">
									  <?php	if(isset($blogobj) && $blogobj[0][serviceimg]!=""){ ?>
									  		<img class="preview_img" src="<?php echo SITE_URL."images/services/".$blogobj[0][serviceimg];?>">
									  <?php } ?>
									</div>

							
					
						
									<div class="form-group col-md-12">
									  <label for="propdesc">Description</label>
									  <small>( This is visible on website )</small>
								  <textarea  class="cleditor form-control" rows="3" id="servicedesc" name="servicedesc" placeholder="Description"><?php if(isset($blogobj)) echo strip_tags($blogobj[0]['servicedesc']); ?></textarea>
								
									</div>
									<div class="clearfix"></div>
							
						
						

									<div class="form-group col-md-4">
										<label for="dogtype">Is Active</label>
										<select class="form-control" id="service_isactive" name="service_isactive">
											<option value="1" <?php if(isset($blogobj)) if($blogobj[0][service_isactive] == "1"){ echo "selected"; } ?>>Active</option>
											<option value="0" <?php if(isset($blogobj)) if($blogobj[0][service_isactive] == "0"){ echo "selected"; } ?>>Inactive</option>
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