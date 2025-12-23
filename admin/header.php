<?php
session_start();
include_once("config/dbconn.php");
if(!isset($_SESSION["blog_reg_p_status"]) || $_SESSION["blog_reg_p_status"] == 0){ header('Location: index.php'); }
require_once('lib/func.php');
$obj = new cDbUtils();
if($_SESSION["blog_user_login"]==1 || $_SESSION["blog_user_login"]==3)
{
	$basicinfo   = $obj->getMainProfile($_SESSION["blog_reg_p_id"]);
	$logoutpage = "logout.php";
	$changepwd = "changepassword.php";
}
  $settingobj = $obj->getSetting();
?>
<!DOCTYPE html>
<html lang="en">

<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title>Srilaxmi Sales - Admin Dashboard </title>
  <!-- Bootstrap core CSS-->
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <!-- Custom fonts for this template-->
  <link href="vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
  <!-- Page level plugin CSS-->
  <link href="vendor/datatables/dataTables.bootstrap4.css" rel="stylesheet">
  <!-- Custom styles for this template-->
  <link href="css/sb-admin.css" rel="stylesheet">
  <!-- Date picker -->
  <link rel="stylesheet" href="css/bootstrap-datepicker.min.css">
  <!-- CLEditor -->
  <link rel="stylesheet" href="css/jquery.cleditor.css">
  <!-- Select2 CSS -->
   <link rel="stylesheet" type="text/css" href="../css/select2/select2.css"/>
  <link href="css/custom.css" rel="stylesheet">
</head>

