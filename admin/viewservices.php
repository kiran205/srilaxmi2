<?php include("header.php");
	$services = $obj->getServiceRows();
?>
  <div class="content-wrapper">
		<div class="container-fluid">
			<!-- Breadcrumbs-->
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">Services</a></li>
				<li class="breadcrumb-item active">View All Services</li>
			</ol>
		  <!-- Icon Cards-->
		  <div class="matter">
				<div class="card mb-3">
					<div class="card-header"><i class="fa fa-table"></i> Services List</div>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
								<thead>
									<tr><th>Sr No.</th><th>Service Name</th><th>Date of Creation</th><th>Status</th><th>Controls</th></tr>
								</thead>
								<tfoot>
									<tr><th>Sr No.</th><th>Service Name</th><th>Date of Creation</th><th>Status</th><th>Controls</th></tr>
								</tfoot>
								<tbody>
									<?php
										$cnt=0;
										foreach($services as $service)
										{
											$cnt++;?>
											 <tr id="row-servicesview-<?php echo $service["service_id"]; ?>">
												<td><?php echo $cnt;?></td>
												<td><?php echo $service["servicetitle"];?></td>
												<td><?php echo date("jS M Y",strtotime($service["service_created_on"]));?></td>
												<td><?php if($service["service_isactive"] == 1){ ?><span class="label label-success">Active</span><?php } else{ ?><span class="label label-danger">InActive</span><?php } ?></td>
												 <td>
													<a href="services-add.php?serviceid=<?php echo $service["service_id"]; ?>"><button class="btn btn-sm btn-default"><i class="fa fa-pencil"></i> Edit</button></a>
													<a href="javascript:void(0)" class="removebox" data-id-delete="<?php echo $service["service_id"]; ?>" data-role="servicesview"><button class="btn btn-sm btn-default"><i class="fa fa-remove"></i> Remove </button></a>                         
												</td>
											</tr>
										<?php }
									?>
								</tbody>
							</table>
						</div>
					</div>
					<div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div>
				</div>
			</div>
		</div><!-- /.container-fluid-->
	</div><!-- /.content-wrapper-->
    
    
   <?php include("footer.php");?>