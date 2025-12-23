<?php include("header.php");
if(isset($_REQUEST["teamid"])){
  $galleryobj = $obj->getTeamlist($_REQUEST[teamid]);
  $cnt=0;
  $curr_date = date("Y-m-d");
}
?>
  <div class="content-wrapper">
		<div class="container-fluid">
			<!-- Breadcrumbs-->
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">Home</a></li>
				<li class="breadcrumb-item active">Add Team</li>
			</ol>
		  <!-- Icon Cards-->
			<div class="matter">
				<div class="card mb-3">
					<div class="card-header"><i class="fa fa-info-circle"></i> Gallery Details</div>
					<div class="card-body">
						  <form role="form" id="addteamform" enctype="multipart/form-data">
							<div class="col-md-12">
							  <div class="widget boxed">

								<div class="widget-content">
								  <div class="padd">

									<div class="form-group col-md-12">
									  <label for="proplocs">Gallery Title <span class="req_star">*</span></label>
									  <input type="text" class="form-control" placeholder="Team Title" id="teamname" name="teamname" value="<?php if(isset($galleryobj)) echo $galleryobj[0][teamname]; ?>">
									   <input type="hidden" id="team_id" name="team_id" value="<?php if(isset($galleryobj)) echo $galleryobj[0][team_id]; ?>">
									  <input type="hidden" id="addteamdetails" name="addteamdetails" value="addteam">
									</div>
									<div class="clearfix"></div>
						
					   
									<div class="form-group col-md-4">
									  <label for="proplocs">Team Image <span class="req_star">*</span></label>
									  <input type="file" class="form-control" id="teamimg" name="teamimg" placeholder="Team Name" value="">
									  <?php	if(isset($galleryobj) && $galleryobj[0][teamimg]!=""){ ?>
									  		<img class="preview_img" src="<?php echo SITE_URL."images/team/".$galleryobj[0][teamimg];?>">
									  <?php } ?>
									</div>

							
					
						
									<!--<div class="form-group col-md-12">-->
									<!--  <label for="propdesc">Description</label>-->
									<!--  <small>( This is visible on website )</small>-->
									<!--  <textarea  class="cleditor form-control" rows="3" id="gallerydesc" name="gallerydesc" pblog_desilaceholder="Description"><?php if(isset($galleryobj)) echo $galleryobj[0][gallerydesc]; ?></textarea>-->
									<!--</div>-->
									<!--<div class="clearfix"></div>-->
							
						
						

									<div class="form-group col-md-4">
										<label for="dogtype">Is Active</label>
										<select class="form-control" id="gallery_isactive" name="team_isactive">
											<option value="1" <?php if(isset($galleryobj)) if($galleryobj[0][team_isactive] == "1"){ echo "selected"; } ?>>Active</option>
											<option value="0" <?php if(isset($galleryobj)) if($galleryobj[0][team_isactive] == "0"){ echo "selected"; } ?>>Inactive</option>
										</select>
									</div>
									<div class="clearfix"></div>
					
					
			                        <div class="clearfix"></div>
									<div class="form-group col-md-12">
									  <button type="submit" class="btn btn-success pull-right" style="margin-left:25px;">Save It</button>
									  <button type="button" class="btn btn-default pull-right">Cancel</button>
									</div>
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