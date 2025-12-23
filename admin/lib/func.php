<?php
include_once('DbOperations.php');
class cDbUtils extends DbOperations
{
		function random_otp($digits=4)
		{
			$rand_otp = rand(pow(10, $digits-1), pow(10, $digits)-1);
			return $rand_otp;
		}
		function random_password( $length = 8 ) {
			$chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_-=+;:,.?";
			$password = substr( str_shuffle( $chars ), 0, $length );
			return $password;
		}
		function siteurl(){
		  return sprintf(
			"%s://%s",
			isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off' ? 'https' : 'http',
			$_SERVER['SERVER_NAME']
		  );
		}
		/* ---------------------------------- Start Setting Details --------------------------------*/
		    function insertSettingDetails($p_param_setting,$p_param_files,$p_param_setting_id){
		      if($p_param_setting_id == ""){
		          $prof_query = $this->insertQuery('settings',$p_param_setting);
		          $insert_id = mysqli_insert_id($this->db_con);
		      }else if(isset($p_param_setting_id) && $p_param_setting_id != ""){
		        $cond_data = array( 'setting_id' => $p_param_setting_id);
		        $r = $this->updateQuery('settings',$p_param_setting, $cond_data);
		      }
		      if($p_param_files['logoimg']['error']<1){
		        $imageName =  $p_param_files['logoimg']['name'];
		        $ext = substr($imageName,strrpos($imageName,'.'));

		        if($p_param_setting_id != ""){
		          $cond_data_ic = array( 'setting_id' =>  $p_param_setting_id);
		          $imgfile = "PESTDIALINDIA_LOGO_".$p_param_setting_id.$ext;
		        }else{
		          $cond_data_ic = array( 'setting_id' =>  $insert_id);
		          $imgfile = "PESTDIALINDIA_LOGO_".$insert_id.$ext;
		        }
		        $target_path = "images/settings/".$imgfile;
		        $p_param_ic = array( 'logoimg' =>  $imgfile);

		        $r = $this->updateQuery('settings',$p_param_ic, $cond_data_ic);
		        move_uploaded_file($p_param_files['logoimg']['tmp_name'], $target_path);
		      }

		      if($p_param_files['opening_adsense']['error']<1){
				        $imageName =  $p_param_files['opening_adsense']['name'];
				        $ext = substr($imageName,strrpos($imageName,'.'));

				        if($p_param_setting_id != ""){
				          $cond_data_ic = array( 'setting_id' =>  $p_param_setting_id);
				          $imgfile = "opening_adsense".$p_param_setting_id.$ext;
				        }else{
				          $cond_data_ic = array( 'setting_id' =>  $insert_id);
				          $imgfile = "opening_adsense".$insert_id.$ext;
				        }
				        $target_path = "images/settings/".$imgfile;
				        $p_param_ic = array( 'opening_adsense' =>  $imgfile);

				        $r = $this->updateQuery('settings',$p_param_ic, $cond_data_ic);
				        move_uploaded_file($p_param_files['opening_adsense']['tmp_name'], $target_path);
					}


					if($p_param_files['top_header_adsense']['error']<1){
				        $imageName =  $p_param_files['top_header_adsense']['name'];
				        $ext = substr($imageName,strrpos($imageName,'.'));

				        if($p_param_setting_id != ""){
				          $cond_data_ic = array( 'setting_id' =>  $p_param_setting_id);
				          $imgfile = "top_header_adsense".$p_param_setting_id.$ext;
				        }else{
				          $cond_data_ic = array( 'setting_id' =>  $insert_id);
				          $imgfile = "top_header_adsense".$insert_id.$ext;
				        }
				        $target_path = "images/settings/".$imgfile;
				        $p_param_ic = array( 'top_header_adsense' =>  $imgfile);

				        $r = $this->updateQuery('settings',$p_param_ic, $cond_data_ic);
				        move_uploaded_file($p_param_files['top_header_adsense']['tmp_name'], $target_path);
					}

					if($p_param_files['widget_adsense']['error']<1){
				        $imageName =  $p_param_files['widget_adsense']['name'];
				        $ext = substr($imageName,strrpos($imageName,'.'));

				        if($p_param_setting_id != ""){
				          $cond_data_ic = array( 'setting_id' =>  $p_param_setting_id);
				          $imgfile = "header_adsense".$p_param_setting_id.$ext;
				        }else{
				          $cond_data_ic = array( 'setting_id' =>  $insert_id);
				          $imgfile = "header_adsense".$insert_id.$ext;
				        }
				        $target_path = "images/settings/".$imgfile;
				        $p_param_ic = array( 'widget_adsense' =>  $imgfile);

				        $r = $this->updateQuery('settings',$p_param_ic, $cond_data_ic);
				        move_uploaded_file($p_param_files['widget_adsense']['tmp_name'], $target_path);
					}
					if($p_param_files['sidebar_adsense']['error']<1){
		        $imageName =  $p_param_files['sidebar_adsense']['name'];
		        $ext = substr($imageName,strrpos($imageName,'.'));

		        if($p_param_setting_id != ""){
		          $cond_data_ic = array( 'setting_id' =>  $p_param_setting_id);
		          $imgfile = "sidebar_adsense".$p_param_setting_id.$ext;
		        }else{
		          $cond_data_ic = array( 'setting_id' =>  $insert_id);
		          $imgfile = "sidebar_adsense".$insert_id.$ext;
		        }
		        $target_path = "images/settings/".$imgfile;
		        $p_param_ic = array( 'sidebar_adsense' =>  $imgfile);

		        $r = $this->updateQuery('settings',$p_param_ic, $cond_data_ic);
		        move_uploaded_file($p_param_files['sidebar_adsense']['tmp_name'], $target_path);

		      }
		      

		      return true;

		    }
		    /** Get All Settings **/
		    function getSettings()
		    {
		      $results = array();

		      $query = "SELECT * FROM settings ORDER BY created_on DESC";
		      $r = mysqli_query($this->db_con,$query);
		      
		      while($row = @mysqli_fetch_assoc($r))
		      {
		        $results[] = $row;
		      }
		      return $results;
		    }

