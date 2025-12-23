<?php include("header.php");?>
  <div class="content-wrapper" style="margin-top: 18px;">
		<div class="container-fluid">
			<!-- Breadcrumbs-->
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">Dashboard</a></li>
				<li class="breadcrumb-item active">My Dashboard</li>
			</ol>
		  <!-- Icon Cards-->
		  <div class="row">
				<div class="col-md-12 mb-3">
					Welcome, <?php echo $basicinfo[0]["reg_fname"]." ".$basicinfo[0]["reg_lname"];?>
			</div>
		</div>  
    </div>

    <!-- /.container-fluid-->
    <!-- /.content-wrapper-->
   <?php include("footer.php");?>