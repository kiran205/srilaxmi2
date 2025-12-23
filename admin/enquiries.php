<?php include("header.php");
$contacts = $obj->getEnquiryRecords();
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
									<th>Location</th>	
									<th>Message</th>
									<th>Contacted On</th>
									</tr>
								</thead>
								<tbody>
									<?php
										$cnt=0;
										foreach($contacts as $contact)
										{
											              
											$cnt++;?>
											 <tr id="row-contactsview-<?php echo $contact["contact_id"]; ?>">
												<td><?php echo $cnt;?></td>
												<td><?php echo $contact['full_name'];?></td>
                                                <td><?php echo $contact['email'];?></td>
												<td><?php echo $contact['mobile'];?></td>
												<td><?php echo $contact['location'];?></td>
												<td><?php echo $contact["message"];?></td> 
												<td><?php echo date("Y-m-d, h:i A",strtotime($contact["contacted_on"]));?></td>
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