		    /** Get Setting By ID **/
		    function getSetting()
		    {
		      $results = array();

		      $query = "SELECT * FROM settings order by setting_id asc limit 1";
		      $r = mysqli_query($this->db_con,$query);

		      
		      while($row = @mysqli_fetch_assoc($r))
		      {
		        $results[] = $row;
		      }
		      return $results;
		    }

		/* ---------------------------------- End Setting Details --------------------------------*/
		
		
			/* ---------------------------------- Start Team Details --------------------------------*/
			
			 function insertTeamDetails($p_param_blog,$p_param_files,$p_param_blog_id){
      if($p_param_blog_id == ""){       
          $prof_query = $this->insertQuery('team',$p_param_blog);
          $insert_id = mysqli_insert_id($this->db_con);

      }else if(isset($p_param_blog_id) && $p_param_blog_id != ""){
        $cond_data = array( 'team_id' => $p_param_blog_id);
        $r = $this->updateQuery('team',$p_param_blog, $cond_data);
      }
      if($p_param_files['teamimg']['error']<1){
        $imageName =  $p_param_files['teamimg']['name'];
        $ext = substr($imageName,strrpos($imageName,'.'));

        if($p_param_blog_id != ""){
          $cond_data_ic = array( 'team_id' =>  $p_param_blog_id);
          $imgfile = "SRILAMI_SALES_TEAM_".$p_param_blog_id.$ext;
        }else{
          $cond_data_ic = array( 'team_id' =>  $insert_id);
          $imgfile = "SRILAMI_SALES_TEAM_".$insert_id.$ext;
        }
        $target_path = "images/team/".$imgfile;
        $p_param_ic = array( 'teamimg' =>  $imgfile);

        $r = $this->updateQuery('team',$p_param_ic, $cond_data_ic);
        move_uploaded_file($p_param_files['teamimg']['tmp_name'], $target_path);
      }
      

      return true;

    }
			
			      /** Get All Team Members **/
    function getTeamlist()
    {
      $results = array();

      $query = "SELECT * FROM team ORDER BY team_created_on DESC";
      $r = mysqli_query($this->db_con,$query);
      
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
      return $results;
    }
			
			

/* ---------------------------------- Start Gallery Details --------------------------------*/

/** post gallery intl_get_error_message **/

 function insertGalleryDetails($p_param_blog,$p_param_files,$p_param_blog_id){
      if($p_param_blog_id == ""){       
          $prof_query = $this->insertQuery('gallery_images',$p_param_blog);
          $insert_id = mysqli_insert_id($this->db_con);

      }else if(isset($p_param_blog_id) && $p_param_blog_id != ""){
        $cond_data = array( 'gallery_id' => $p_param_blog_id);
        $r = $this->updateQuery('gallery_images',$p_param_blog, $cond_data);
      }
      if($p_param_files['galleryimg']['error']<1){
        $imageName =  $p_param_files['galleryimg']['name'];
        $ext = substr($imageName,strrpos($imageName,'.'));

        if($p_param_blog_id != ""){
          $cond_data_ic = array( 'gallery_id' =>  $p_param_blog_id);
          $imgfile = "SRILAMI_SALES_GALLERY_".$p_param_blog_id.$ext;
        }else{
          $cond_data_ic = array( 'gallery_id' =>  $insert_id);
          $imgfile = "SRILAMI_SALES_GALLERY_".$insert_id.$ext;
        }
        $target_path = "images/gallery/".$imgfile;
        $p_param_ic = array( 'galleryimg' =>  $imgfile);

        $r = $this->updateQuery('gallery_images',$p_param_ic, $cond_data_ic);
        move_uploaded_file($p_param_files['galleryimg']['tmp_name'], $target_path);
      }
      

      return true;

    }
        /** Get All Gallery **/
    function getGallery()
    {
      $results = array();

      $query = "SELECT * FROM gallery_images ORDER BY gallery_created_on DESC";
      $r = mysqli_query($this->db_con,$query);
      
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
      return $results;
    }

/* ---------------------------------- End Gallery Details --------------------------------*/

