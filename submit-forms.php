<?php

    session_start();
    include_once("admin/config/dbconn.php");
    include_once('admin/lib/func.php');
    require("admin/lib/phpmailer.php");
    $obj = new cDbUtils();

  if(isset($_POST['tabtype']) && $_POST['tabtype']=="select_service_tab"){   
    $selected_house_type = $_POST['selected_house_type'];
    $services = $obj->getActiveServiceRows();
    if(!empty($services)){
      foreach ($services as $service) {
        $prices =$service['service_prices'];
        $service_prices = json_decode($prices, true);
        $service_house_types = $service_prices['house_type'];
        $service_regular_prices = $service_prices['regular_price'];
        $service_sale_prices = $service_prices['sale_price'];

        $index = array_search($selected_house_type, $service_house_types);
        $service_regular_price = $service_regular_prices[$index];
        $service_sale_price = $service_sale_prices[$index];
        ?>
        <div class="card ser-card">
          <div class="row" style="margin: 0px;">
              <div class="col-md-3 pr-0">
                  <div class="ser-img">
                      <img src="<?php echo "images/services/".$service['serviceimg'];?>" alt="<?php  echo $service['servicetitle']; ?>" class="img-thumbnail">
                  </div>
              </div>
              <div class="col-md-6">
                  <h6 class="mb-1 font-weight-bold"><?php echo $service['servicetitle'];?></h6>
                  <p>
                    <?php if(!empty($service_sale_price)){?>
                      <del style="color: #bdbdbd;"> ₹ <?php echo $service_regular_price;?> </del>
                      <strong> ₹ <span id="<?php echo $service['service_id'];?>"><?php echo $service_sale_price;?></span> </strong>
                      <span class="text-success">  </span>
                    <?php }else{?>
                      <strong> ₹ <span id="<?php echo $service['service_id'];?>"><?php echo $service_regular_price;?></span> </strong>
                    <?php } ?>
                  </p>
              </div>
              <div class="col-md-3 add-btns p-1">
                  <div class="service-add d-inline" id="add-service-<?php echo $obj->aes_encryption($service['service_id']);?>">
                      <button type="button" class="btn p-1 btn-outline-success add_service" data-id="<?php echo $obj->aes_encryption($service['service_id']);?>">Add +</button>
                  </div>
              </div>
          </div>
          <hr class="service-hr">
          <div class="service-details">
            <?php
              $advantages =$service['advantages_list'];
              if(!empty($advantages)){
                $advantages_list = json_decode($advantages, true);
                foreach ($advantages_list as $advantages_link) {?>
                  <p> <i class="fa fa-circle" aria-hidden="true"></i><?php echo $advantages_link;?></p>
                <?php }
              }
            ?>               
            <h6 class="view-details mb-0 mt-2 font-weight-bold" data-id="<?php echo $obj->aes_encryption($service['service_id']);?>"><a> View Details <i class="fa fa-chevron-right" aria-hidden="true"></i> </a> </h6>
          </div>
      </div>
      <?php }
      }
    die();
  }
  if(isset($_POST['added_service']) && $_POST['added_service']="added_service"){
    $service_id = $obj->aes_decryption($_POST['service_id']);
    $selected_service = $_POST['selected_service'];

    if(!empty($service_id)){
      if(empty($selected_service))
        $selected_service = $obj->aes_encryption($service_id);
      else{
        $selected_service = $selected_service.",".$obj->aes_encryption($service_id);
      }
    }
    print_r($selected_service);
    die();    
  }
  if(isset($_POST['tabtype']) && $_POST['tabtype']=="service_order_details"){
    $selected_house_type = $_POST['selected_house_type'];
    $added_services_encrypted_ids = explode(",",$_POST['selected_service']);
    if(count($added_services_encrypted_ids) > 0 ){
    foreach ($added_services_encrypted_ids as $service_id) {
      $added_services[] = $obj->aes_decryption($service_id);
    }
    $service_total_price = 0;
    $total_discount_price = 0;

    $added_services = array_count_values($added_services);
    foreach ($added_services as $service_id => $count) {
      if(!empty($service_id)){
        $service_details = null;
        $advantages = $advantages_html = '';
        $service_details = $obj->getServiceRow($service_id);

        $prices = $service_details[0]['service_prices'];
        $service_prices = json_decode($prices, true);
        $service_house_types = $service_prices['house_type'];
        $service_regular_prices = $service_prices['regular_price'];
        $service_sale_prices = $service_prices['sale_price'];

        $index = array_search($selected_house_type, $service_house_types);
        $service_regular_price = $service_regular_prices[$index];
        $service_sale_price = $service_sale_prices[$index];

        $service_total_price += ($service_regular_price * $count);
        if(!empty($service_sale_price) && $service_regular_price > $service_sale_price){
          $total_discount_price += (($service_regular_price * $count) - ($service_sale_price * $count));
        }
      }
      $advantages =$service_details[0]['advantages_list'];
      if(!empty($advantages)){
        $advantages_list = json_decode($advantages, true);
        foreach ($advantages_list as $advantages_link) {
          $advantages_html .= '<p class="text-secondary mb-0">'.$advantages_link.'</p>';
        }
      }
      $service_html .='<hr>
                      <div class="row">               
                            <div class="col-md-6">
                                <h6 class="font-weight-bold item_name"> '.$service_details[0]['servicetitle'].'</h6>'.$advantages_html.'
                                <p>'; 
                                if(!empty($service_sale_price)){
                                    $service_html .='<del style="color: #bdbdbd;"> ₹ '.$service_regular_price.'</del>';
                                }
                                $service_html .='<strong> ₹ <span>'.$service_regular_price.'</span> </strong>';
                                if(!empty($service_sale_price)){
                                    $service_html .='<span class="text-success"> 22% off </span>';
                                }
                                $service_html .='</p>            
                            </div>
                            <div class="col-md-6 text-right">
                                <div class="ser-details-btn">
                                   <div class="btn-group btn-group-lg mt-3">
                                        <button type="button" class="btn btn-primary btn-sm minus" data-id="'.$obj->aes_encryption($service_details[0]['service_id']).'"><i class="fa fa-minus" aria-hidden="true"></i></button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm" id="'.$obj->aes_encryption($service_details[0]['service_id']).'">'.$count.'</button>
                                        <button type="button" class="btn btn-primary btn-sm plus" data-id="'.$obj->aes_encryption($service_details[0]['service_id']).'"><i class="fa fa-plus" aria-hidden="true"></i></button>
                                    </div>
                                </div>              
                            </div>
                        </div>';
    }
    $total_price = ($service_total_price - $total_discount_price);
    ?>

      <div class="row">           
        <div class="col-md-6"><p class="mb-1"> Item Total</p></div>
        <div class="col-md-6 text-right">
            <p class="mb-1"><i class="fa fa fa-inr"></i> <span class="item_price"><?php echo $service_total_price;?></span> </p>
        </div>
      </div>                    
      <div class="row">                   
          <div class="col-md-6">
           <p class="mb-1"> Offer Discount </p>
          </div>
          <div class="col-md-6 text-right">
              <p class="mb-1 text-success"> <i class="fa fa fa-inr"></i> <?php echo $total_discount_price;?> </p>
          </div>
      </div>
      <hr>                    
      <div class="row">                   
          <div class="col-md-6">
              <p class="font-weight-bold"> Total </p>                     
          </div>
          <div class="col-md-6 text-right"><p class="font-weight-bold"> <i class="fa fa fa-inr"></i> <span class="item_price"><?php echo $total_price; ?></span></p></div>
      </div>
      <?php echo $service_html;?>
                                
     <!-- <div class="text-center second-btn p-4">
          <button type="button" class="btn btn-primary"> <i class="fa fa fa-inr"></i> <span class="item_price"><?php echo $total_price;?></span> Pay </button>
      </div>---->
  <?php
      }else{
        echo "<p>No services added.</p>";
      }

    die();
  }
  /*if(!empty($_POST['decrease_service_quantity']) && $_POST['decrease_service_quantity'] == 1){

    $service_id = $_POST['service_id'];
    $added_services_encrypted_ids = $_POST['selected_services'];
    foreach ($added_services_encrypted_ids as $selected_service_id) {
      $added_services[] = $obj->aes_decryption($selected_service_id);
    }
    $added_services = array_count_values($added_services);

    $selected_service_quantity = $added_services[$service_id];
    $added_services[$service_id] = ($selected_service_quantity-1);
  }*/
  if(!empty($_POST['submit_service_order'])){
      $p_service_details = array();
  
      $p_service_details['full_name'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['user_name'])));
      $p_service_details['mobile'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['user_mobile'])));
      $p_service_details['email'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['user_email'])));
      $p_service_details['location'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['selected_location'])));
      $p_service_details['house_type'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['selected_house_type'])));
      $p_service_details['landmark'] = '';
      $p_service_details['area'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['area'])));

      $p_service_details['contacted_on'] = date("Y-m-d H:i:s");
      
      $p_service_details['already_informed'] = isset($_POST["already_informed"]) ? $_POST["already_informed"] : 0;
      $p_service_details['contact_notes'] = isset($_POST["contact_notes"]) ? $_POST["contact_notes"] : NULL;
      
      $p_service_order_details['service'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['selected_service'])));
      
      $contact_details = $obj->insertServiceDetails($p_service_details, $p_service_order_details);

      print_r($contact_details);
      die;
  }
  if(!empty($_POST['view_service_details']) && $_POST['view_service_details'] == 1){
    $service_id = $obj->aes_decryption($_POST['service_id']);
    $selected_house_type = $_POST['selected_house_type'];
    $count = $_POST['count'];
    
    if(!empty($service_id)){
      $service_details = $obj->getServiceRow($service_id);
      $service_details = $service_details[0];
      $prices = $service_details['service_prices'];
      $service_prices = json_decode($prices, true);
      $service_house_types = $service_prices['house_type'];
      $service_regular_prices = $service_prices['regular_price'];
      $service_sale_prices = $service_prices['sale_price'];

      $index = array_search($selected_house_type, $service_house_types);
      $service_regular_price = $service_regular_prices[$index];
      $service_sale_price = $service_sale_prices[$index];
      ?>
      <div class="service-details" style="height:250px;">
        <div class="close-right-div">X</div>
        <div>
          <img src="<?php echo "images/services/banners/".$service_details['service_banner_img'];?>" alt="<?php  echo $service_details['servicetitle']; ?>" class="img-thumbnail">
        </div>
      <div style="padding: 5px 20px;border-right: 1px solid rgba(0,0,0,.2);">
        <h5 class="font-weight-bold"><?php  echo $service_details['servicetitle']; ?></h5>
        <p style="font-size: 15px;">
          <?php if(!empty($service_sale_price)){?>
            <del style="color: #bdbdbd;"> ₹ <?php echo $service_regular_price;?> </del>
            <strong style="color: #000;">  ₹ <span id="<?php echo $service['service_id'];?>"><?php echo $service_sale_price;?></span> </strong>
            <span class="text-success"> 22% off </span>
          <?php }else{?>
            <strong style="color: #000;"> ₹ <span id="<?php echo $service['service_id'];?>"><?php echo $service_regular_price;?></span> </strong>
          <?php } ?>
        </p>
        <div class="ser-details-btn">
          <div class="btn-group btn-group-lg">
              <button type="button" class="btn btn-primary btn-sm view-minus" data-id="<?php echo $obj->aes_encryption($service_details['service_id']);?>"><i class="fa fa-minus" aria-hidden="true"></i></button>
              <button class="btn btn-outline-secondary btn-sm" id="view-service-details-<?php echo $obj->aes_encryption($service_details['service_id']);?>"><?php echo $count;?></button>
              <button type="button" class="btn btn-primary btn-sm view-plus" data-id="<?php echo $obj->aes_encryption($service_details['service_id']);?>"><i class="fa fa-plus" aria-hidden="true"></i></button>
          </div>
        </div>        
        <?php
          $advantages =$service_details['advantages_list'];             
          $advantages_list = json_decode($advantages, true);
          if(!empty($advantages_list)){?>
            <div class="adv-details mt-2">
              <h6 class="font-weight-bold"> Advantages</h6>
              <ul>
                <?php foreach ($advantages_list as $advantages_link) {?>
                  <li><?php echo $advantages_link;?></li>
                <?php } ?>                
            </ul>
        </div>  
        <?php } ?>
        <?php
          $validity_list =$service_details['validity_list'];             
          $validity_list = json_decode($validity_list, true);
          if(!empty($validity_list)){?>
            <div class="adv-details mt-2">
              <h6 class="font-weight-bold"> Validity</h6>
              <ul>
                <?php foreach ($validity_list as $validity) {?>
                  <li><?php echo $validity;?></li>
                <?php } ?>                
            </ul>
        </div>  
        <?php } ?>
        <?php
          $practices_list =$service_details['practices_list'];             
          $practices_list = json_decode($practices_list, true);
          if(!empty($practices_list)){?>
            <div class="adv-details mt-2">
              <h6 class="font-weight-bold"> Best Practices</h6>
              <ul>
                <?php foreach ($practices_list as $practice) {?>
                  <li><?php echo $practice;?></li>
                <?php } ?>                
              </ul>
            </div>  
        <?php } ?>
       <?php
          $treatment_techniques_list =$service_details['treatment_techniques_list'];             
          $treatment_techniques_list = json_decode($treatment_techniques_list, true);
          if(!empty($treatment_techniques_list)){?>
            <div class="adv-details mt-2">
              <h6 class="font-weight-bold"> Treatment Techniques</h6>
              <ul>
                <?php foreach ($treatment_techniques_list as $treatment_technique) {?>
                  <li><?php echo $treatment_technique;?></li>
                <?php } ?>                
              </ul>
            </div>  
        <?php } ?>
        </div>
      </div>
      <?php
    }
  }
  if(isset($_POST['addcontactdetails']))
  {
      $p_contact_details = array();
  
      $p_contact_details['full_name'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['contact_name'])));
      $p_contact_details['mobile'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['contact_phone'])));
      $p_contact_details['email'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['contact_email'])));
      $p_contact_details['location'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['contact_location'])));
      $p_contact_details['message'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['contact_message'])));
     
      $p_contact_details['contacted_on'] = date("Y-m-d H:i:s");
      
      $p_contact_details['already_informed'] = isset($_POST["already_informed"]) ? $_POST["already_informed"] : 0;
      $p_contact_details['contact_notes'] = isset($_POST["contact_notes"]) ? $_POST["contact_notes"] : NULL;
      
      $contact_details = $obj->insertContactDetails($p_contact_details);
      $username = $_POST["contact_name"];
      $to = "pestdialindia@gmail.com";
      $from = $_POST["contact_email"];
      $phone = $_POST["contact_phone"];
      $city = $_POST["contact_location"];
      $msg = $_POST["contact_message"];

      $subject = "[Pest Dial India] User Contact Details";

      $headers  = 'MIME-Version: 1.0' . "\r\n";
      $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

      $headers .= 'From: '.$from . "\r\n";

      $message = "<html>
      <body>
          <table cellpadding='0' cellspacing='0' border='0'>
              <tbody>
                  <tr>
                      <td>
                          <div>
                              <p>User Information:</p>
                              <table  style='border-collapse: collapse; table-layout: fixed' width='90%' border='1' cellpadding='2'>
                                  <tbody>
                                      <tr><td>Name :</td> <td>".$username."</td> </tr>
                                      <tr><td>Email :</td><td><a href='mailto:".$from."' target='_blank'>".$from."</a></td> </tr>
                                      <tr><td>Contact Number :</td> <td>".$phone."</td> </tr>
                                      <tr><td>Location :</td> <td>".$city."</td> </tr>
                                      <tr><td>Message :</td><td>".$msg."</td> </tr>
                                  </tbody>
                              </table>
                          </div>
                      </td>
                  </tr>
              </tbody>
          </table>
      </body>
  </html>";
  if(@mail($to, $subject, $message, $headers)){
      echo "1";
      $to = $from;
      $from = "pestdialindia@gmail.com";
      $subject = "[Pest Dial India] Thanks for contacting us! ";

      $headers  = 'MIME-Version: 1.0' . "\r\n";
      $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

      $headers .= 'From: '.$from . "\r\n";

      $message = "<html>
        <body>
            <p>Dear ".$username."</P>
            <p>Thank you for contacting us!</p>
            <table cellpadding='0' cellspacing='0' border='0'>
                <tbody>
                    <tr>
                        <td>
                            <div>
                                <p>Your Enquiry Information:</p>
                                <table style='border-collapse: collapse; table-layout: fixed' width='90%' border='1' cellpadding='2'>
                                    <tbody>
                                        <tr><td>Name :</td> <td>".$username."</td> </tr>
                                        <tr><td>Email :</td><td><a href='mailto:".$to."' target='_blank'>".$to."</a></td> </tr>
                                        <tr><td>Contact Number :</td> <td>".$phone."</td> </tr>
                                        <tr><td>Location :</td> <td>".$city."</td> </tr>
                                        <tr><td>Message :</td><td>".$msg."</td> </tr>
                                    </tbody>
                                </table>
                                <p>Thank you for contacting us. We will respond as soon as possible.</p>
                                <p>Thank You!<br> Pest Dial India<br> --<br>
                                ***** This is system generated Email. (<a href='http://pestdialindia.in' target='_blank'>pestdialindia@gmail.com</a>) *****</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </body>
    </html>";
  @mail($to, $subject, $message, $headers);
    }
          else{echo "0";}
          die;
  }
  if(isset($_POST['addregisterdetails']))
  {
      $p_register_details = array();
      
      $p_register_details['service'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['service'])));
      $p_register_details['service_type'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['service_type'])));
      $p_register_details['house_type'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['house_type'])));
      $p_register_details['full_name'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['register_name'])));
      $p_register_details['mobile'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['register_phone'])));
      $p_register_details['email'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['register_email'])));
      $p_register_details['message'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['register_message'])));
     
      $p_register_details['registered_on'] = date("Y-m-d H:i:s");
      
      $p_register_details['already_informed'] = isset($_POST["already_informed"]) ? $_POST["already_informed"] : 0;
      $p_register_details['register_notes'] = isset($_POST["register_notes"]) ? $_POST["register_notes"] : NULL;
      
      $register_details = $obj->insertRegisterDetails($p_register_details);
      $service = $p_register_details['service'];
      $service_type = $p_register_details['service_type'];
      $house_type = $p_register_details['house_type'];
      $username = $p_register_details['register_name'];
      $to = "pestdialindia@gmail.com";
      $from = $p_register_details['register_email'];
      $phone = $p_register_details['register_phone'];
      $msg = $p_register_details['register_message'];

      $subject = "[Pest Dial India] User Register Details";

      $headers  = 'MIME-Version: 1.0' . "\r\n";
      $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

      $headers .= 'From: '.$from . "\r\n";

      $message = "<html>
      <body>
          <table cellpadding='0' cellspacing='0' border='0'>
              <tbody>
                  <tr>
                      <td>
                          <div>
                              <p>User Information:</p>
                              <table  style='border-collapse: collapse; table-layout: fixed' width='90%' border='1' cellpadding='2'>
                                  <tbody>
                                      <tr><td>Service :</td> <td>".$service."</td> </tr>
                                      <tr><td>Service Type :</td> <td>".$service_type."</td> </tr>
                                      <tr><td>House Type :</td> <td>".$house_type."</td> </tr>
                                      <tr><td>Name :</td> <td>".$username."</td> </tr>
                                      <tr><td>Email :</td><td><a href='mailto:".$from."' target='_blank'>".$from."</a></td> </tr>
                                      <tr><td>Contact Number :</td> <td>".$phone."</td> </tr>
                                      <tr><td>Message :</td><td>".$msg."</td> </tr>
                                  </tbody>
                              </table>
                          </div>
                      </td>
                  </tr>
              </tbody>
          </table>
      </body>
  </html>";
  if(@mail($to, $subject, $message, $headers)){
      echo "1";
      $to = $from;
      $from = "pestdialindia@gmail.com";
      $subject = "[Pest Dial India] Thanks for registering! ";

      $headers  = 'MIME-Version: 1.0' . "\r\n";
      $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

      $headers .= 'From: '.$from . "\r\n";

      $message = "<html>
        <body>
            <p>Dear ".$username."</P>
            <p>Thank you for registering!</p>
            <table cellpadding='0' cellspacing='0' border='0'>
                <tbody>
                    <tr>
                        <td>
                            <div>
                                <p>Your Enquiry Information:</p>
                                <table style='border-collapse: collapse; table-layout: fixed' width='90%' border='1' cellpadding='2'>
                                    <tbody>
                                        <tr><td>Service :</td> <td>".$service."</td> </tr>
                                        <tr><td>Service Type :</td> <td>".$service_type."</td> </tr>
                                        <tr><td>House Type :</td> <td>".$house_type."</td> </tr>
                                        <tr><td>Name :</td> <td>".$username."</td> </tr>
                                        <tr><td>Email :</td><td><a href='mailto:".$to."' target='_blank'>".$to."</a></td> </tr>
                                        <tr><td>Contact Number :</td> <td>".$phone."</td> </tr>
                                        <tr><td>Message :</td><td>".$msg."</td> </tr>
                                    </tbody>
                                </table>
                                <p>Thank you for registering.</p>
                                <p>Thank You!<br> Pest Dial India<br> --<br>
                                ***** This is system generated Email. (<a href='http://pestdialindia.in' target='_blank'>pestdialindia@gmail.com</a>) *****</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </body>
    </html>";
  @mail($to, $subject, $message, $headers);
    }
          else{echo "0";}
          die;
  }
	function seourl($text)
    {
        $text = preg_replace('/\W+/', '-', $text);
        $text = strtolower(trim($text, '-'));
        return $text;
    }
    function getExtension($str) {
		$i = strrpos($str,".");
        if (!$i) { return ""; }
		$l = strlen($str) - $i;
		$ext = substr($str,$i+1,$l);
		return $ext;
   }
   /** Signout Visitor Entry from Table **/
	if(isset($_POST['signoutcode']) && $_POST['signoutcode'] == "suresignout")
	{

		if($_POST[target] == "Visitorsinfoview"){
			$table = "visitorinfo";
			//$cond_id = "id";
			$cond_id = "tag_no";
		}
		$currtime = date('Y-m-d H:i:s');
		$sql = "update $table set checkout='$currtime',status=1 where $cond_id ='".$_POST[dataid]."'";
		$mm=mysqli_query($connection,$sql);
	}
   /** Delete Entry from Table **/
	if(isset($_POST['deletecode']) && $_POST['deletecode'] == "suredelete")
	{
    
		if($_POST[target] == "blogsview"){
			$table = "blogs";
			$cond_id = "blog_id";
		}
			if($_POST[target] == "sliderview"){
			$table = "sliders";
			$cond_id = "slider_id";
		}
		if($_POST[target] == "designationsview"){
			$table = "designations";
			$cond_id = "desi_id";
		}
		
		if($_POST[target] == "usersview"){
			$table = "users";
			$cond_id = "u_id";
		}
    if($_POST[target] == "servicesview"){
      $table = "services";
      $cond_id = "service_id";
    }
		$sql = "delete from $table where $cond_id =".$_POST[dataid];
		$mm=mysqli_query($connection,$sql);
	}
  if(isset($_POST['deleteimg']) && $_POST['deleteimg'] == "suredelete")
  {
    if($_POST[target] == "article_images"){
          $table = "article_images";
          $cond_id = "img_id";

          $sql = "delete from $table where $cond_id =".$_POST[dataid];
          $mm=mysqli_query($connection,$sql);
      }
  }

  	/*------------------------------------- Add Sliders -------------------------------------*/
  if(isset($_POST["addslidersdetails"]) && isset($_POST["addslidersdetails"]) == "addslider")
    {
      define ("MAX_SIZE","1024");
        $p_blog_details = array();

        $p_blog_details['user_id'] = $_SESSION["blog_reg_p_id"];
        $p_blog_details['slidertitle'] = $_POST['slidertitle'];
        $p_blog_details['sliderseotitle'] = seourl($_POST['slidertitle']);
               
        if($_POST['slider_id']=="")
          $p_blog_details['slider_created_on'] = date("Y-m-d H:i:s");
        $p_blog_details['slider_updated_on'] = date("Y-m-d H:i:s");
        $p_blog_details['slider_isactive'] = $_POST["slider_isactive"];
        $p_files_details = array();

        $p_files_details['sliderimg'] = $_FILES['sliderimg'];
        if(filesize($_FILES['sliderimg']['tmp_name']) > MAX_SIZE*1024){
            echo "1m";
        }else{
          $blog = $obj->insertSlidersDetails($p_blog_details,$p_files_details,$_POST['slider_id']);
        }
    }
    
    
	/*------------------------------------- Add webService -------------------------------------*/
  if(isset($_POST["addwebservicedetails"]) && isset($_POST["addwebservicedetails"]) == "addwebService")
    {
         echo("<script>console.log('PHP: " . $p_blog_details . "');</script>");
      define ("MAX_SIZE","1024");
        $p_blog_details = array();

        $p_blog_details['user_id'] = $_SESSION["blog_reg_p_id"];
        $p_blog_details['service_id'] = $_SESSION["10"];
        $p_blog_details['servicetitle'] = $_POST['servicetitle'];
        $p_blog_details['serviceseotitle'] = seourl($_POST['servicetitle']);
        $p_blog_details['servicedesc'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['servicedesc'])));
               
        if($_POST['service_id']=="")
          $p_blog_details['service_created_on'] = date("Y-m-d H:i:s");
        $p_blog_details['service_updated_on'] = date("Y-m-d H:i:s");
        $p_blog_details['service_isactive'] = $_POST["service_isactive"];
        $p_files_details = array();

        $p_files_details['serviceimg'] = $_FILES['serviceimg'];
        
       
        if(filesize($_FILES['serviceimg']['tmp_name']) > MAX_SIZE*1024){
            echo "1m";
        }else{
          $blog = $obj->insertwebServiceDetails($p_blog_details,$p_files_details,$_POST['service_id']);
        }
    }


	/*-------------------------------------Admin Blog Login Settings-------------------------------------*/
	if(isset($_POST["lg-paswd"]) && isset($_POST["lg-paswd"]) != ""){
        if(preg_match('/@/i', $_POST["username"]) == 1){
            $col = "reg_mail";
        }
        $query_verify = mysqli_query($connection,"Select reg_id,reg_status from hm_registrations where $col = '".mysqli_real_escape_string($connection,$_POST["username"])."' and reg_pswd = '".sha1(mysqli_real_escape_string($connection,$_POST["lg-paswd"]))."'");
           $qval = @mysqli_fetch_array($query_verify);
            if(@mysqli_num_rows($query_verify) < 1)
            {
                echo "error";
            }
            else{
                echo $qval['reg_status'];
                $_SESSION["blog_reg_p_status"] = $qval['reg_status'];
                $_SESSION["blog_reg_p_id"] = $qval['reg_id'];
                $_SESSION["blog_user_login"] = 1;
            }

	}
      /*------------------------------------- Add Settings -------------------------------------*/
      if(isset($_POST["addsettingdetails"]) && isset($_POST["addsettingdetails"]) == "addsetting")
      {
       define ("MAX_SIZE","1024");
         $p_setting_details = array();

         $p_setting_details['user_id'] = $_SESSION["blog_reg_p_id"];
         $p_setting_details['trailer_of_the_day'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['trailer_of_the_day'])));

      if($_POST['setting_id']=="")
       $p_setting_details['created_on'] = date("Y-m-d");
      $p_setting_details['updated_on'] = date("Y-m-d");
       $p_files_details = array();


       $p_files_details['sidebar_adsense'] = $_FILES['sidebar_adsense'];
         $p_files_details['widget_adsense'] = $_FILES['widget_adsense'];
         $p_files_details['opening_adsense'] = $_FILES['opening_adsense'];
         $p_files_details['top_header_adsense'] = $_FILES['top_header_adsense'];
         $p_files_details['logoimg'] = $_FILES['logoimg'];
         if(filesize($_FILES['logoimg']['tmp_name']) > MAX_SIZE*1024){
             echo "1m";
         }else{
           $setting = $obj->insertSettingDetails($p_setting_details,$p_files_details,$_POST['setting_id']);
         }
         echo $setting;
      }
      
      
      
            	/*------------------------------------- Add Team -------------------------------------*/
       if(isset($_POST["addteamdetails"]) && isset($_POST["addteamdetails"]) == "addteam")
    {
      define ("MAX_SIZE","1024");
        $p_gallery_details = array();

        $p_gallery_details['user_id'] = $_SESSION["blog_reg_p_id"];
         $p_gallery_details['team_id'] = $_SESSION["10"];
        $p_gallery_details['teamname'] = $_POST['teamname'];
        $p_gallery_details['teamdesc'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['teamdesc'])));
               
        if($_POST['team_id']=="")
          $p_gallery_details['team_created_on'] = date("Y-m-d H:i:s");
        $p_gallery_details['team_updated_on'] = date("Y-m-d H:i:s");
        $p_gallery_details['team_isactive'] = $_POST["team_isactive"];
        $p_files_details = array();

        $p_files_details['teamimg'] = $_FILES['teamimg'];
        if(filesize($_FILES['teamimg']['tmp_name']) > MAX_SIZE*1024){
            echo "1m";
        }else{
          $blog = $obj->insertTeamDetails($p_gallery_details,$p_files_details,$_POST['team_id']);
        }
    }




      	/*------------------------------------- Add Gallery -------------------------------------*/
       if(isset($_POST["addgallerydetails"]) && isset($_POST["addgallerydetails"]) == "addgallery")
    {
      define ("MAX_SIZE","1024");
        $p_gallery_details = array();

        $p_gallery_details['user_id'] = $_SESSION["blog_reg_p_id"];
         $p_gallery_details['gallery_id'] = $_SESSION["10"];
        $p_gallery_details['gallerytitle'] = $_POST['gallerytitle'];
        $p_gallery_details['galleryseotitle'] = seourl($_POST['gallerytitle']);
        $p_gallery_details['gallerydesc'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['gallerydesc'])));
               
        if($_POST['gallery_id']=="")
          $p_gallery_details['gallery_created_on'] = date("Y-m-d H:i:s");
        $p_gallery_details['gallery_updated_on'] = date("Y-m-d H:i:s");
        $p_gallery_details['gallery_isactive'] = $_POST["gallery_isactive"];
        $p_files_details = array();

        $p_files_details['galleryimg'] = $_FILES['galleryimg'];
        if(filesize($_FILES['galleryimg']['tmp_name']) > MAX_SIZE*1024){
            echo "1m";
        }else{
          $blog = $obj->insertGalleryDetails($p_gallery_details,$p_files_details,$_POST['gallery_id']);
        }
    }



	/*------------------------------------- Add Blogs -------------------------------------*/
  if(isset($_POST["addblogdetails"]) && isset($_POST["addblogdetails"]) == "addblog")
    {
      define ("MAX_SIZE","1024");
        $p_blog_details = array();

        $p_blog_details['user_id'] = $_SESSION["blog_reg_p_id"];
        $p_blog_details['blogtitle'] = $_POST['blogtitle'];
        $p_blog_details['blogseotitle'] = seourl($_POST['blogtitle']);
        $p_blog_details['blogdesc'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['blogdesc'])));
               
        if($_POST['blog_id']=="")
          $p_blog_details['blog_created_on'] = date("Y-m-d H:i:s");
        $p_blog_details['blog_updated_on'] = date("Y-m-d H:i:s");
        $p_blog_details['blog_isactive'] = $_POST["blog_isactive"];
        $p_files_details = array();

        $p_files_details['blogimg'] = $_FILES['blogimg'];
        if(filesize($_FILES['blogimg']['tmp_name']) > MAX_SIZE*1024){
            echo "1m";
        }else{
          $blog = $obj->insertBlogDetails($p_blog_details,$p_files_details,$_POST['blog_id']);
        }
    }
     /*------------------------------------- Add Contents -------------------------------------*/
  if(isset($_POST["addcontentdetails"]) && isset($_POST["addcontentdetails"]) == "addcontent")
    {
      define ("MAX_SIZE","1024");
        $p_content_details = array();

        $p_content_details['user_id'] = $_SESSION["blog_reg_p_id"];
        $p_content_details['contenttitle'] = $_POST['contenttitle'];
        $p_content_details['contentseotitle'] = seourl($_POST['contenttitle']);
        $p_content_details['contentdesc'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['contentdesc'])));

    if($_POST['content_id']=="")
      $p_content_details['content_created_on'] = date("Y-m-d");
    $p_content_details['content_updated_on'] = date("Y-m-d");
    $p_content_details['content_isactive'] = $_POST["content_isactive"];
      $p_files_details = array();

        $p_files_details['contentimg'] = $_FILES['contentimg'];
        if(filesize($_FILES['contentimg']['tmp_name']) > MAX_SIZE*1024){
            echo "1m";
        }else{
          $content = $obj->insertContentDetails($p_content_details,$p_files_details,$_POST['content_id']);
        }
    }

	/*------------------------------------- Add Admin Users -------------------------------------*/
	 if(isset($_POST["adduserdetails"]) && isset($_POST["adduserdetails"]) == "adduser")
    {

        $p_basic_details = array();

        $p_basic_details['reg_role'] = $_POST['u_role'];
        $p_basic_details['reg_fname'] = $_POST['u_firstname'];
        $p_basic_details['reg_lname'] = $_POST['u_lastname'];
        $p_basic_details['reg_pswd'] = sha1($_POST['u_pswd']);
        $p_basic_details['reg_s_pswd'] = $_POST['u_pswd'];
        $p_basic_details['reg_mail'] = $_POST['u_email'];
        $p_basic_details['reg_status'] = $_POST['u_isactive'];


        $basic = $obj->insertBasicDetails($p_basic_details,$_POST['u_id']);

    }
	/* ---------------------------------- Change Password---- Arpan Code ------------------*/
	if(isset($_POST['mhidcheckpass']) && $_POST['mhidcheckpass'] == "mhidcheckpass")
	{
		//echo "sad";
		$p_newpass = $_POST['pass_newpass'];
		$p_confpass = $_POST['pass_confnewpass'];
		if($_SESSION["blog_user_login"]==2)
			$p_passid = $_SESSION['movie_user_reg_p_id'];

		$res = $obj->mpassChange($p_newpass,$p_confpass,$p_passid);
		echo $res;
	}
	if(isset($_POST['hidcheckpass']) && $_POST['hidcheckpass'] == "hidcheckpass")
	{
		//echo "sad";
		$p_oldpass = $_POST['pass_crpassword'];
		$p_newpass = $_POST['pass_newpass'];
		$p_confpass = $_POST['pass_confnewpass'];
		if($_SESSION["blog_user_login"]==1)
			$p_passid = $_SESSION['blog_reg_p_id'];
		if($_SESSION["blog_user_login"]==3)
			$p_passid = $_SESSION['movie_sec_reg_p_id'];
		//echo $p_passid;

		$res = $obj->passChange($p_oldpass,$p_newpass,$p_confpass,$p_passid);
		echo $res;
	}
