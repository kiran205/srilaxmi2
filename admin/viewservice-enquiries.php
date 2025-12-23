<?php include("header.php");
$services = $obj->getServiceRecords();
?>
<div class="content-wrapper">
		<div class="container-fluid">
			<!-- Breadcrumbs-->
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">Contact</a></li>
				<li class="breadcrumb-item active">View Contact List</li>
			</ol>
		  <!-- Icon Cards-->
		  <div class="matter">
				<div class="card mb-3">
					<div class="card-header"><i class="fa fa-table"></i> Contact List</div>
					<div class="card-body">
						<div class="table-responsive ">
							<table class="table table-bordered rooms-table" id="dataTable" width="100%" cellspacing="0">
								<thead>
									<tr><th>Sr No.</th>
									<th>Person Name</th>
									<th>Email</th>
									<th>Mobile</th>
									<th>Contacted On</th>
									<th></th>	
									</tr>
								</thead>
								<tbody>
									<?php
										$cnt=0;
										foreach($services as $service)
										{
											              
											$cnt++;?>
											 <tr id="row-servicesview-<?php echo $service["service_id"]; ?>">
												<td><?php echo $cnt;?></td>
												<td><?php echo $service['full_name'];?></td>
                                                <td><?php echo $service['email'];?></td>
												<td><?php echo $service['mobile'];?></td>
												<td><?php echo date("Y-m-d, h:i A",strtotime($service["contacted_on"]));?></td>
												<td>
													<a href="view-service-enquiry.php?orderid=<?php echo $service["service_id"]; ?>"><button class="btn btn-sm btn-primary"><i class="fa fa-eye"></i> View</button></a>
												</td>
											</tr>
										<?php }
									?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div><!-- /.container-fluid-->
	</div><!-- /.content-wrapper-->
<?php include("footer.php");?>