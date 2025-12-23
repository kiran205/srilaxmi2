<?php include("header.php");?>

<div class="content-wrapper">
		<div class="container-fluid">
			<!-- Breadcrumbs-->
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">Home</a></li>
				<li class="breadcrumb-item active">Change Password</li>
			</ol>
		  <!-- Icon Cards-->
		  <div class="matter">
				<div class="card mb-3">
					<div class="card-header">
						<i class="fa fa-table"></i> Change Password
					</div>
					<div class="card-body">
					  <form role="form" id="changepasswordform" method="post">
						<div class="form-group col-md-4">
						  <label for="modetype">Current Password <span class="req_star">*</span> <span style="display:none;" id="disp_err">Incorrect Password</span></label>
						  <input type="password" class="form-control" id="pass_crpassword" name="pass_crpassword" placeholder="Current Password" value="">
						  <input type="hidden" name="hidcheckpass" value="hidcheckpass">
						  <input type="hidden" name="session_id" id="session_id" value="<?php echo $_SESSION["reg_p_id"]; ?>">
						</div>
						<div class="form-group col-md-4">
						  <label for="modetype">New Password <span class="req_star">*</span></label>
						  <input type="password" class="form-control cap" name="pass_newpass" id="pass_newpass" placeholder="New Password" value="">
						</div>
						<div class="form-group col-md-4">
						  <label for="modetype" class="remove-box">Confirm Password <span class="req_star">*</span></label>
						  <input type="password" class="form-control" name="pass_confnewpass" id="pass_confnewpass" placeholder="Confirm New Password">
						</div>
						  <div class="clearfix"></div> <br><br>
						  <div class="form-group col-md-12">
							<button type="submit" class="btn btn-success pull-right formbtn" style="margin-left:25px;">Submit</button>
							<button type="button" class="btn btn-default pull-right">Cancel</button>
						  </div>
						  <div class="clearfix"></div>
                      </form>
					</div>
					<div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div>
				</div>
			</div>
		</div><!-- /.container-fluid-->
	</div><!-- /.content-wrapper-->


   <?php include("footer.php");?>
