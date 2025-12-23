<?php include("header.php");
if(isset($_REQUEST["sliderid"])){
  $sliderobj = $obj->getSlidersList($_REQUEST[sliderid]);
  $cnt=0;
  $curr_date = date("Y-m-d");
}
?>
  <div class="content-wrapper">
		<div class="container-fluid">
			<!-- Breadcrumbs-->
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">Home</a></li>
				<li class="breadcrumb-item active">Add Sliders</li>
			</ol>
		  <!-- Icon Cards-->
			<div class="matter">
				<div class="card mb-3">
					<div class="card-header"><i class="fa fa-info-circle"></i> Sliders Details</div>
					<div class="card-body">
						  <form role="form" id="addsliderform" enctype="multipart/form-data">
							<div class="col-md-12">
							  <div class="widget boxed">

								<div class="widget-content">
								  <div class="padd">

									<div class="form-group col-md-12">
									  <label for="proplocs">Sliders Title <span class="req_star">*</span></label>
									  <input type="text" class="form-control" placeholder="Sliders Title" id="slidertitle" name="slidertitle" value="<?php if(isset($sliderobj)) echo $sliderobj[0][slidertitle]; ?>">
									   <input type="hidden" id="slider_id" name="slider_id" value="<?php if(isset($sliderobj)) echo $sliderobj[0][slider_id]; ?>">
									  <input type="hidden" id="addslidersdetails" name="addslidersdetails" value="addslider">
									</div>
									<div class="clearfix"></div>
						
					   
									<div class="form-group col-md-4">
									  <label for="proplocs">Sliders Image <span class="req_star">*</span></label>
									  <input type="file" class="form-control" id="sliderimg" name="sliderimg" placeholder="Sliders Name" value="">
									  <?php	if(isset($sliderobj) && $sliderobj[0][sliderimg]!=""){ ?>
									  		<img class="preview_img" src="<?php echo SITE_URL."images/sliders/".$sliderobj[0][sliderimg];?>">
									  <?php } ?>
									</div>

							
							
						
						

									<div class="form-group col-md-4">
										<label for="dogtype">Is Active</label>
										<select class="form-control" id="slider_isactive" name="slider_isactive">
											<option value="1" <?php if(isset($sliderobj)) if($sliderobj[0][slider_isactive] == "1"){ echo "selected"; } ?>>Active</option>
											<option value="0" <?php if(isset($sliderobj)) if($sliderobj[0][slider_isactive] == "0"){ echo "selected"; } ?>>Inactive</option>
										</select>
									</div>
									<div class="clearfix"></div>
					
					
			                        <div class="clearfix"></div>
									<div class="form-group col-md-12">
									  <button type="submit" class="btn btn-success pull-right" style="margin-left:25px;">Save It</button>
									  <button type="button" href="view-slider.php" class="btn btn-default pull-right">Cancel</button>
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