<?php include("header.php");
$gallery = $obj->getGallery();
?>
  <div class="content-wrapper">
		<div class="container-fluid">
			<!-- Breadcrumbs-->
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">Srilaxmi Sales</a></li>
				<li class="breadcrumb-item active">View Gallery</li>
			</ol>
		  <!-- Icon Cards-->
		  <div class="matter">
				<div class="card mb-3">
					<div class="card-header"><i class="fa fa-table"></i> Gallery List</div>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
								<thead>
									<tr><th>Sr No.</th><th>Gallery Image</th><th>Title</th><th>Posted On</th><th>Status</th><th>Controls</th></tr>
								</thead>
								<tbody>
									<?php
										$cnt=0;
										foreach($gallery as $image)
										{
											$cnt++;?>
											 <tr id="row-imagesview-<?php echo $image["gallery_id"]; ?>">
												<td><?php echo $cnt;?></td>
												<td>
								<?php if($image['galleryimg']!=""){ ?>
									<img class="preview_img" src="<?php echo SITE_URL."images/gallery/".$image['galleryimg'];?>" style="width:100px;height:75px">
								<?php } ?>
												</td>
												<!-- <td><a href="<?php echo SITE_URL."blog-details.php?mid=".base64_encode($image["gallery_id"]);?>" alt="<?php echo $image["gallerytitle"];?>" target="_blank"><?php echo $image["gallerytitle"];?></a></td> -->
												<td><?php echo $image["gallerytitle"];?></td>
											
												<td><?php echo date("jS M Y h:i A",strtotime($image["gallery_created_on"]));?></td>
												<td><?php if($image["gallery_isactive"] == 1){ ?><span class="label label-success">Active</span><?php } else{ ?><span class="label label-danger">InActive</span><?php } ?></td>
												 <td>
													<a href="add-gallery.php?galleryid=<?php echo $image["gallery_id"]; ?>"><button class="btn btn-sm btn-default"><i class="fa fa-pencil"></i> Edit</button></a>
													<a href="javascript:void(0)" class="removebox" data-id-delete="<?php echo $image["gallery_id"]; ?>" data-role="galleryview"><button class="btn btn-sm btn-default"><i class="fa fa-remove"></i> Remove </button></a>                         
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