if(isset($_POST['contact_name']) && $_POST['contact_name']!="")
{
  $username = $_POST["contact_name"];
  $to = "info@pestdialindia.com";
  $from = $_POST["contact_email"];
  $phone = $_POST["contact_phone"];
  $city = $_POST["contact_city"];
  $msg = $_POST["contact_message"];

  $subject = "[Pest Dial India] User Contact Details";

  $headers  = 'MIME-Version: 1.0' . "\r\n";
  $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

  $headers .= 'From: '.$from . "\r\n";

  $message = "<html>
                <body>
                  <table cellpadding='0' cellspacing='0' border='0'>
                    <tbody>
                      <tr>
                          <td>
                            <div>
                              <p>User Information:</p>
                              <table  style='border-collapse: collapse; table-layout: fixed' width='90%' border='1' cellpadding='2'>
                                  <tbody>
                                    <tr><td>Name :</td> <td>".$username."</td> </tr>
                                    <tr><td>Email :</td><td><a href='mailto:".$from."' target='_blank'>".$from."</a></td> </tr>
                                    <tr><td>Contact Number :</td> <td>".$phone."</td> </tr>
                                    <tr><td>City :</td> <td>".$city."</td> </tr>
                                    <tr><td>Message :</td><td>".$msg."</td> </tr>
                                  </tbody>
                                </table>
                              </div>
                          </td>
                      </tr>
                  </tbody>
              </table>
          </body>
      </html>";
      if(@mail($to, $subject, $message, $headers)){
        echo "1";
        $to = $from;
        $from = "info@pestdialindia.com";
        $subject = "[Pest Dial India] Thanks for contacting us! ";

        $headers  = 'MIME-Version: 1.0' . "\r\n";
        $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

        $headers .= 'From: '.$from . "\r\n";

        $message = "<html>
          <body>
              <p>Dear ".$username."</P>
              <p>Thank you for contacting us!</p>
              <table cellpadding='0' cellspacing='0' border='0'>
                <tbody>
                  <tr>
                    <td>
                      <div>
                        <p>Your Enquiry Information:</p>
                        <table style='border-collapse: collapse; table-layout: fixed' width='90%' border='1' cellpadding='2'>
                            <tbody>
                              <tr><td>Name :</td> <td>".$username."</td> </tr>
                              <tr><td>Email :</td><td><a href='mailto:".$to."' target='_blank'>".$to."</a></td> </tr>
                              <tr><td>Contact Number :</td> <td>".$phone."</td> </tr>
                              <tr><td>City :</td> <td>".$city."</td> </tr>
                              <tr><td>Message :</td><td>".$msg."</td> </tr>
                            </tbody>
                          </table>
                          <p>Thank you for contacting us. We will respond as soon as possible.</p>
                          <p>Thank You!<br> Pest Dial India<br> --<br>
                          ***** This is system generated Email. (<a href='http://pestdialindia.com' target='_blank'>info@pestdialindia.com</a>) *****</p>
                        </div>
                      </td>
                    </tr>
                </tbody>
            </table>
        </body>
    </html>";
    @mail($to, $subject, $message, $headers);
  }else{echo "0";}
  die;
}
/*------------------------------------- Add Services -------------------------------------*/
  if(isset($_POST["addservicedetails"]) && isset($_POST["addservicedetails"]) == "addservice")
    {
      define ("MAX_SIZE","1024");
        $p_service_details = array();
        
        $p_service_details['servicetitle'] = $_POST['servicetitle'];
        $p_service_details['serviceseotitle'] = seourl($_POST['servicetitle']);
        $p_service_details['servicedesc'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['servicedesc'])));
        $p_service_details['advantages_list'] = array_filter($_POST['advantages_list']);
        $p_service_details['advantages_list'] = !empty($p_service_details['advantages_list']) ? json_encode($p_service_details['advantages_list']):null;

        $p_service_details['validity_list'] = array_filter($_POST['validity_list']);
        $p_service_details['validity_list'] = !empty($p_service_details['validity_list']) ? json_encode($p_service_details['validity_list']):null;

        $p_service_details['practices_list'] = array_filter($_POST['practices_list']);
        $p_service_details['practices_list'] = !empty($p_service_details['practices_list']) ? json_encode($p_service_details['practices_list']):null;

        $p_service_details['treatment_techniques_list'] = array_filter($_POST['treatment_techniques_list']);
        $p_service_details['treatment_techniques_list'] = !empty($p_service_details['treatment_techniques_list']) ? json_encode($p_service_details['treatment_techniques_list']):null;

        $p_service_details['service_time'] = mysqli_real_escape_string($connection,stripslashes(trim($_POST['service_time'])));

        $service_prices = $_POST['service_prices'];
        $service_house_types = array_unique($service_prices['house_type']);
        $service_prices['house_type'] = $service_house_types;
        $p_service_details['service_prices'] = json_encode(array_filter($service_prices));

      
        if($_POST['service_id']==""){
          $p_service_details['service_created_on'] = date("Y-m-d H:i:s");
          $p_service_details['service_created_by'] = !empty($_SESSION['servicesrisai_reg_p_id']) ? $_SESSION['servicesrisai_reg_p_id'] : 0;
        }

        $p_room_details['service_modified_by'] = $_SESSION['servicesrisai_reg_p_id'];

        $p_service_details['service_updated_on'] = date("Y-m-d");
        $p_service_details['service_isactive'] = $_POST["service_isactive"];
        $p_files_details = array();

        $p_files_details['serviceimg'] = $_FILES['serviceimg'];
        $p_files_details['service_banner_img'] = $_FILES['service_banner_img'];
        
        if(filesize($_FILES['serviceimg']['tmp_name']) > MAX_SIZE*1024){
            echo "1m";
        }if(filesize($_FILES['service_banner_img']['tmp_name']) > MAX_SIZE*1024){
            echo "1m";
        }else{
          $service = $obj->insertServiceRowDetails($p_service_details,$p_files_details,$_POST['service_id']);
        }
        print_r($service);
    }

?>
