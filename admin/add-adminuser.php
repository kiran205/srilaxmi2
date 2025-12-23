<?php include_once("header.php");
if($_REQUEST[userid] != ""){
$mainuserinfo   = $obj->getUserMainprofile($_REQUEST[userid]);
}
?>
<!-- Main content starts -->

<div class="content-wrapper">
		<div class="container-fluid">
			<!-- Breadcrumbs-->
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">Users</a></li>
				<li class="breadcrumb-item active">Add New User</li>
			</ol>
		  <!-- Icon Cards-->
			<div class="matter">
				<div class="card mb-3">
					<div class="card-header"><i class="fa fa-info-circle"></i> Admin User Details</div>
					<div class="card-body">
						<form role="form" id="adduserform" enctype="multipart/form-data">
						  <div class="col-md-12">
							<div class="widget boxed">
							  <div class="widget-head bblue">
								<div class="card-header"><i class="fa fa-reorder"></i> Basic Information</div><br>
								<div class="widget-icons pull-right">
								  <a href="#" class="wminimize"><i class="icon-chevron-up"></i></a>
								</div>
								<div class="clearfix"></div>
							  </div>

							  <div class="widget-content">
								<div class="padd">
								  <div class="form-group col-md-4">
									<label for="proptype">User Role <span class="req_star">*</span></label>
									<select class="form-control" id="u_role" name="u_role">
									  <option value="0">Role</option>
									  <option value="1" <?php if($mainuserinfo[0][reg_role] == 1){ echo "selected"; } ?>>Super Admin</option>
									  <option value="2" <?php if($mainuserinfo[0][reg_role] == 2){ echo "selected"; } ?>>Admin</option>
									  <option value="3" <?php if($mainuserinfo[0][reg_role] == 3){ echo "selected"; } ?>>Employee</option>
									</select>
								  </div>
								  <div class="form-group col-md-4">
									<label for="transtype">First Name <span class="req_star">*</span></label>
									<input type="text" class="form-control cap" id="u_firstname" name="u_firstname" placeholder="First Name" value="<?php echo $mainuserinfo[0][reg_fname]; ?>">
									<input type="hidden" id="u_id" name="u_id" value="<?php echo $mainuserinfo[0][reg_id]; ?>">
									<input type="hidden" class="form-control" name="adduserdetails" value="adduser">
								  </div>
								  <div class="form-group col-md-4">
									<label for="modetype">Last Name <span class="req_star">*</span></label>
									<input type="text" class="form-control cap" id="u_lastname" name="u_lastname" placeholder="Last Name" value="<?php echo $mainuserinfo[0][reg_lname]; ?>">
								  </div>
								  <div class="form-group col-md-4">
									<label for="modetype">User Password <span class="req_star">*</span></label>
									<input type="password" class="form-control cap" id="u_pswd" name="u_pswd" placeholder="Enter Password" value="<?php echo $mainuserinfo[0][reg_s_pswd]; ?>">
								  </div>
								  <div class="form-group col-md-4">
									<label for="propname">Email Id <span class="req_star">*</span></label>
									<input type="text" class="form-control" id="u_email" name="u_email" placeholder="Email Id" value="<?php echo $mainuserinfo[0][reg_mail]; ?>">
								  </div>
								  <div class="clearfix"></div>
								</div>
							  </div>
							</div>
						  </div>
						  <div class="col-md-12">
								<div class="widget boxed">
                                    <div class="widget-head bblue">
										<div class="card-header"><i class="fa fa-reorder"></i> Activate State Details</div><br>
                                        <div class="widget-icons pull-right">
											<a href="#" class="wminimize"><i class="icon-chevron-up"></i></a>
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
									<div class="widget-content">
                                        <div class="padd">
                                            <div class="form-group col-md-4">
												<label for="dogtype">Is Active</label>
                                                <select class="form-control" id="u_isactive" name="u_isactive">
													<option value="1" <?php if($mainuserinfo[0][reg_status] == "1"){ echo "selected"; } ?>>Active</option>
                                                    <option value="0" <?php if($mainuserinfo[0][reg_status] == "0"){ echo "selected"; } ?>>Inactive</option>
                                                </select>
                                            </div>
											<div class="clearfix"></div>
                                            <br><br>
											<div class="form-group col-md-12">
                                                <button type="submit" class="btn btn-success pull-right formbtn" style="margin-left:25px;">Save</button>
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