    /* ---------------------------------- Start Sliders Details --------------------------------*/
    function insertSlidersDetails($p_param_blog,$p_param_files,$p_param_blog_id){
      if($p_param_blog_id == ""){       
          $prof_query = $this->insertQuery('sliders',$p_param_blog);
          $insert_id = mysqli_insert_id($this->db_con);

      }else if(isset($p_param_blog_id) && $p_param_blog_id != ""){
        $cond_data = array( 'slider_id' => $p_param_blog_id);
        $r = $this->updateQuery('sliders',$p_param_blog, $cond_data);
      }
      if($p_param_files['sliderimg']['error']<1){
        $imageName =  $p_param_files['sliderimg']['name'];
        $ext = substr($imageName,strrpos($imageName,'.'));

        if($p_param_blog_id != ""){
          $cond_data_ic = array( 'slider_id' =>  $p_param_blog_id);
          $imgfile = "SRILAMI_SALES_SLIDER_".$p_param_blog_id.$ext;
        }else{
          $cond_data_ic = array( 'slider_id' =>  $insert_id);
          $imgfile = "SRILAMI_SALES_SLIDER_".$insert_id.$ext;
        }
        $target_path = "images/sliders/".$imgfile;
        $p_param_ic = array( 'sliderimg' =>  $imgfile);

        $r = $this->updateQuery('sliders',$p_param_ic, $cond_data_ic);
        move_uploaded_file($p_param_files['sliderimg']['tmp_name'], $target_path);
      }
      

      return true;

    }
    
        /******* Get All Slider list *******/
    function getSlidersList()
    {
      $results = array();

      $query = "SELECT * FROM sliders ORDER BY slider_created_on DESC";
               
      $r = mysqli_query($this->db_con,$query);
      
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
    echo "<script>console.log('this is a Variable: " . $results. "' );</script>";
      return $results;
    }
    
    
    /* ---------------------------------- End Sliders Details --------------------------------*/



/* ---------------------------------- End Service Details --------------------------------*/

 function insertwebServiceDetails($p_param_blog,$p_param_files,$p_param_blog_id){
      if($p_param_blog_id == ""){       
          $prof_query = $this->insertQuery('webservice',$p_param_blog);
          $insert_id = mysqli_insert_id($this->db_con);

      }else if(isset($p_param_blog_id) && $p_param_blog_id != ""){
        $cond_data = array( 'service_id' => $p_param_blog_id);
        $r = $this->updateQuery('webservice',$p_param_blog, $cond_data);
      }
      if($p_param_files['serviceimg']['error']<1){
        $imageName =  $p_param_files['serviceimg']['name'];
        $ext = substr($imageName,strrpos($imageName,'.'));

        if($p_param_blog_id != ""){
          $cond_data_ic = array( 'service_id' =>  $p_param_blog_id);
          $imgfile = "SRILAMI_SALES_SERVICE_".$p_param_blog_id.$ext;
        }else{
          $cond_data_ic = array( 'service_id' =>  $insert_id);
          $imgfile = "SRILAMI_SALES_SERVICE_".$insert_id.$ext;
        }
        $target_path = "images/services/".$imgfile;
        $p_param_ic = array( 'serviceimg' =>  $imgfile);

        $r = $this->updateQuery('webservice',$p_param_ic, $cond_data_ic);
        move_uploaded_file($p_param_files['serviceimg']['tmp_name'], $target_path);
      }
      

      return true;

    }
    /* ---------------------------------- start Service Details --------------------------------*/
    /******* Get All Service list *******/
    function getServices()
    {
      $results = array();

      $query = "SELECT * FROM webservice ORDER BY service_created_on DESC";
               
      $r = mysqli_query($this->db_con,$query);
      
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
    echo "<script>console.log('this is a Variable: " . $results. "' );</script>";
      return $results;
    }
    
    function getServiceById($service_id)
{
  $results = array();

  $query = "SELECT * FROM webservice WHERE service_id = ".$service_id;
           
  $r = mysqli_query($this->db_con,$query);
  
  while($row = @mysqli_fetch_assoc($r))
  {
    $results[] = $row;
  }
  return $results;
}


    function deleteService($service_id)
    {
      $query = "DELETE FROM webservice WHERE service_id = ".$service_id;
      return mysqli_query($this->db_con,$query);
    }
		
/* ---------------------------------- start Blog Details --------------------------------*/
    function insertBlogDetails($p_param_blog,$p_param_files,$p_param_blog_id){
      if($p_param_blog_id == ""){       
          $prof_query = $this->insertQuery('blogs',$p_param_blog);
          $insert_id = mysqli_insert_id($this->db_con);

      }else if(isset($p_param_blog_id) && $p_param_blog_id != ""){
        $cond_data = array( 'blog_id' => $p_param_blog_id);
        $r = $this->updateQuery('blogs',$p_param_blog, $cond_data);
      }
      if($p_param_files['blogimg']['error']<1){
        $imageName =  $p_param_files['blogimg']['name'];
        $ext = substr($imageName,strrpos($imageName,'.'));

        if($p_param_blog_id != ""){
          $cond_data_ic = array( 'blog_id' =>  $p_param_blog_id);
          $imgfile = "PESTDIALINDIA_BLOG_".$p_param_blog_id.$ext;
        }else{
          $cond_data_ic = array( 'blog_id' =>  $insert_id);
          $imgfile = "PESTDIALINDIA_BLOG_".$insert_id.$ext;
        }
        $target_path = "images/blogs/".$imgfile;
        $p_param_ic = array( 'blogimg' =>  $imgfile);

        $r = $this->updateQuery('blogs',$p_param_ic, $cond_data_ic);
        move_uploaded_file($p_param_files['blogimg']['tmp_name'], $target_path);
      }
      

      return true;

    }
    /** Get All Blogs **/
    function getBlogs()
    {
      $results = array();

      $query = "SELECT * FROM blogs ORDER BY blog_created_on DESC";
      $r = mysqli_query($this->db_con,$query);
      
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
      return $results;
    }

