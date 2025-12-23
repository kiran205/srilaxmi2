<?php include_once("header.php"); 
$mainuserinfo   = $obj->getUserMainprofileFull();
?>
<!-- Main content starts -->

 <div class="content-wrapper">
		<div class="container-fluid">
			<!-- Breadcrumbs-->
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">Users</a></li>
				<li class="breadcrumb-item active">View All Users</li>
			</ol>
		  <!-- Icon Cards-->
		  <div class="matter">
				<div class="card mb-3">
					<div class="card-header"><i class="fa fa-table"></i> Users List</div>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
							  <thead>
								<tr>
								  <th>#</th>
								  <th>User Name</th>
								  <th>Email</th>
								  <!-- <th>Phone No</th>
								  <th>Date of Joining</th> -->
								  <th>Status</th>
								  <th>Control</th>
								</tr>
							  </thead>
							  <tbody>

								<?php if(is_array($mainuserinfo)){ 
								  foreach ($mainuserinfo as $key => $value) {                           
								 
								  ?>

								<tr id="row-propview-<?php echo $value[reg_id]; ?>">
								  <td><?php echo $value[reg_id]; ?></td>
								  <td><?php echo $value[reg_fname]." ".$value[reg_lname]; ?></td>
								  <td><?php echo $value[reg_mail]; ?></td>
								 
								  <td><?php if($value[reg_status] == 0){ ?><span class="label label-danger">InActive</span><?php }else{ ?><span class="label label-success">Active</span> <?php } ?></td>
								  <td>

									  <!-- <button class="btn btn-sm btn-default"><i class="icon-ok"></i> Status</button> -->
									  <a href="add-adminuser.php?userid=<?php echo $value[reg_id]; ?>"><button class="btn btn-sm btn-default"><i class="icon-pencil"></i> Edit</button></a>
									  <a href="javascript:void(0)" class="removebox" data-id-delete="<?php echo $value[reg_id]; ?>" data-role="propview"><button class="btn btn-sm btn-default"><i class="icon-remove"></i> Remove </button></a>                             
								  
								  </td>
								</tr>
								<?php } }else{ ?>                                                     
								<tr>
								  <td colspan="8" align="center">Not Available</td>                          
								</tr>
								<?php } ?>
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