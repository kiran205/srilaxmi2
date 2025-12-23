<?php include("header.php");
$services = $obj->getServices();
?>
  <div class="content-wrapper">
		<div class="container-fluid">
			<!-- Breadcrumbs-->
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a >Srilaxmi Sales</a></li>
				<li class="breadcrumb-item active">View Services</li>
			</ol>
		  <!-- Icon Cards-->
		  <div class="matter">
				<div class="card mb-3">
					<div class="card-header"><i class="fa fa-table"></i> Services List</div>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
								<thead>
									<tr><th>Sr No.</th><th>Service Image</th><th>Title</th><th>Posted On</th><th>Status</th><th>Controls</th></tr>
								</thead>
								<tbody>
									<?php
										$cnt=0;
										foreach($services as $service)
										{
											$cnt++;?>
											 <tr id="row-serviceview-<?php echo $service["service_id"]; ?>">
												<td><?php echo $cnt;?></td>
												<td>
								<?php if($service['serviceimg']!=""){ ?>
									<img class="preview_img" src="<?php echo SITE_URL."images/services/".$service['serviceimg'];?>" style="width:100px;height:75px">
								<?php } ?>
												</td>
												<td><?php echo $service["servicetitle"];?></td>
												<!-- <td><a href="<?php echo SITE_URL."service-details.php?mid=".base64_encode($service["service_id"]);?>" alt="<?php echo $service["servicetitle"];?>" target="_blank"><?php echo $service["servicetitle"];?></a></td> -->
												<td><?php echo date("jS M Y h:i A",strtotime($service["service_created_on"]));?></td>
												<td><?php if($service["service_isactive"] == 1){ ?><span class="label label-success">Active</span><?php } else{ ?><span class="label label-danger">InActive</span><?php } ?></td>
												 <td>
													<a href="add-service.php?serviceid=<?php echo $service["service_id"]; ?>"><button class="btn btn-sm btn-default"><i class="fa fa-pencil"></i> Edit</button></a>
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
   
   
   <script>
$(document).ready(function(){
    $('.removebox').click(function(){
        var service_id = $(this).data('id-delete');
        if(confirm('Are you sure you want to delete this service?')){
            $.ajax({
                url: 'delete-service.php',
                type: 'POST',
                data: {service_id: service_id},
                success: function(response){
                    if(response == 'success'){
                        $('#row-serviceview-' + service_id).remove();
                        alert('Service deleted successfully');
                    } else {
                        alert('Error deleting service');
                    }
                }
            });
        }
    });
});
</script>