<?php include("header.php");
$contents = $obj->getContents();
?>
  <div class="content-wrapper">
		<div class="container-fluid">
			<!-- Breadcrumbs-->
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">Contents</a></li>
				<li class="breadcrumb-item active">View All Contents</li>
			</ol>
		  <!-- Icon Cards-->
		  <div class="matter">
				<div class="card mb-3">
					<div class="card-header"><i class="fa fa-table"></i> Contents List</div>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
								<thead>
									<tr><th>Sr No.</th><th>Content Name</th><th>Date of Creation</th><th>Status</th><th>Controls</th></tr>
								</thead>
								<tfoot>
									<tr><th>Sr No.</th><th>Content Name</th><th>Date of Creation</th><th>Status</th><th>Controls</th></tr>
								</tfoot>
								<tbody>
									<?php
										$cnt=0;
										foreach($contents as $content)
										{
											$cnt++;?>
											 <tr id="row-contentsview-<?php echo $content["content_id"]; ?>">
												<td><?php echo $cnt;?></td>
												<td><?php echo $content["contenttitle"];?></td>
												<td><?php echo date("jS M Y",strtotime($content["content_created_on"]));?></td>
												<td><?php if($content["content_isactive"] == 1){ ?><span class="label label-success">Active</span><?php } else{ ?><span class="label label-danger">InActive</span><?php } ?></td>
												 <td>
													<a href="contents-add.php?contentid=<?php echo $content["content_id"]; ?>"><button class="btn btn-sm btn-default"><i class="fa fa-pencil"></i> Edit</button></a>
													<!-- <a href="javascript:void(0)" class="removebox" data-id-delete="<?php echo $content["content_id"]; ?>" data-role="contentsview"><button class="btn btn-sm btn-default"><i class="fa fa-remove"></i> Remove </button></a>   -->                       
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