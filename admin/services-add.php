<?php include("header.php");
if(isset($_REQUEST["serviceid"])){
  $serviceobj = $obj->getServiceRow($_REQUEST[serviceid]);
  $cnt=0;
  $curr_date = date("Y-m-d");
}
$total_gallery_imgs = 8;
if(count($service_imgs) > 0)
	$total_gallery_imgs = 8-count($service_imgs);

$house_types = array("1BHK","2BHK","3BHK","4BHK","5BHK","Villa");
?>
  <div class="content-wrapper">
		<div class="container-fluid">
			<!-- Breadcrumbs-->
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">Services</a></li>
				<li class="breadcrumb-item active">Add New Service</li>
			</ol>
		  <!-- Icon Cards-->
			<div class="matter">
				<div class="card mb-3">
					<div class="card-header"><i class="fa fa-info-circle"></i> Service Details</div>
					<div class="card-body">
						  <form role="form" id="addserviceform" enctype="multipart/form-data">
							<div class="col-md-12">
							  <div class="widget boxed">

								<div class="widget-content">
								  <div class="padd">

									<div class="form-group col-md-12">
									  <label for="proplocs">Service Name <span class="req_star">*</span></label>
									  <input type="text" class="form-control" id="servicetitle" name="servicetitle" placeholder="Service Name" value="<?php if(isset($serviceobj)) echo $serviceobj[0][servicetitle]; ?>">
									  <input type="hidden" id="service_id" name="service_id" value="<?php if(isset($serviceobj)) echo $serviceobj[0][service_id]; ?>">
									  <input type="hidden" id="addservicedetails" name="addservicedetails" value="addservice">
									</div>
									<div class="clearfix"></div>
									<div class="form-group col-md-12">
									  <label for="proplocs">Service Time <span class="req_star">*</span></label>
									  <input type="text" class="form-control" id="service_time" name="service_time" placeholder="Service Time" value="<?php if(isset($serviceobj)) echo $serviceobj[0][service_time]; ?>">
									</div>
									<div class="clearfix"></div>
									<div class="form-group col-md-4">
									  <label for="proplocs">Featured Image <span class="req_star">*</span></label>
									  <input type="file" class="form-control" id="serviceimg" name="serviceimg" placeholder="Service Name" value="">
									  <?php	if(isset($serviceobj) && $serviceobj[0][serviceimg]!=""){ ?>
									  		<img class="preview_img" src="<?php echo SITE_URL."images/services/".$serviceobj[0][serviceimg];?>">
									  <?php } ?>
									</div>
									<div class="clearfix"></div>
									<div class="form-group col-md-4">
									  <label for="proplocs">Banner Image <span class="req_star">*</span></label>
									  <input type="file" class="form-control" id="service_banner_img" name="service_banner_img" placeholder="Service Banner Pic" value="">
									  <?php	if(isset($serviceobj) && $serviceobj[0][service_banner_img]!=""){ ?>
									  		<img class="preview_img" src="<?php echo SITE_URL."images/services/banners/".$serviceobj[0][service_banner_img];?>">
									  <?php } ?>
									</div>
									<div class="clearfix"></div>
									<div class="form-group col-md-12">
									  <label for="propdesc">Description</label>
									  <small>( This is visible on website )</small>
									  <textarea  class="cleditor form-control" rows="3" id="servicedesc" name="servicedesc" pservice_desilaceholder="Description"><?php if(isset($serviceobj)) echo $serviceobj[0][servicedesc]; ?></textarea>
									</div>
									<div class="clearfix"></div>

									<div class="form-group col-md-12">
										<label for="dogtype">Prices</label>
			                            <button type="button" class="btn btn-info pull-right" data-rel-string="prices" data-more-button="prices_more">Add More</button>               
									</div>
									<div class="clearfix"></div>
									<?php
										if(isset($serviceobj)){
											$prices =$serviceobj[0][service_prices];
											if(!empty($prices)){
												$service_prices = json_decode($prices, true);
												$service_house_type = $service_prices['house_type'];
												$service_regular_price = $service_prices['regular_price'];
												$service_sale_price = $service_prices['sale_price'];
												$cnt = 0;
												foreach ($service_house_type as $service_house_type) { ?>
													
												<div class="add-prices" id="prices-box-0">
													<div class="form-group col-md-4">
						                              <select class='form-control' placeholder="House Type" name="service_prices[house_type][]">
						                              	<?php
				                              		foreach ($house_types as $house_type) {
				                              			$selected = "";
				                              			if($service_house_type == $house_type){
				                              				$selected = "selected";
				                              			}
				                              			echo "<option ".$selected.">".$house_type."</option>";
				                              		}
						                              	?>
						                              </select>
						                            </div>
						                            <div class="form-group col-md-4">
						                              <input type="text" class='form-control' placeholder="Regular Price" name="service_prices[regular_price][]" value='<?php echo $service_regular_price[$cnt];?>'>
						                            </div>
						                            <div class="form-group col-md-4">
						                              <input type="text" class='form-control' placeholder="Sale Price" name="service_prices[sale_price][]" value='<?php echo $service_sale_price[$cnt];?>'>
						                            </div>                       
						                            <div class="clearfix"></div>
						                        </div>
												<?php $cnt++;}
											}
										}
									?>
									<div class="add-prices" id="prices-box-0">
										<div class="form-group col-md-4">
			                              <select class='form-control' placeholder="House Type" name="service_prices[house_type][]">
			                              	<?php
			                              		foreach ($house_types as $house_type) {
			                              			echo "<option>".$house_type."</option>";
			                              		}
			                              	?>
			                              </select>
			                            </div>
			                            <div class="form-group col-md-4">
			                              <input type="text" class='form-control' placeholder="Regular Price" name="service_prices[regular_price][]">
			                            </div>
			                            <div class="form-group col-md-4">
			                              <input type="text" class='form-control' placeholder="Sale Price" name="service_prices[sale_price][]">
			                            </div>                       
			                            <div class="clearfix"></div>
			                        </div>
			                        <div class="clearfix"></div>
									<div class="form-group col-md-12">
										<label for="dogtype">Advantages</label>
			                            <button type="button" class="btn btn-info pull-right" data-rel-string="advantages" data-more-button="more">Add More</button>               
									</div>
									<div class="clearfix"></div>
									<?php
										if(isset($serviceobj)){
											$advantages =$serviceobj[0][advantages_list];
											if(!empty($advantages)){
												$advantages_list = json_decode($advantages, true);
												foreach ($advantages_list as $advantages_link) {?>
													
												<div class="add-advantages" id="advantages-box-0">
						                            <div class="form-group col-md-8">
						                              <input type="text" class='form-control' placeholder="Advantages" name="advantages_list[]" value='<?php echo $advantages_link;?>'>
						                            </div>                       
						                            <div class="clearfix"></div>
						                        </div>
												<?php }
											}
										}
									?>
									<div class="add-advantages" id="advantages-box-0">
			                            <div class="form-group col-md-8">
			                              <input type="text" class='form-control' placeholder="Advantages" name="advantages_list[]">
			                            </div>                       
			                            <div class="clearfix"></div>
			                        </div>
			                        <div class="clearfix"></div>

									<div class="form-group col-md-12">
										<label for="dogtype">Validity</label>
			                            <button type="button" class="btn btn-info pull-right" data-rel-string="validity" data-more-button="more">Add More</button>               
									</div>
									<div class="clearfix"></div>
									<?php
										if(isset($serviceobj)){
											$validity_list =$serviceobj[0]['validity_list'];
											if(!empty($validity_list)){
												$validity_list = json_decode($validity_list,true);
												foreach ($validity_list as $validity_link) {?>
													
												<div class="add-validity" id="validity-box-0">
						                            <div class="form-group col-md-8">
						                              <input type="text" class='form-control' placeholder="Validity" name="validity_list[]" value='<?php echo $validity_link;?>'>
						                            </div>                       
						                            <div class="clearfix"></div>
						                        </div>
												<?php }
											}
										}
									?>
									<div class="add-validity" id="validity-box-0">
			                            <div class="form-group col-md-8">
			                              <input type="text" class='form-control' placeholder="Validity" name="validity_list[]">
			                            </div>                       
			                            <div class="clearfix"></div>
			                        </div>
			                        <div class="clearfix"></div>

									<div class="form-group col-md-12">
										<label for="dogtype">Best Practices</label>
			                            <button type="button" class="btn btn-info pull-right" data-rel-string="practices" data-more-button="more">Add More</button>               
									</div>
									<div class="clearfix"></div>
									<?php
										if(isset($serviceobj)){
											$practicess =$serviceobj[0][practices_list];
											if(!empty($practicess)){
												$practices_list = json_decode($practicess);
												foreach ($practices_list as $practices_link) {?>
													
												<div class="add-practices" id="practices-box-0">
						                            <div class="form-group col-md-8">
						                              <input type="text" class='form-control' placeholder="Best Practices" name="practices_list[]" value='<?php echo $practices_link;?>'>
						                            </div>                       
						                            <div class="clearfix"></div>
						                        </div>
												<?php }
											}
										}
									?>
									<div class="add-practices" id="practices-box-0">
			                            <div class="form-group col-md-8">
			                              <input type="text" class='form-control' placeholder="Best Practices" name="practices_list[]">
			                            </div>                       
			                            <div class="clearfix"></div>
			                        </div>
			                        <div class="clearfix"></div>

									<div class="form-group col-md-12">
										<label for="dogtype">Treatment Techniques</label>
			                            <button type="button" class="btn btn-info pull-right" data-rel-string="treatment_techniques" data-more-button="more">Add More</button>               
									</div>
									<div class="clearfix"></div>
									<?php
										if(isset($serviceobj)){
											$treatment_techniques =$serviceobj[0][treatment_techniques_list];
											if(!empty($treatment_techniques)){
												$treatment_techniques_list = json_decode($treatment_techniques,true);
												foreach ($treatment_techniques_list as $treatment_techniques_link) {?>
													
												<div class="add-treatment_techniques" id="treatment_techniques-box-0">
						                            <div class="form-group col-md-8">
						                              <input type="text" class='form-control' placeholder="Treatment Techniques" name="treatment_techniques_list[]" value='<?php echo $treatment_techniques_link;?>'>
						                            </div>                       
						                            <div class="clearfix"></div>
						                        </div>
												<?php }
											}
										}
									?>
									<div class="add-treatment_techniques" id="treatment_techniques-box-0">
			                            <div class="form-group col-md-8">
			                              <input type="text" class='form-control' placeholder="Treatment Techniques" name="treatment_techniques_list[]">
			                            </div>                       
			                            <div class="clearfix"></div>
			                        </div>
			                        <div class="clearfix"></div>
									
									<div class="form-group col-md-4">
										<label for="dogtype">Is Active</label>
										<select class="form-control" id="service_isactive" name="service_isactive">
											<option value="1" <?php if(isset($serviceobj)) if($serviceobj[0][service_isactive] == "1"){ echo "selected"; } ?>>Active</option>
											<option value="0" <?php if(isset($serviceobj)) if($serviceobj[0][service_isactive] == "0"){ echo "selected"; } ?>>Inactive</option>
										</select>
									</div>
								    <div class="clearfix"></div>
									<div class="form-group col-md-12">
									  <button type="submit" class="btn btn-success pull-right" style="margin-left:25px;">Save It</button>
									  <a href="<?php echo SITE_URL."admin/viewservices.php";?>"><button type="button" class="btn btn-default pull-right">Cancel</button></a> 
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