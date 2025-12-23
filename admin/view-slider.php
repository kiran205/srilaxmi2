<?php include("header.php");
$gallery = $obj->getSlidersList();
?>
  <div class="content-wrapper">
		<div class="container-fluid">
			<!-- Breadcrumbs-->
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">Srilaxmi Sales</a></li>
				<li class="breadcrumb-item active">View Sliders</li>
			</ol>
		  <!-- Icon Cards-->
		  <div class="matter">
				<div class="card mb-3">
					<div class="card-header"><i class="fa fa-table"></i> Sliders List</div>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
								<thead>
									<tr><th>Sr No.</th><th>Sliders Image</th><th>Title</th><th>Posted On</th><th>Status</th><th>Controls</th></tr>
								</thead>
								<tbody>
									<?php
										$cnt=0;
										foreach($gallery as $image)
										{
											$cnt++;?>
											 <tr id="row-imagesview-<?php echo $image["slider_id "]; ?>">
												<td><?php echo $cnt;?></td>
												<td>
								<?php if($image['sliderimg']!=""){ ?>
									<img class="preview_img" src="<?php echo SITE_URL."images/sliders/".$image['sliderimg'];?>" style="width:100px;height:75px">
								<?php } ?>
												</td>
											
												<td><?php echo $image["slidertitle"];?></td>
											
												<td><?php echo date("jS M Y h:i A",strtotime($image["slider_created_on"]));?></td>
												<td><?php if($image["slider_isactive"] == 1){ ?><span class="label label-success">Active</span><?php } else{ ?><span class="label label-danger">InActive</span><?php } ?></td>
												 <td>
													<a href="add-sliders.php?sliderid=<?php echo $image["slider_id"]; ?>"><button class="btn btn-sm btn-default"><i class="fa fa-pencil"></i> Edit</button></a>
													<a href="javascript:void(0)" class="removebox" data-id-delete="<?php echo $image["slider_id"]; ?>" data-role="sliderview"><button class="btn btn-sm btn-default"><i class="fa fa-remove"></i> Remove </button></a>                         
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