<body class="fixed-nav sticky-footer bg-dark" id="page-top">
	<div class="alert alert-danger alert-dismissable">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <strong></strong>
        </div>
        <div class="alert alert-success alert-dismissable">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <strong></strong>
        </div>
	<!-- Navigation-->
	<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top " id="mainNav">
		<!-- <?php echo SITE_URL."images/settings/".$settingobj[0][logoimg];?> -->
    <a class="navbar-brand" align="center" href="<?php echo SITE_PATH;?>"><img src="img/images/sri-laxmi-logo.png" width="250"></a>
	<button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
		<span class="navbar-toggler-icon"></span>
	</button>
	

		<div class="collapse navbar-collapse" id="navbarResponsive">
			<ul class="navbar-nav navbar-sidenav" id="exampleAccordion">
				<li class="nav-item" data-toggle="tooltip" data-placement="right" title="Dashboard">
					<a class="nav-link" href="home.php">
						<i class="fa fa-fw fa-dashboard"></i>
						<span class="nav-link-text">Dashboard</span>
					</a>
				</li>
				
				<?php if($basicinfo[0][reg_role] == 1 || $basicinfo[0][reg_role] == 2){  ?>
				<!-- <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Services">
		            <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseServices" data-parent="#exampleAccordion">
		              <i class="fa fa-fw fa-file-text-o"></i>
		              <span class="nav-link-text">Services</span>
		            </a>
		            <ul class="sidenav-second-level collapse" id="collapseServices">
		              <li>
		                <a href="services-add.php">
		                  <i class="fa fa-fw fa-plus"></i>
		                  <span class="nav-link-text">Add New</span>
		                </a>
		              </li>
		              <li>
		                <a href="viewservices.php"><i class="fa fa-fw fa-eye"></i>
		                  <span class="nav-link-text">View All</span></a>
		              </li>
		            </ul>
		          </li>					 -->


					       	<li class="nav-item" data-toggle="tooltip" data-placement="right" title="Dashboard">
					<a class="nav-link" href="add-about-content.php">
						<i class="fa fa-fw fa-envelope"></i>
						<span class="nav-link-text">About Us</span>
					</a>
				</li>

			<li class="nav-item" data-toggle="tooltip" data-placement="right" title="Sliders">
		            <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseSliders" data-parent="#exampleAccordion">
		              <i class="fa fa-fw fa-users"></i>
		              <span class="nav-link-text">Sliders</span>
		            </a>
		            <ul class="sidenav-second-level collapse" id="collapseSliders">
		              <li>
		                <a href="add-sliders.php">
		                  <i class="fa fa-fw fa-plus"></i>
		                  <span class="nav-link-text">Add New</span>
		                </a>
		              </li>
		              <li>
		                <a href="view-slider.php"><i class="fa fa-fw fa-eye"></i>
		                  <span class="nav-link-text">View All</span></a>
		              </li>
		            </ul>
		          </li>

				<li class="nav-item" data-toggle="tooltip" data-placement="right" title="Members">
		            <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseMembers" data-parent="#exampleAccordion">
		              <i class="fa fa-fw fa-users"></i>
		              <span class="nav-link-text">Service</span>
		            </a>
		            <ul class="sidenav-second-level collapse" id="collapseMembers">
		              <li>
		                <a href="add-service.php">
		                  <i class="fa fa-fw fa-plus"></i>
		                  <span class="nav-link-text">Add New</span>
		                </a>
		              </li>
		              <li>
		                <a href="view-services.php"><i class="fa fa-fw fa-eye"></i>
		                  <span class="nav-link-text">View All</span></a>
		              </li>
		            </ul>
		          </li>

				  <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Gallery">
		            <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseGallery" data-parent="#exampleAccordion">
		              <i class="fa fa-fw fa-users"></i>
		              <span class="nav-link-text">Gallery</span>
		            </a>
		            <ul class="sidenav-second-level collapse" id="collapseGallery">
		              <li>
		                <a href="add-gallery.php">
		                  <i class="fa fa-fw fa-plus"></i>
		                  <span class="nav-link-text">Add New</span>
		                </a>
		              </li>
		              <li>
		                <a href="view-gallery.php"><i class="fa fa-fw fa-eye"></i>
		                  <span class="nav-link-text">View All</span></a>
		              </li>
		            </ul>
		          </li>

				  			<li class="nav-item" data-toggle="tooltip" data-placement="right" title="Team">
		            <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseTeam" data-parent="#exampleAccordion">
		              <i class="fa fa-fw fa-users"></i>
		              <span class="nav-link-text">Team</span>
		            </a>
		            <ul class="sidenav-second-level collapse" id="collapseTeam">
		              <li>
		                <a href="add-team.php">
		                  <i class="fa fa-fw fa-plus"></i>
		                  <span class="nav-link-text">Add New</span>
		                </a>
		              </li>
		              <li>
		                <a href="view-team.php"><i class="fa fa-fw fa-eye"></i>
		                  <span class="nav-link-text">View All</span></a>
		              </li>
		            </ul>
		          </li>


				  	  <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Testimonials">
		            <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseTestimonials" data-parent="#exampleAccordion">
		              <i class="fa fa-fw fa-users"></i>
		              <span class="nav-link-text">Testimonials</span>
		            </a>
		            <ul class="sidenav-second-level collapse" id="collapseTestimonials">
		              <li>
		                <a href="add-testimonials.php">
		                  <i class="fa fa-fw fa-plus"></i>
		                  <span class="nav-link-text">Add New</span>
		                </a>
		              </li>
		              <li>
		                <a href="viewGallery.php"><i class="fa fa-fw fa-eye"></i>
		                  <span class="nav-link-text">View All</span></a>
		              </li>
		            </ul>
		          </li>

				  	<li class="nav-item" data-toggle="tooltip" data-placement="right" title="Dashboard">
					<a class="nav-link" href="enquiries.php">
						<i class="fa fa-fw fa-envelope"></i>
						<span class="nav-link-text">Contact Info</span>
					</a>
				</li>


	          	<!-- <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Dashboard">
					<a class="nav-link" href="viewservice-enquiries.php">
						<i class="fa fa-fw fa-envelope"></i>
						<span class="nav-link-text">Service Enquiries</span>
					</a>
				</li> -->
	          	<li class="nav-item" data-toggle="tooltip" data-placement="right" title="Dashboard">
					<a class="nav-link" href="enquiries.php">
						<i class="fa fa-fw fa-envelope"></i>
						<span class="nav-link-text">Contact Enquiries</span>
					</a>
				</li>
				<!-- <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Dashboard">
					<a class="nav-link" href="service-registers.php">
						<i class="fa fa-fw fa-envelope"></i>
						<span class="nav-link-text">Service Register</span>
					</a>
				</li> -->
				<li class="nav-item" data-toggle="tooltip" data-placement="right" title="Dashboard">
					<a class="nav-link" href="<?php echo $changepwd;?>">
						<i class="fa fa-fw fa-key"></i>
						<span class="nav-link-text">Changepassword</span>
					</a>
				</li>
				
				<li class="nav-item" data-toggle="tooltip" data-placement="right" title="Settings">
					<a class="nav-link" href="settings.php">
						<i class="fa fa-fw fa-cog"></i>
						<span class="nav-link-text">Settings</span>
					</a>
				</li>

		      <!--   <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Contents">
		            <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseContents" data-parent="#exampleAccordion">
		              <i class="fa fa-fw fa-file-text-o"></i>
		              <span class="nav-link-text">Contents</span>
		            </a>
		            <ul class="sidenav-second-level collapse" id="collapseContents">
		              <li>
		                <a href="contents-add.php">
		                  <i class="fa fa-fw fa-plus"></i>
		                  <span class="nav-link-text">Add New</span>
		                </a>
		              </li>
		              <li>
		                <a href="viewcontents.php"><i class="fa fa-fw fa-eye"></i>
		                  <span class="nav-link-text">View All</span></a>
		              </li>
		            </ul>
		          </li>  --->
				<?php } ?>
				<?php if($basicinfo[0][reg_role] == 1 ){  ?>
				<!--<li class="nav-item" data-toggle="tooltip" data-placement="right" title="Admin Users">-->
				<!--	<a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseAdminUsers" data-parent="#exampleAccordion">-->
				<!--		<i class="fa fa-fw fa-cogs"></i>-->
				<!--		<span class="nav-link-text">Admin Users</span>-->
				<!--	</a>-->
				<!--	<ul class="sidenav-second-level collapse" id="collapseAdminUsers">-->
				<!--		<li>-->
				<!--			<a href="add-adminuser.php">-->
				<!--				<i class="fa fa-fw fa-plus"></i>-->
				<!--				<span class="nav-link-text">Add New</span>-->
				<!--			</a>-->
				<!--		</li>-->
				<!--		<li>-->
				<!--			<a href="viewadminusers.php"><i class="fa fa-fw fa-eye"></i>-->
				<!--				<span class="nav-link-text">View All</span></a>-->
				<!--		</li>-->
				<!--	</ul>-->
				<!--</li>-->
				<?php } ?>

		  </ul>

		<ul class="navbar-nav ml-auto">

			<li class="nav-item">
				<form class="form-inline my-2 my-lg-0 mr-lg-2">
					<div class="input-group">
						<input class="form-control" type="text" placeholder="Search for...">
						<span class="input-group-append">
							<button class="btn btn-success" type="button">
								<i class="fa fa-search"></i>
							</button>
						</span>
					</div>
				</form>
			</li>
			<li class="nav-item">
				<!-- <a href=" .php" class="nav-link" data-toggle="modal" data-target="#exampleModal">-->
				<a href="<?php echo $logoutpage;?>" class="btn btn-success">
				<i class="fa fa-fw fa-sign-out"></i>Logout</a>
			</li>
      </ul>
    </div>
</nav>
<style type="text/css">
	#mainNav{
		background-color: #ffffff!important;
		webkit-box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    -moz-box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    -ms-box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    -o-box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        height: 55px;	}
	.logout{
		background-color: #007bff;
		color: #ffffff;
	}
	.bg-dark{background: #242461 !important;}
	#mainNav .navbar-collapse .navbar-sidenav > .nav-item > .nav-link:hover {
   background-color: #ef3e5e !important;
  color: #ffffff !important;
}
#mainNav ul.navbar-sidenav li:first{border-top: 1px solid #555}
</style>
