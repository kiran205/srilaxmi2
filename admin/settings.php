<?php include("header.php");
  $settingobj = $obj->getSetting();
  $cnt=0;
  $curr_date = date("Y-m-d");
?>
  <div class="content-wrapper">
		<div class="container-fluid">
			<!-- Breadcrumbs-->
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">Settings</a></li>
				<li class="breadcrumb-item active">Add New Setting</li>
			</ol>
		  <!-- Icon Cards-->
			<div class="matter">
				<div class="card mb-3">
					<div class="card-header"><i class="fa fa-info-circle"></i> Setting Details</div>
					<div class="card-body">
						  <form role="form" id="addsettingform" enctype="multipart/form-data">
							<div class="col-md-12">
							  <div class="widget boxed">

								<div class="widget-content">
								  <div class="padd">
									<div class="form-group col-md-12">
									  <input type="hidden" id="setting_id" name="setting_id" value="<?php if(isset($settingobj)) echo $settingobj[0][setting_id]; ?>">
									  <input type="hidden" id="addsettingdetails" name="addsettingdetails" value="addsetting">
									</div>
									<div class="clearfix"></div>
									<div class="form-group col-md-12">
									  <label for="proplocs">Logo Image <span class="req_star">*</span></label>
									  <input type="file" class="form-control" id="logoimg" name="logoimg" placeholder="Setting Name" value="">
									  <?php	if(isset($settingobj) && $settingobj[0][logoimg]!=""){ ?>
									  		<img class="preview_img" src="<?php echo SITE_URL."images/settings/".$settingobj[0][logoimg];?>" width="200" height="150" style="width:200px">
									  <?php } ?>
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
