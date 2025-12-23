<?php include("header.php");
if(isset($_REQUEST["orderid"])){
  $serviceobj = $obj->getServiceRecord($_REQUEST[orderid]);
  $items = $obj->getServiceItems($_REQUEST[orderid]);
  $cnt=0;
  $curr_date = date("Y-m-d");
}
?>
  <div class="content-wrapper">
		<div class="container-fluid">
			<!-- Breadcrumbs-->
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">Home</a></li>
				<li class="breadcrumb-item active">Customer Service Enquiry Details</li>
			</ol>
		  <!-- Icon Cards-->
			<div class="matter">
				<div class="card mb-3">
					<div class="card-header"><i class="fa fa-info-circle"></i> Blog Details</div>
					<div class="card-body">
						  <form role="form" id="addservice-enquieryform" enctype="multipart/form-data">
							<div class="col-md-12">
							  <div class="widget boxed">

								<div class="widget-content">
								  <div class="padd">
								  	<div class="form-group col-md-12">
									  <label for="proplocs">Selected House Size: <span style="font-size: 18px;font-weight: bold;"><?php if(isset($serviceobj)) echo $serviceobj[0][house_type]; ?></span></label>
									</div>
									<div class="clearfix"></div>
									<table class="table table-bordered">
										<tr>
											<th>Service</th>
											<th>Quantity</th>
											<th>Regular Price</th>
											<th>Sale Price</th>
											<th>Discount</th>
											<th>Subtotal</th>
										<tr>
										<?php
										$total_order_price = 0;
										$total_order_discount = 0;
										$net_order_price = 0;
										foreach($items as $item){?>
												
				        						<td><?php echo $item['service_name'];?></td>
				        						<td><?php echo $item['quantity'];?></td>
				        						<td><i class='fa fa fa-inr'></i> <?php echo $item['service_regular_price'];?></td>
				        						<td><i class='fa fa fa-inr'></i> <?php echo $item['service_sale_price'];?></td>
				        						<td><i class='fa fa fa-inr'></i> <?php echo ($item['service_regular_price'] - $item['service_sale_price']) ;?></td>
				        						<td><i class='fa fa fa-inr'></i> <?php echo $item['total_price'];?></td>
				        					</tr>
										<?php 
										$total_order_price += $item['total_price'];
										$total_order_discount += $item['discount_price'];
										$net_order_price += $item['net_total'];
										}	?>
										<tr>
											<th colspan="5" class="text-right">Total</th>
											<td><i class='fa fa fa-inr'></i> <?php echo $total_order_price; ?></td>
										</tr>
										<tr>
											<th colspan="5" class="text-right">Total Discount</th>
											<td><i class='fa fa fa-inr'></i> <?php echo $total_order_discount; ?></td>
										</tr>
										<tr>
											<th colspan="5" class="text-right">Total Price</th>
											<td><i class='fa fa fa-inr'></i> <?php echo $net_order_price; ?></td>
										</tr>
									</table>
									<div class="form-group col-md-12">
									  <label for="proplocs">Full Name <span class="req_star">*</span></label>
									  <input type="text" class="form-control" placeholder="Full Name" id="servicetitle" name="full_name" value="<?php if(isset($serviceobj)) echo $serviceobj[0][full_name]; ?>">
									   <input type="hidden" id="service_id" name="service_id" value="<?php if(isset($serviceobj)) echo $serviceobj[0][service_id]; ?>">
									  <input type="hidden" id="addservicedetails" name="addservicedetails" value="addservice">
									</div>
									<div class="clearfix"></div>
									<div class="form-group col-md-12">
									  <label for="proplocs">Mobile <span class="req_star">*</span></label>
									  <input type="text" class="form-control" placeholder="Mobile" id="servicetitle" name="mobile" value="<?php if(isset($serviceobj)) echo $serviceobj[0][mobile]; ?>">
									</div>
									<div class="clearfix"></div>
									<div class="form-group col-md-12">
									  <label for="proplocs">Email <span class="req_star">*</span></label>
									  <input type="text" class="form-control" placeholder="Email" id="servicetitle" name="email" value="<?php if(isset($serviceobj)) echo $serviceobj[0][email]; ?>">
									</div>
									<div class="clearfix"></div>
									<div class="form-group col-md-12">
									  <label for="proplocs">Location <span class="req_star">*</span></label>
									  <input type="text" class="form-control" placeholder="Location" id="location" name="location" value="<?php if(isset($serviceobj)) echo $serviceobj[0][location]; ?>">
									  <a target="_blank" href='https://www.google.com/maps/dir//<?php echo urlencode($serviceobj[0][location]); ?>'>View Direction</a>
									</div>
									<div class="clearfix"></div>
									<div class="form-group col-md-12">
									  <label for="proplocs">Flat/Building/Street <span class="req_star">*</span></label>
									  <input type="text" class="form-control" placeholder="Flat/Building/Street" id="area" name="area" value="<?php if(isset($serviceobj)) echo $serviceobj[0][area]; ?>">
									</div>
									<div class="clearfix"></div>

									<!--<div class="form-group col-md-4">
										<label for="dogtype">Is Active</label>
										<select class="form-control" id="service_isactive" name="service_isactive">
											<option value="1" <?php if(isset($serviceobj)) if($serviceobj[0][service_isactive] == "1"){ echo "selected"; } ?>>Active</option>
											<option value="0" <?php if(isset($serviceobj)) if($serviceobj[0][service_isactive] == "0"){ echo "selected"; } ?>>Inactive</option>
										</select>
									</div>
									<div class="clearfix"></div>
					
					
			                        <div class="clearfix"></div>
									<div class="form-group col-md-12">
									  <button type="submit" class="btn btn-success pull-right" style="margin-left:25px;">Save It</button>
									  <button type="button" class="btn btn-default pull-right">Cancel</button>
									</div> -->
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