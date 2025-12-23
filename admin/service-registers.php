<?php include("header.php");
$registers = $obj->getRegisterList();
?>
<div class="content-wrapper">
		<div class="container-fluid">
			<!-- Breadcrumbs-->
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">Service Register</a></li>
				<li class="breadcrumb-item active">View Service Register List</li>
			</ol>
		  <!-- Icon Cards-->
		  <div class="matter">
				<div class="card mb-3">
					<div class="card-header"><i class="fa fa-table"></i> Service Register List</div>
					<div class="card-body">
						<div class="table-responsive ">
							<table class="table table-bordered rooms-table" id="dataTable" width="100%" cellspacing="0">
								<thead>
									<tr><th>Sr No.</th>
									<th>Service</th>
									<th>Service Type</th>
									<th>House Type</th>
									<th>Person Name</th>
									<th>Email</th>
									<th>Mobile</th>	
									<th>Message</th>
									<th>Registered On</th>
									</tr>
								</thead>
								<tbody>
									<?php
										$cnt=0;
										foreach($registers as $register)
										{
											              
											$cnt++;?>
											 <tr id="row-registersview-<?php echo $register["register_id"]; ?>">
												<td><?php echo $cnt;?></td>
												<td><?php echo $register['service'];?></td>
												<td><?php echo $register['service_type'];?></td>
												<td><?php echo $register['house_type'];?></td>
												<td><?php echo $register['full_name'];?></td>
                                                <td><?php echo $register['email'];?></td>
												<td><?php echo $register['mobile'];?></td>
												<td><?php echo $register["message"];?></td> 
												<td><?php echo date("Y-m-d, h:i A",strtotime($register["registered_on"]));?></td>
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