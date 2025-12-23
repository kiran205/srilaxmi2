<?php session_start(); include_once("config/dbconn.php"); if($_SESSION["blog_reg_p_status"] == 1 ){ header('Location: home.php'); }  ?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<meta name="description" content="">
		<meta name="author" content="">
		<title>Srilaxmi Sales - - Admin</title>
		<!-- Bootstrap core CSS-->
		<link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
		<!-- Custom fonts for this template-->
		<link href="vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
		<!-- Custom styles for this template-->
		<link href="css/sb-admin.css" rel="stylesheet">
		<link href="css/custom.css" rel="stylesheet">
	</head>

	<body class="bg-dark">
		<div class="container" style="padding-top: 70px">
			<div class="card card-login mx-auto mt-5">
				<!-- <a align="center" href="<?php echo SITE_PATH;?>"><img src="<?php echo SITE_URL."img/logo-sharani.png";?>" width="200"></a> -->
				<a align="center" href="<?php echo SITE_PATH;?>"><img src="img/images/sri-laxmi-logo.png" width="400"></a>

				<div class="card-header">Admin Login</div>
				<div class="card-body">
					<form class="form-horizontal" method="post" id="hm-login-account">
						<div class="form-group">
							<label class="input-name" for="exampleInputEmail1">Email address : </label>
							<input type="text" class="form-control" id="username" name="username" aria-describedby="emailHelp" placeholder="Email">
						</div>
						<div class="form-group">
							<label class="input-name" for="exampleInputPassword1">Password :</label>
							<input type="password" class="form-control" id="lg-paswd" name="lg-paswd" placeholder="Password">
						</div>
						<div class="form-group">
							<div class="form-check">
								<label class="form-check-label">
								<input class="form-check-input" type="checkbox"> Remember Password</label>
							</div>
						</div>
						 <button class="submit btn btn-success btn-block pull-right" type="submit">
                              SIGN IN
                              <i class="icon-angle-right"></i>
                          </button>
					</form>
				</div>
			</div>
		</div>
		<div class="alert alert-danger alert-dismissable">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <strong></strong>
        </div>
        <div class="alert alert-success alert-dismissable">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <strong></strong>
        </div>
		<!-- Bootstrap core JavaScript-->
		<script src="vendor/jquery/jquery.min.js"></script>
		<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
		<!-- Core plugin JavaScript-->
		<script src="vendor/jquery-easing/jquery.easing.min.js"></script>
		<script src="js/common.js"></script>
		<style>
			.bg-dark {
				background-color: #343a40!important;
				background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),url(../images/parallax-6.jpg);
				background-size: cover;
			}
			.input-name{
				color:#222222;
				font-weight: 600;
			}
			.btn-success{
				color: #fff;
    			background-color: #242461;
   				border-color: #242461;
			}
			.btn-success:hover{background: #ef3e5e}
		</style>
		</body>
</html>