    /** Get All Blogs **/
    function getActiveBlogs($limit=0, $page=0)
    {
      $results = array();
      if(!empty($page)){
      	$start_limit = $limit * ($page-1);
      	$query = "SELECT * FROM blogs WHERE blog_isactive = 1 ORDER BY blog_created_on DESC limit $start_limit, $limit";
      }else if(!empty($limit)){
      	$query = "SELECT * FROM blogs WHERE blog_isactive = 1 ORDER BY blog_created_on DESC limit $limit";
      }else{
      	$query = "SELECT * FROM blogs WHERE blog_isactive = 1 ORDER BY blog_created_on DESC";
      }

      
      //print_r($query);exit();
      $r = mysqli_query($this->db_con,$query);
      
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
      return $results;
    }

    function getActiveBlogsCount(){
    	$query = "SELECT count(blog_id) as blog_count FROM blogs WHERE blog_isactive = 1";
      //print_r($query);exit();
      $r = mysqli_query($this->db_con,$query);
      
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
      return $results;
    }
    /** Get Blog By ID **/
    function getBlog($param)
    {
      $results = array();

      $query = "SELECT * FROM blogs where blog_id=".$param;
      $r = mysqli_query($this->db_con,$query);

      
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
      return $results;
    }
    /** Get Blog By ID **/
    function getActiveBlog($param)
    {
      $results = array();

      $query = "SELECT * FROM blogs where blog_isactive = 1 AND blog_id=".$param;
      $r = mysqli_query($this->db_con,$query);

      
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
      return $results;
    }
    /** Get Blog By ID **/
    function getTopBlog()
    {
      $results = array();

      $query = "SELECT * FROM blogs where blog_istop_politician	= 1 AND blog_isactive =1  order by blog_id desc limit 1";
      $r = mysqli_query($this->db_con,$query);

      
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
      return $results;
    }
    function base62encode($id) {
    	return $id;
    	$id = base64_encode($id);
	    $outstring = '';
	    $l = strlen($id);
	    for ($i = 0; $i < $l; $i += 8) {
	        $chunk = substr($id, $i, 8);
	        $outlen = ceil((strlen($chunk) * 8)/6); //8bit/char in, 6bits/char out, round up
	        $x = bin2hex($chunk);  //gmp won't convert from binary, so go via hex
	        $w = gmp_strval(gmp_init(ltrim($x, '0'), 16), 62); //gmp doesn't like leading 0s
	        $pad = str_pad($w, $outlen, '0', STR_PAD_LEFT);
	        $outstring .= $pad;
	    }
	    return $outstring;
	}

function base62decode($id) {
	return $id;
	$id = base64_decode($id);
    $outstring = '';
    $l = strlen($id);
    for ($i = 0; $i < $l; $i += 11) {
        $chunk = substr($id, $i, 11);
        $outlen = floor((strlen($chunk) * 6)/8); //6bit/char in, 8bits/char out, round down
        $y = gmp_strval(gmp_init(ltrim($chunk, '0'), 62), 16); //gmp doesn't like leading 0s
        $pad = str_pad($y, $outlen * 2, '0', STR_PAD_LEFT); //double output length as as we're going via hex (4bits/char)
        $outstring .= pack('H*', $pad); //same as hex2bin
    }
    return $outstring;
}
/* ---------------------------------- End Blog Details --------------------------------*/
/* ---------------------------------- Start Content Details --------------------------------*/
    function insertContentDetails($p_param_content,$p_param_files,$p_param_content_id){
      if($p_param_content_id == ""){
        $selectquery = "SELECT * FROM contents where contenttitle=".$p_param_content["contenttitle"];
        $selr = mysqli_query($this->db_con,$selectquery);

        if(mysqli_num_rows($selr) <= 0){
          $prof_query = $this->insertQuery('contents',$p_param_content);
          $insert_id = mysqli_insert_id($this->db_con);
        }

      }else if(isset($p_param_content_id) && $p_param_content_id != ""){
        $cond_data = array( 'content_id' => $p_param_content_id);
        $r = $this->updateQuery('contents',$p_param_content, $cond_data);
      }
      if($p_param_files['contentimg']['error']<1){
        $imageName =  $p_param_files['contentimg']['name'];
        $ext = substr($imageName,strrpos($imageName,'.'));

        if($p_param_content_id != ""){
          $cond_data_ic = array( 'content_id' =>  $p_param_content_id);
          $imgfile = "PESTDIALINDIA_CONTENT_".$p_param_content_id.$ext;
        }else{
          $cond_data_ic = array( 'content_id' =>  $insert_id);
          $imgfile = "PESTDIALINDIA_CONTENT_".$insert_id.$ext;
        }
        $target_path = "images/contents/".$imgfile;
        $p_param_ic = array( 'contentimg' =>  $imgfile);

        $r = $this->updateQuery('contents',$p_param_ic, $cond_data_ic);
        move_uploaded_file($p_param_files['contentimg']['tmp_name'], $target_path);
      }
      

      return true;

    }
    /** Get All Contents **/
    function getContents()
    {
      $results = array();

      $query = "SELECT * FROM contents ORDER BY content_created_on DESC";
      $r = mysqli_query($this->db_con,$query);
      
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
      return $results;
    }
    /** Get Content By ID **/
    function getContent($param)
    {
      $results = array();

      $query = "SELECT * FROM contents where content_id=".$param;
      $r = mysqli_query($this->db_con,$query);

      
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
      return $results;
    }

/* ---------------------------------- End Content Details --------------------------------*/


/* ---------------------------------- Start Get Admin User Details --------------------------------*/
function insertBasicDetails($p_param_basic,$p_param_basic_id)
{


	if(!empty($p_param_basic) && $p_param_basic_id == ""){
		echo $selectquery = "SELECT * FROM hm_registrations where reg_mail=".$p_param_basic["reg_mail"];
		$selr = mysqli_query($this->db_con,$selectquery);

		if(mysqli_num_rows($selr) <= 0){
			$prof_query = $this->insertQuery('hm_registrations',$p_param_basic);
			$insert_id = mysqli_insert_id($this->db_con);
		}

	}else if(isset($p_param_basic_id) && $p_param_basic_id != ""){
		$cond_data = array( 'reg_id' => $p_param_basic_id);
		$r = $this->updateQuery('hm_registrations',$p_param_basic, $cond_data);

	}

	

	return true;
}
function getMainProfile($sespropid)
{
	$results = array();
	$query = "SELECT * FROM hm_registrations where reg_status = 1 and reg_id = ".$sespropid;
	$r = mysqli_query($this->db_con,$query);
	
	while($row = @mysqli_fetch_assoc($r))
	{
		$results[] = $row;
	}
	return $results;
}
function getUserMainprofile($uid)
{
	$results = array();
	$query = "SELECT * FROM hm_registrations where reg_status = 1 and reg_id = ".$uid;
	$r = mysqli_query($this->db_con,$query);

	
	while($row = @mysqli_fetch_assoc($r))
	{
		$results[] = $row;
	}
	return $results;
}

function getUserMainprofileFull()
{
	$results = array();

	$query = "SELECT * FROM hm_registrations where reg_status = 1 ORDER BY reg_id";
	$r = mysqli_query($this->db_con,$query);

	
	while($row = @mysqli_fetch_assoc($r))
	{
		$results[] = $row;
	}
	return $results;
}

/* ---------------------------------- End Get Admin User Details --------------------------------*/
/* ---------------------------  Arpan Code Change password ------------------- */
		function mpassChange($p_newpass,$p_confpass,$p_passid)
		{
			$u_s_pswd = $p_newpass;
			$newpass = $p_newpass;
			$p_newpass = sha1($p_newpass);
			$p_confpass = sha1($p_confpass);

			$query = "SELECT u_pswd FROM users WHERE u_isactive = 1 and u_id = '$p_passid'";

			$chkpass = mysqli_query($this->db_con,$query);
			if(mysqli_num_rows($chkpass) == 1){
				$query = "UPDATE users SET u_pswd='$p_newpass',u_s_pswd='$newpass' WHERE u_id='$p_passid'";
				$r = mysqli_query($this->db_con,$query);
				
				return 1;
			}else{
				return $query;
			}
		}
		function passChange($p_oldpass,$p_newpass,$p_confpass,$p_passid)
		{
			$reg_s_pswd = $p_newpass;
			$p_oldpass = sha1($p_oldpass);
			$p_newpass = sha1($p_newpass);
			$p_confpass = sha1($p_confpass);
			$query = "SELECT reg_pswd FROM `hm_registrations` WHERE reg_status = 1 and reg_pswd = '$p_oldpass' and reg_id = '$p_passid'";
			$chkpass = mysqli_query($this->db_con,$query);
			if(mysqli_num_rows($chkpass) == 1){
				$query = "UPDATE `hm_registrations` SET `reg_pswd`='$p_newpass',`reg_s_pswd`='$reg_s_pswd' WHERE `reg_id`='$p_passid'";
				$r = mysqli_query($this->db_con,$query);
				
				return 1;
			}else{
				return $query;
			}


		}
		function get_page(array $input, $pageNum, $perPage) {
		    $start = ($pageNum-1) * $perPage;
		    $end = $start + $perPage;
		    $count = count($input);

		    // Conditionally return results
		    if ($start < 0 || $count <= $start) {
		        // Page is out of range
		        return array(); 
		    } else if ($count <= $end) {
		        // Partially-filled page
		        return array_slice($input, $start);
		    } else {
		        // Full page 
		        return array_slice($input, $start, $end - $start);
		    }
		}
		/* ---------------------------  End Arpan Code Change password ------------------- */

	function insertContactDetails($p_contact_details){
		$prof_query = $this->insertQuery('contacts',$p_contact_details);
		$insert_id = mysqli_insert_id($this->db_con);
		
  		return true;
	}
    function getEnquiryRecords()
    {
      $results = array();
      	$query = "SELECT * FROM contacts ORDER BY contact_id DESC";
      $r = mysqli_query($this->db_con,$query);
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
      return $results;
    }

    function insertRegisterDetails($p_register_details){
		$prof_query = $this->insertQuery('register_list',$p_register_details);
		$insert_id = mysqli_insert_id($this->db_con);
		
  		return true;
	}
    function getRegisterList()
    {
      $results = array();
      	$query = "SELECT * FROM register_list ORDER BY register_id DESC";
      $r = mysqli_query($this->db_con,$query);
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
      return $results;
    }

    function insertServiceDetails($p_service_details, $p_service_order_details){
    	$prof_query = $this->insertQuery('service_requests',$p_service_details);
    	$insert_id = mysqli_insert_id($this->db_con);
    	
    	if(!empty($insert_id)){
    		$services_encrypted_ids =  explode(",",$p_service_order_details["service"]);
    		foreach ($services_encrypted_ids as $service_id) {
		      $added_services[] = $this->aes_decryption($service_id);
		    }
		    $added_services = array_count_values($added_services);
  			$total_service_price = 0;
			$total_discount_price = 0;
			$total_net_price = 0;
			$item_email_html = $item_email_items_html = "";
			$item_sms_html = $item_sms_items_html = "";
		    foreach ($added_services as $service_id => $count) {
	      		if(!empty($service_id)){
	      			$service_price = 0;
    				$discount_price = 0;
	      			$service_details = $item_details = array();
	      			$service_details = $this->getServiceRow($service_id);

			        $prices = $service_details[0]['service_prices'];
			        $service_prices = json_decode($prices, true);
			        $service_house_types = $service_prices['house_type'];
			        $service_regular_prices = $service_prices['regular_price'];
			        $service_sale_prices = $service_prices['sale_price'];
			        $selected_house_type = $p_service_details['house_type'];

			        $index = array_search($selected_house_type, $service_house_types);
			        $service_regular_price = $service_regular_prices[$index];
			        $service_sale_price = $service_sale_prices[$index];

			        $service_price = ($service_regular_price * $count);
			        if(!empty($service_sale_price) && $service_regular_price > $service_sale_price){
			          $discount_price = (($service_regular_price * $count) - ($service_sale_price * $count));
			        }
			        $total_service_price = $total_service_price + $service_price;
			        $total_discount_price = $total_discount_price + $discount_price;
			        $total_net_price = $total_net_price + ($service_price - $discount_price);

			        $item_details['order_id'] = $insert_id;			        
			        $item_details['service_id'] = $service_details[0]['service_id'];
			        $item_details['service_name'] = $service_details[0]['servicetitle'];
			        $item_details['quantity'] = $count;
			        $item_details['service_regular_price'] =$service_regular_price;
			        $item_details['service_sale_price'] =  $service_sale_price;
			        $item_details['total_price'] = $service_price;
			        $item_details['discount_price'] = $discount_price;
			        $item_details['net_total'] = ($service_price - $discount_price);
			        $item_details['order_date'] = date("Y-m-d H:i:s");

			        $r = $this->insertQuery('service_order_items',$item_details);

			        $item_email_items_html .= "<tr>
			        					<td><img style='width:75px;' src='".SITE_URL."images/services/".$service_details[0]['serviceimg']."'/>".$item_details['service_name']."</td>
			        					<td>".$item_details['quantity']."</td>
			        					<td><i class='fa fa fa-inr'></i> ".$item_details['service_regular_price']."</td>
			        					<!-- <td>".$item_details['service_sale_price']."</td>
			        					<td>".$item_details['discount_price']."</td> -->
			        					</tr>";
			       	$item_sms_items_html .= $item_details['service_name'].", ";
	      		}
	      	}

     	$fromname = $username = $p_service_details['full_name'];
      	$fromaddress = $from = $p_service_details['email'];
      	$phone = $p_service_details['mobile'];
      	$house_type = $p_service_details['house_type'];
      	$area = $p_service_details['area'];
      	$location = $p_service_details['location'];
      	$location_dir = "<a href='https://www.google.com/maps/dir//".urlencode($location)."'>".$location."</a>";
        $location_link = "https://www.google.com/maps/dir//".urlencode($location);


	      	$item_email_html .= "<table style='border-collapse: collapse; table-layout: fixed' width='100%' border='1' cellpadding='2'><tr><th>Service</th><th>Quantity</th><th>Price</th></tr>".$item_email_items_html."
	      	<tr><th colspan='2' style='text-align:right;'>Total Price</th><td><i class='fa fa fa-inr'></i> ".$total_service_price."</td></tr>
	      	<tr><th colspan='2' style='text-align:right;'>Discount</th><td><i class='fa fa fa-inr'></i> ".$total_discount_price."</td></tr>
	      	<tr><th colspan='2' style='text-align:right;'>Net Price</th><td><i class='fa fa fa-inr'></i> ".$total_net_price."</td></tr>
	      	<tr><th colspan='2' style='text-align:right;'>House Size:</th><td>".$p_service_details['house_type']."</td></tr>
			<tr>
				<td colspan='3' style='text-align:left;border:0;padding:0' valign='top' width='100%'>
					<h2 style='color:#0d5290;display:block;font-family:&quot;Helvetica Neue&quot;,Helvetica,Roboto,Arial,sans-serif;font-size:18px;font-weight:bold;line-height:130%;margin:0 0 18px;text-align:left'>Address</h2>
					<address style='padding:12px 12px 0;color:#636363;border:1px solid #e5e5e5'>
						".$username."<br>"
						.$area."<br>".$location_dir."<br>".
						$phone."
						<p style='margin:0 0 16px'><a href='mailto:".$from."' target='_blank'>".$from."</a></p>
					</address>
				</td>
			</tr>
	      	</table>";

  	$to = "pestdialindia@gmail.com";
    #$to = "kkirankumar205@gmail.com";

    $subject = "[Pest Dial India] New User Request For Service [Order ID #".$insert_id."]";

    $headers  = 'MIME-Version: 1.0' . "\r\n";
    $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

    $headers .= 'From: '.$from . "\r\n";
    $message = "<html>
      <body>
          <table border='0' cellpadding='0' cellspacing='0' height='100%' width='80%'>
              <tbody>
                    <tr>
    					<td align='center' valign='top'>
    						<!-- Header -->
    						<table border='0' cellpadding='0' cellspacing='0' id='template_header'>
    							<tr style='background-color: #0d5290;border-radius: 3px 3px 0 0!important;color: #ffffff;  border-bottom: 0;  font-weight: bold;   line-height: 100%;  vertical-align: middle;   font-family:Helvetica,Roboto,Arial,sans-serif;text-align:center'>
    								<td id='header_wrapper'>
    									<h1 style='line-height:1.2'>Customer Order Details</h1>
    								</td>
    							</tr>
    							<tr>
                                  <td>
                                      <div>
                                          <p>User Information:</p>
                                          <p>Order ID #".$insert_id."</p>
                                          <table  style='border-collapse: collapse; table-layout: fixed' width='100%' cellpadding='2'>
            
                                              <tbody>
                                                 <tr>".$item_email_html."</tr>
                                              </tbody>
                                          </table>
                                      </div>
                                  </td>
                              </tr>
    						</table>
    					</td>
    				<tr>
              </tbody>
          </table>
      </body>
  </html>";
  if(@mail($to, $subject, $message, $headers)){    
      echo "1";
      #SMS
      $user_name="kiran205";
      $password ="617427";
      $number= 9848066690;
      #$number= 9371372509;
      $sender="TESTID";
      $message= "New User Request, Name:".$username.",Email:".$from.",Contact Number:".$phone.",Service:".$item_sms_items_html."House Type:".$house_type.",Service Price: Rs. ".$total_net_price.",Area:".$area.",Location:".$location_link;
       
      $url="login.bulksmsgateway.in/sendmessage.php?user=".urlencode($user_name)."&password=".urlencode($password)."&mobile=".urlencode($number)."&sender=".urlencode($sender)."&message=".urlencode($message)."&type=".urlencode('3'); 
      $ch = curl_init($url);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      $curl_scraped_page = curl_exec($ch);
      curl_close($ch);


      $to = $from;
      $from = "pestdialindia@gmail.com";
      $subject = "[Pest Dial India] Your order details! ";

      $headers  = 'MIME-Version: 1.0' . "\r\n";
      $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

      $headers .= 'From: '.$from . "\r\n";

      $message = "<html>
        <body>
            <p>Dear ".$username."</P>
            <p>Thanks for showing interest!</p>
            <table border='0' cellpadding='0' cellspacing='0' height='100%' width='80%'>
                <tbody>
                <tr>
					<td align='center' valign='top'>
						<!-- Header -->
						<table border='0' cellpadding='0' cellspacing='0' id='template_header'>
							<tr style='background-color: #0d5290;border-radius: 3px 3px 0 0!important;color: #ffffff;  border-bottom: 0;  font-weight: bold;   line-height: 100%;  vertical-align: middle;   font-family:Helvetica,Roboto,Arial,sans-serif;text-align:center'>
								<td id='header_wrapper'>
									<h1 >Your Order Details</h1>
								</td>
							</tr>
							<tr>
							    <td><p>Hi there. Your recent order on Pest Dial India has been completed. Your order details are shown below for your reference:Order ID #".$insert_id."</p></td>
							<tr>
							<tr>
							 <td>
							 ".$item_email_html."
							  <p>Thank You!<br> Pest Dial India<br> --<br>
                                ***** This is system generated Email. (<a href='http://pestdialindia.in' target='_blank'>pestdialindia@gmail.com</a>) *****</p>
                            </td>
							</tr>
						</table>
						<!-- End Header -->
					</td>
				</tr>
                    
                </tbody>
            </table>
        </body>
    </html>";
  @mail($to, $subject, $message, $headers);
    }else{echo "0";}

    	}
      return true;
  }
    function getServiceRecords()
    {
      $results = array();
        $query = "SELECT * FROM service_requests ORDER BY service_id DESC";
      $r = mysqli_query($this->db_con,$query);
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
      return $results;
    }
    function getServiceRecord($service_id)
    {
      $results = array();
        $query = "SELECT * FROM service_requests where service_id =$service_id";
      $r = mysqli_query($this->db_con,$query);
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
      return $results;
    }
    function insertServiceRowDetails($p_param_service,$p_param_files,$p_param_service_id){
       $site_url = sprintf("%s://%s/", isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off' ? 'https' : 'http',$_SERVER['SERVER_NAME'] );
      if($p_param_service_id == ""){
        $selectquery = "SELECT * FROM services where servicetitle='".$p_param_service["servicetitle"]."'";
        $selr = mysqli_query($this->db_con,$selectquery);

        if(mysqli_num_rows($selr) <= 0){
          $prof_query = $this->insertQuery('services',$p_param_service);;
          $insert_id = mysqli_insert_id($this->db_con);
          $isdup = 1;          
        }else{
          $isdup = "dd";
        }
        echo $isdup;
      }else if(isset($p_param_service_id) && $p_param_service_id != ""){
        $selectquery = "SELECT * FROM services where servicetitle='".$p_param_service["servicetitle"]."' AND service_id != $p_param_service_id";
        $selr = mysqli_query($this->db_con,$selectquery);
        if(mysqli_num_rows($selr) <= 0)
        {
          $cond_data = array( 'service_id' => $p_param_service_id);
          $r = $this->updateQuery('services',$p_param_service, $cond_data);
          $isdup = 1;
        }else{
          $isdup = "dd";
        }
        echo $isdup;
      }
      if($p_param_files['serviceimg']['error']<1){
        $imageName =  $p_param_files['serviceimg']['name'];
        if(!empty($imageName)){
          $ext = substr($imageName,strrpos($imageName,'.'));

          if($p_param_service_id != ""){
            $cond_data_ic = array( 'service_id' =>  $p_param_service_id);
            $imgfile = "PEST_SERVICE_".$p_param_service_id.$ext;
          }else{
            $cond_data_ic = array( 'service_id' =>  $insert_id);
            $imgfile = "PEST_SERVICE_".$insert_id.$ext;
          }
          $target_path = "images/services/".$imgfile;
          $p_param_ic = array( 'serviceimg' =>  $imgfile);

          $r = $this->updateQuery('services',$p_param_ic, $cond_data_ic);
          move_uploaded_file($p_param_files['serviceimg']['tmp_name'], $target_path);
        }
      }
      if($p_param_files['service_banner_img']['error']<1){
        $imageName =  $p_param_files['service_banner_img']['name'];
        if(!empty($imageName)){
          $ext = substr($imageName,strrpos($imageName,'.'));

          if($p_param_service_id != ""){
            $cond_data_ic = array( 'service_id' =>  $p_param_service_id);
            $imgfile = "PEST_SERVICE_BANNER_".$p_param_service_id.$ext;
          }else{
            $cond_data_ic = array( 'service_id' =>  $insert_id);
            $imgfile = "PEST_SERVICE_BANNER_".$insert_id.$ext;
          }
          $target_path = "images/services/banners/".$imgfile;
          $p_param_ic = array( 'service_banner_img' =>  $imgfile);

          $r = $this->updateQuery('services',$p_param_ic, $cond_data_ic);
          move_uploaded_file($p_param_files['service_banner_img']['tmp_name'], $target_path);
        }
      }
      return true;
    }
    /** Get All ServiceRows **/
    function getServiceRows()
    {
      $results = array();

      $query = "SELECT * FROM webservice ORDER BY service_id DESC";
      $r = mysqli_query($this->db_con,$query);
      
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
      return $results;
    }

    /** Get All ServiceRows **/
    function getActiveServiceRows($limit=0, $page=0)
    {
      $results = array();
      if(!empty($page)){
        $start_limit = $limit * ($page-1);
        $query = "SELECT * FROM services WHERE service_isactive = 1 ORDER BY service_id ASC limit $start_limit, $limit";
      }else if(!empty($limit)){
        $query = "SELECT * FROM services WHERE service_isactive = 1 ORDER BY service_id ASC limit $limit";
      }else{
        $query = "SELECT * FROM services WHERE service_isactive = 1 ORDER BY service_id ASC";
      }
      //print_r($query);exit();
      $r = mysqli_query($this->db_con,$query);
      
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
      return $results;
    }

    function getActiveServiceRowsCount(){
      $query = "SELECT count(service_id) as service_count FROM services WHERE service_isactive = 1";
      //print_r($query);exit();
      $r = mysqli_query($this->db_con,$query);
      
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
      return $results;
    }
    /** Get ServiceRow By ID **/
    function getServiceRow($param)
    {
      $results = array();

      $query = "SELECT * FROM services where service_id=".$param;
      $r = mysqli_query($this->db_con,$query);
      
      
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
      return $results;
    }
    /** Get ServiceRow By ID **/
    function getActiveServiceRow($param)
    {
      $results = array();

      $query = "SELECT * FROM services where service_isactive = 1 AND service_id=".$param;
      $r = mysqli_query($this->db_con,$query);

      
      while($row = @mysqli_fetch_assoc($r))
      {
        $results[] = $row;
      }
      return $results;
    }
    function getServiceItems($service_id){
    	$results = array();

      	$query = "SELECT * FROM service_order_items where order_id=".$service_id;
      	$r = mysqli_query($this->db_con,$query);

      
      	while($row = @mysqli_fetch_assoc($r))
      	{
        	$results[] = $row;
      	}
      	return $results;
    }
    function aes_encryption($id) {
      $encrypt_method = 'AES-256-CBC';                // Default
      $secret_key = 'REERUUTAWQERNCXJUY';               // Change the key!
      $secret_iv = '!IV@_$2';  // Change the init vector!
    
      // hash
      $key = hash('sha256', $secret_key);
    
      // iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
      $iv = substr(hash('sha256', $secret_iv), 0, 16);
          
        $output = openssl_encrypt($id, $encrypt_method, $key, 0, $iv);
        $output = base64_encode($output);
      return $output;
  }

function aes_decryption($id) {
  $encrypt_method = 'AES-256-CBC';                // Default
    $secret_key = 'REERUUTAWQERNCXJUY';               // Change the key!
    $secret_iv = '!IV@_$2';  // Change the init vector!
  
    // hash
    $key = hash('sha256', $secret_key);
  
    // iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
    $iv = substr(hash('sha256', $secret_iv), 0, 16);

    $output = openssl_decrypt(base64_decode($id), $encrypt_method, $key, 0, $iv);
    return $output;
}
} // end of class
?>