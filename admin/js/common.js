	var reglandno = /^[0-9,]{6,50}$/;
    var regemail = /^[a-zA-Z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$/;
    var regphn = /\(?([0-9]{3})\)?([ .-]?)([0-9]{3})\2([0-9]{4})/;
    var regfee = /^[0-9]{2,18}$/;
    var regurl = /^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/;
    var regmci = /^[0-9]{2,18}$/;
    var regnname = /^[a-z0-9_-]{3,70}$/;
    var regpaswd = /^[a-zA-Z0-9!@#$%^&*]{6,16}$/;
	/*-------------------------------------Admin Login Settings-------------------------------------*/
    $(document).on('submit','#hm-login-account',function(){
      if($('#username').val() == ""){
        $('#username').focus().attr('required','required');
        return false;
      }else if($('#lg-paswd').val() == ""){
        $('#lg-paswd').focus().attr('required','required');
        return false;
      }
      	$.ajax({
	        type: "POST",
	        url: "../submit-forms.php",
	        data: $('#hm-login-account').serializeArray(),
	        beforeSend:function(){
	          $('#hm-login-account .btn').button('loading');
	        },
	        success: function(data)
	        {
                //alert(data);
                if(data == 1){
                   success_msg_display('Hey! Login Successfully.. Have a nice day :)');
                    console.log("loggedin", "vhvhjv");
                   setTimeout(function () { $('#hm-login-account .btn').button('complete'); $(location).attr('href','home.php'); },2000);
                 }else if(data == "error"){
                  $('#hm-login-account .btn').button('reset');
                  error_msg_display('Entered Details Not valid Please check once & try again.');
                  return false;
                }
                else if(data == 0){
                    error_msg_display('Sorry.... You Suspended from this site');
                   setTimeout(function () { $('#hm-login-account .btn').button('complete'); $(location).attr('href','../index.php'); },2000);
                 }
          	}
    	});
      	return false;
    });
    
    
    /* ----------------------------------- Start Adding Team form ----------------------------------------*/

	$(document).on('submit','form#addsliderform',function(e){
	   e.preventDefault();
	   var formData = new FormData($(this)[0]);
		if($('#slidertitle').val() == ""){
	     	$("#slidertitle").focus().attr('required','required');
	     	error_msg_display('Please Enter the slider Title!');
	     	return false;
	   	}else {
       		$.ajax({
               	type: "POST",
               	url: "../submit-forms.php",
               	data: formData,
               	async: false,
               	cache: false,
               	contentType: false,
               	processData: false,
               	beforeSend:function(){
                 //$('#adduserform .formbtn').button('loading');
               	},
           		success: function(data){
			       	//alert(data);
			       	if(data == "1m"){
	                   	error_msg_display('Slider image Size Exceeds the limit');
	                   	$('#sliderimg').focus().attr('required','required');
	                   	return false;
                 	}else if(data != 'error'){
                 	    console.log("1213");
	                   	if($('#slider_id ').val() == ""){
	                    	document.getElementById('addsliderform').reset();
	                    		$('#addsliderform .formbtn').button('reset');
	                     	success_msg_display('Added Successfully :)');
	                     	$('#slidertitle').focus(); 
	                     	setTimeout(function (){
	                       		$(location).attr('href','view-slider.php');
	                     	},2000);
	                   }else{
	                     	success_msg_display('Updated Successfully :)');
	                     	document.getElementById('addsliderform').reset();
	                     		$('#addsliderform .formbtn').button('reset');
	                     	setTimeout(function (){
	                      		$(location).attr('href','view-slider.php');
	                     	},2000);
	                   	}
	                    $('#addsliderform .formbtn').button('complete');
	                    setTimeout(function (){
	                       	$('#addsliderform .formbtn').button('complete');
	                       	//$(location).attr('href','index.php');
	                     },2000);
	                   }else if(data == 'error'){
	                    	$('#addsliderform .formbtn').button('reset');
	                     	error_msg_display('Something Went Wrong Try once again :)');
	                     	return false;
	                   }
	               	}
	           	});
	        }
	        return false;
		});
		
		
    
    
     /* ----------------------------------- Start Adding Team form ----------------------------------------*/

	$(document).on('submit','form#addteamform',function(e){
	   e.preventDefault();
	   var formData = new FormData($(this)[0]);
		if($('#teamname').val() == ""){
	     	$("#teamname").focus().attr('required','required');
	     	error_msg_display('Please Enter the Team Name!');
	     	return false;
	   	}else {
       		$.ajax({
               	type: "POST",
               	url: "../submit-forms.php",
               	data: formData,
               	async: false,
               	cache: false,
               	contentType: false,
               	processData: false,
               	beforeSend:function(){
                 //$('#adduserform .formbtn').button('loading');
               	},
           		success: function(data){
			       	//alert(data);
			       	if(data == "1m"){
	                   	error_msg_display('Team image Size Exceeds the limit');
	                   	$('#teamimg').focus().attr('required','required');
	                   	return false;
                 	}else if(data != 'error'){
                 	    console.log("1213");
	                   	if($('#team_id').val() == ""){
	                    	document.getElementById('addteamform').reset();
	                     	success_msg_display('Added Successfully :)');
	                     	$('#teamname').focus(); $('#teamdesc').val('');
	                     	setTimeout(function (){
	                       		$(location).attr('href','view-team.php');
	                     	},2000);
	                   }else{
	                     	success_msg_display('Updated Successfully :)');
	                     	setTimeout(function (){
	                      		$(location).attr('href','view-team.php');
	                     	},2000);
	                   	}
	                    $('#addteamform .formbtn').button('complete');
	                    setTimeout(function (){
	                       	$('#addteamform .formbtn').button('complete');
	                       	//$(location).attr('href','index.php');
	                     },2000);
	                   }else if(data == 'error'){
	                    	$('#addteamform .formbtn').button('reset');
	                     	error_msg_display('Something Went Wrong Try once again :)');
	                     	return false;
	                   }
	               	}
	           	});
	        }
	        return false;
		});
		
    
	  /* ----------------------------------- Start Adding Gallery form ----------------------------------------*/

	$(document).on('submit','form#addgalleryform',function(e){
	   e.preventDefault();
	   var formData = new FormData($(this)[0]);
		if($('#gallerytitle').val() == ""){
	     	$("#gallerytitle").focus().attr('required','required');
	     	error_msg_display('Please Enter the Gallery Title!');
	     	return false;
	   	}else {
       		$.ajax({
               	type: "POST",
               	url: "../submit-forms.php",
               	data: formData,
               	async: false,
               	cache: false,
               	contentType: false,
               	processData: false,
               	beforeSend:function(){
                 //$('#adduserform .formbtn').button('loading');
               	},
           		success: function(data){
			       	//alert(data);
			       	if(data == "1m"){
	                   	error_msg_display('Gallery image Size Exceeds the limit');
	                   	$('#galleryimg').focus().attr('required','required');
	                   	return false;
                 	}else if(data != 'error'){
                 	    console.log("1213");
	                   	if($('#gallery_id').val() == ""){
	                    	document.getElementById('addgalleryform').reset();
	                     	success_msg_display('Added Successfully :)');
	                     	$('#gallerytitle').focus(); $('#gallerydesc').val('');
	                     	setTimeout(function (){
	                       		$(location).attr('href','view-gallery.php');
	                     	},2000);
	                   }else{
	                     	success_msg_display('Updated Successfully :)');
	                     	setTimeout(function (){
	                      		$(location).attr('href','view-gallery.php');
	                     	},2000);
	                   	}
	                    $('#addgalleryform .formbtn').button('complete');
	                    setTimeout(function (){
	                       	$('#addgalleryform .formbtn').button('complete');
	                       	//$(location).attr('href','index.php');
	                     },2000);
	                   }else if(data == 'error'){
	                    	$('#addgalleryform .formbtn').button('reset');
	                     	error_msg_display('Something Went Wrong Try once again :)');
	                     	return false;
	                   }
	               	}
	           	});
	        }
	        return false;
		});
    
    /* ----------------------------------- Start Adding webservice form ----------------------------------------*/

	$(document).on('submit','form#addwebserviceform',function(e){
	   e.preventDefault();
	   
	    // Strip HTML tags from description
	   var desc = $('#servicedesc').val();
	   var cleanDesc = desc.replace(/<[^>]*>/g, '');
	   $('#servicedesc').val(cleanDesc);
	   
	   
	   var formData = new FormData($(this)[0]);
		if($('#servicetitle').val() == ""){
	     	$("#servicetitle").focus().attr('required','required');
	     	error_msg_display('Please Enter the Service Title!');
	     	return false;
	   	}else {
       		$.ajax({
               	type: "POST",
               	url: "../submit-forms.php",
               	data: formData,
               	async: false,
               	cache: false,
               	contentType: false,
               	processData: false,
               	beforeSend:function(){
                 //$('#adduserform .formbtn').button('loading');
               	},
           		success: function(data){
			       	//alert(data);
			       	if(data == "1m"){
	                   	error_msg_display('Service image Size Exceeds the limit');
	                   	$('#serviceimg').focus().attr('required','required');
	                   	return false;
                 	}else if(data != 'error'){
                 	    console.log("1213");
	                   	if($('#service_id').val() == ""){
	                    	document.getElementById('addwebserviceform').reset();
	                     	success_msg_display('Added Successfully :)');
	                     	$('#servicetitle').focus(); $('#servicedesc').val('');
	                     	setTimeout(function (){
	                       		$(location).attr('href','view-services.php');
	                     	},2000);
	                   }else{
	                     	success_msg_display('Updated Successfully :)');
	                     	setTimeout(function (){
	                      		$(location).attr('href','view-services.php');
	                     	},2000);
	                   	}
	                    $('#addwebserviceform .formbtn').button('complete');
	                    setTimeout(function (){
	                       	$('#addwebserviceform .formbtn').button('complete');
	                       	//$(location).attr('href','index.php');
	                     },2000);
	                   }else if(data == 'error'){
	                    	$('#addwebserviceform .formbtn').button('reset');
	                     	error_msg_display('Something Went Wrong Try once again :)');
	                     	return false;
	                   }
	               	}
	           	});
	        }
	        return false;
		});

    /* ----------------------------------- Start Adding Blogs ----------------------------------------*/

	$(document).on('submit','form#addblogform',function(e){
	   e.preventDefault();
	   var formData = new FormData($(this)[0]);
		if($('#servicetitle').val() == ""){
	     	$("#servicetitle").focus().attr('required','required');
	     	error_msg_display('Please Enter the Blog Title!');
	     	return false;
	   	}else {
       		$.ajax({
               	type: "POST",
               	url: "../submit-forms.php",
               	data: formData,
               	async: false,
               	cache: false,
               	contentType: false,
               	processData: false,
               	beforeSend:function(){
                 //$('#adduserform .formbtn').button('loading');
               	},
           		success: function(data){
			       	//alert(data);
			       	if(data == "1m"){
	                   	error_msg_display('Blog image Size Exceeds the limit');
	                   	$('#blogimg').focus().attr('required','required');
	                   	return false;
                 	}else if(data != 'error'){
	                   	if($('#blog_id').val() == ""){
	                    	document.getElementById('addblogform').reset();
	                     	success_msg_display('Added Successfully :)');
	                     	$('#blogtitle').focus(); $('#blogdesc').val('');
	                     	setTimeout(function (){
	                       		$(location).attr('href','viewblogs.php');
	                     	},2000);
	                   }else{
	                     	success_msg_display('Updated Successfully :)');
	                     	setTimeout(function (){
	                      		$(location).attr('href','viewblogs.php');
	                     	},2000);
	                   	}
	                    $('#addblogform .formbtn').button('complete');
	                    setTimeout(function (){
	                       	$('#addblogform .formbtn').button('complete');
	                       	//$(location).attr('href','index.php');
	                     },2000);
	                   }else if(data == 'error'){
	                    	$('#addblogform .formbtn').button('reset');
	                     	error_msg_display('Something Went Wrong Try once again :)');
	                     	return false;
	                   }
	               	}
	           	});
	        }
	        return false;
		});
    /* ----------------------------------- Start Adding Contents ----------------------------------------*/

$(document).on('submit','form#addcontentform',function(e){
  	e.preventDefault();
    var formData = new FormData($(this)[0]);
  	if($('#contenttitle').val() == ""){
    	$("#contenttitle").focus().attr('required','required');
    	error_msg_display('Please Enter the Content Title!');
    	return false;
  	}else {
          	$.ajax({
                type: "POST",
                url: "../submit-forms.php",
                data: formData,
                async: false,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend:function(){
                    //$('#adduserform .formbtn').button('loading');
                },
                success: function(data){
          			//alert(data);
          			if(data == "1m"){
                      	error_msg_display('Content image Size Exceeds the limit');
                      	$('#contentimg').focus().attr('required','required');
                      	return false;
                    }else  if(data != 'error'){
                      	if($('#content_id').val() == ""){
                        document.getElementById('addcontentform').reset();
                        success_msg_display('Added Successfully :)');
                        $('#contenttitle').focus(); $('#contentdesc').val('');
                        setTimeout(function (){
                          $(location).attr('href','viewcontents.php');
                        },2000);
                    }else{
                        success_msg_display('Updated Successfully :)');
                        setTimeout(function (){
                          $(location).attr('href','viewcontents.php');
                        },2000);
                    }
                    $('#addcontentform .formbtn').button('complete');
                    setTimeout(function (){
                      $('#addcontentform .formbtn').button('complete');
                      //$(location).attr('href','index.php');
                    },2000);
                }else if(data == 'error'){
                        $('#addcontentform .formbtn').button('reset');
                        error_msg_display('Something Went Wrong Try once again :)');
                        return false;
                }
            }
        });
    }
    return false;
});
	 /* ----------------------------------- Start Adding Setting ----------------------------------------*/
	 $(document).on('submit','form#addsettingform',function(e){
	   e.preventDefault();
	   var formData = new FormData($(this)[0]);
	   $.ajax({
	       type: "POST",
	       url: "../submit-forms.php",
	       data: formData,
	       async: false,
	       cache: false,
	       contentType: false,
	       processData: false,
	       beforeSend:function(){
	         //$('#adduserform .formbtn').button('loading');
	       },
	       success: function(data)
	               {
	       //alert(data);
				 //console.log(data);
	       if(data == "1m"){
	         error_msg_display('Setting image Size Exceeds the limit');
	         $('#logoimg').focus().attr('required','required');
	         return false;
	       }else  if(data != 'error'){
	         if($('#setting_id').val() == ""){
	           document.getElementById('addsettingform').reset();
	           success_msg_display('Added Successfully :)');
	           $('#settingtitle').focus(); $('#settingdesc').val('');
	           setTimeout(function ()
	           {
	            // $(location).attr('href','');
	           },2000);
	         }else{
	           success_msg_display('Updated Successfully :)');
	           setTimeout(function ()
	           {
	            // $(location).attr('href','');
	           },2000);

	         }
	           $('#addsettingform .formbtn').button('complete');
	           setTimeout(function ()
	           {
	             $('#addsettingform .formbtn').button('complete');
	             //$(location).attr('href','index.php');
	           },2000);
	         }
	         else if(data == 'error'){
	           $('#addsettingform .formbtn').button('reset');
	           error_msg_display('Something Went Wrong Try once again :)');
	           return false;
	         }
	     }
	 });
	         return false;
	 });
	  /* ----------------------------------- Start Adding user ----------------------------------------*/

    $(document).on('submit','form#adduserform',function(){

      var formData = new FormData($(this)[0]);


      if($('#u_role').val() == "0")
      {
        $('#u_role').focus().attr('required','required');
        error_msg_display('Please Select Role of the Employee!');
        return false;
      }
      else if($('#u_firstname').val() == "")
      {
        $('#u_firstname').focus().attr('required','required');
        error_msg_display('Please Enter First Name of the Employee!');
        return false;
      }
      else if($('#u_lastname').val() == "")
      {
        $('#u_lastname').focus().attr('required','required');
        error_msg_display('Please Enter Last Name of the Employee!');
        return false;
      }
      else if($('#u_email').val() == "" || !regemail.test($('#u_email').val()))
      {
        $('#u_email').focus().attr('required','required');
        error_msg_display('Please Enter Valid Email :) Dude!');
        return false;
      }
      else {
              $.ajax({
                  type: "POST",
                  url: "../submit-forms.php",
                  data: formData,
                  async: false,
                  cache: false,
                  contentType: false,
                  processData: false,
                  beforeSend:function(){
                    //$('#adduserform .formbtn').button('loading');
                  },
                  success: function(data)
                  {
                   // alert(data);
                    if(data != 'error'){

                      if($('#u_id').val() == ""){
                        document.getElementById('adduserform').reset();
                        success_msg_display('Added Successfully :)');
                        $('#u_role').focus();
                      }else{
                        success_msg_display('Updated Successfully :)');
                      }

                        $('#adduserform .formbtn').button('complete');
                        setTimeout(function ()
                        {
                          $('#adduserform .formbtn').button('complete');
                          //$(location).attr('href','index.php');
                        },2000);
                      }
                      else if(data == 'error'){
                        $('#adduserform .formbtn').button('reset');
                        error_msg_display('Something Went Wrong Try once again :)');
                        return false;
                      }
                  }
              });
            }
            return false;

  });
    /* ----------------------------------- End Adding user ----------------------------------------*/
	/* ----------------------------------- Start Change Password ----------------------------------------*/
	$(document).on("submit","#m-changepasswordform", function(e){
		e.preventDefault();
		if($('#pass_newpass').val() == '')
		{
			$('#pass_newpass').focus();
			return false;
		}else if($('#pass_confnewpass').val() == '')
		{
			$('#pass_confnewpass').focus();
			return false;
		}
		else{
			var new_pass = $('#pass_newpass').val();
			var con_newpass = $('#pass_confnewpass').val();
			if(new_pass == con_newpass)
			{
				$.ajax({
					type: "POST",
					url: "../submit-forms.php",
					data: $('#m-changepasswordform').serializeArray(),
					success: function(data)
					{
						//alert(data);
					  if(data == 1){
						success_msg_display('Successfully Updated :)');
						document.getElementById("m-changepasswordform").reset();
						setTimeout(function () { $(location).attr('href','user-logout.php');  },2000);

					  }
					}
				});
				return false;
			}else{
				//alert(session_id);
				$('#pass_newpass').focus();
				return false;
			}
		}
	});
	$(document).on("submit","#changepasswordform", function(e){
		e.preventDefault();
		if($('#pass_crpassword').val() == '')
		{
			$('#pass_crpassword').focus();
			return false;
		}else if($('#pass_newpass').val() == '')
		{
			$('#pass_newpass').focus();
			return false;
		}else if($('#pass_confnewpass').val() == '')
		{
			$('#pass_confnewpass').focus();
			return false;
		}else{
			var new_pass = $('#pass_newpass').val();
			var con_newpass = $('#pass_confnewpass').val();
			if(new_pass == con_newpass)
			{
				$.ajax({
					type: "POST",
					url: "../submit-forms.php",
					data: $('#changepasswordform').serializeArray(),
					success: function(data)
					{
						alert(data);
					  if(data == 1){
						success_msg_display('Successfully Updated :)');
						document.getElementById("changepasswordform").reset();
						setTimeout(function () { $(location).attr('href','logout.php');  },2000);

					  }else{
						error_msg_display('Incorrect Current Password');
						$('#pass_crpassword').focus();
					  }
					}
				});
			   return false;
			} else{
				//alert(session_id);
				$('#pass_newpass').focus();
				return false;
			}
		}
	});
	/* ----------------------------------- End Change Password ----------------------------------------*/
$(document).on('submit','form#addcontact',function(e){
   e.preventDefault();
   var url = "submit-forms.php";
   var formData = new FormData($(this)[0]);
	if($('#contact_name').val() == ""){
     $("#contact_name").focus().attr('required','required');
     error_msg_display('Please Enter the Name!');
     return false;
   }else if($('#contact_phone').val() == "" || !regphn.test($('#contact_phone').val())){
     $("#contact_phone").focus().attr('required','required');
     error_msg_display("Please Enter valid Contact Number!");
     return false;
   }else if($('#contact_email').val() == "" || !regemail.test($('#contact_email').val())){
     $("#contact_email").focus().attr('required','required');
     error_msg_display("Please Enter valid Email ID!");
     return false;
   }else if($('#contact_location').val() == ""){
     $("#contact_location").focus().attr('required','required');
     error_msg_display("Please Enter the Location!");
     return false;
   }else if($('#contact_message').val() == ""){
     $("#contact_message").focus().attr('required','required');
     error_msg_display("Please Enter the Message!");
     return false;
   }else {
   $.ajax({
       type: "POST",
       url: url,
       data: formData,
       async: false,
       cache: false,
       contentType: false,
       processData: false,
       beforeSend:function(){
         //$('#adduserform .formbtn').button('loading');
       },
       success: function(data){
	       	//alert(data);
	       	if(data != 'error'){
	       		document.getElementById('addcontact').reset();
	       		success_msg_display('Thanks for Contacting Us :)');
	       	}else if(data == 'error'){
            	$('#addcontact .formbtn').button('reset');
             	error_msg_display('Something Went Wrong Try once again :)');
             	return false;
           }
       	}
	});
 	}
 	return false;
});

$(document).on('submit','form#addregister',function(e){
   e.preventDefault();
   var url = "submit-forms.php";
   var formData = new FormData($(this)[0]);
	if($('#service').val() == ""){
     $("#service").focus().attr('required','required');
     error_msg_display('Please select service!');
     return false;
   }else if($('#service_type').val() == ""){
     $("#service_type").focus().attr('required','required');
     error_msg_display('Please select service type!');
     return false;
   }else if($('#house_type').val() == ""){
     $("#house_type").focus().attr('required','required');
     error_msg_display('Please select house type!');
     return false;
   }else if($('#register_name').val() == ""){
     $("#register_name").focus().attr('required','required');
     error_msg_display('Please Enter the Name!');
     return false;
   }else if($('#register_phone').val() == "" || !regphn.test($('#register_phone').val())){
     $("#register_phone").focus().attr('required','required');
     error_msg_display("Please Enter valid Contact Number!");
     return false;
   }else if($('#register_email').val() == "" || !regemail.test($('#register_email').val())){
     $("#register_email").focus().attr('required','required');
     error_msg_display("Please Enter valid Email ID!");
     return false;
   }else if($('#register_location').val() == ""){
     $("#register_location").focus().attr('required','required');
     error_msg_display("Please Enter the Location!");
     return false;
   }else if($('#register_message').val() == ""){
     $("#register_message").focus().attr('required','required');
     error_msg_display("Please Enter the Message!");
     return false;
   }else {
   $.ajax({
       type: "POST",
       url: url,
       data: formData,
       async: false,
       cache: false,
       contentType: false,
       processData: false,
       beforeSend:function(){
         //$('#adduserform .formbtn').button('loading');
       },
       success: function(data){
	       	//alert(data);
	       	$(".alert").hide();
	       	if(data != 'error'){
	       		document.getElementById('addregister').reset();
	       		success_msg_display('Thanks for registering :)');
	       	}else if(data == 'error'){
            	$('#addregister .formbtn').button('reset');
             	error_msg_display('Something Went Wrong Try once again :)');
             	return false;
           }
       	}
	});
 	}
 	return false;
});
	/** Remove Entry **/
	$(document).on('click','.removebox',function(){
		var target = $(this).attr('data-role'); var dataid = $(this).attr('data-id-delete');
		var check = confirm("Do you want to Delete your record");
		if(target=="Visitorsinfoview"){url="submit-forms.php";}else{url = "../submit-forms.php";}
			if(check == true){
		$.ajax({
				type: "POST",
				url: url,
				data: '&target='+target+'&dataid='+dataid+'&deletecode=suredelete',
				beforeSend:function(){
			  //alert('loading...')
			  //$('#addpropertyform .formbtn').button('loading');
			},
			success: function(data)
			{
				alert('Deleted Successfully');
				$('#row-'+target+'-'+dataid).hide();
				//setTimeout(function () { $(location).attr('href','viewproperties.php'); },2000);
			  }
			});
		}
      return false;

    });

    $(document).on('click','.proparea',function(){ 
      var target = $(this).attr('data-role'); var dataid = $(this).attr('data-id-delete');

      $.ajax({  
        type: "POST",  
        url: "../submit-forms.php",
        data: '&target='+target+'&dataid='+dataid+'&deleteimg=suredelete',  

    success: function(data)
    {                
        //alert(target+'_'+dataid);        
        //alert('Deleted Successfully');
        $('#'+target+'_'+dataid).remove();
        //setTimeout(function () { $(location).attr('href','viewproperties.php'); },2000); 
      }
    });
      return false;

    });

		 $(document).on('submit','form#addserviceform',function(e){
		   e.preventDefault();
		   var url = "../submit-forms.php";
		   var formData = new FormData($(this)[0]);
		   if($('#frontendregister').length > 0)
		   		var url = "submit-forms.php";

			if($('#servicetitle').val() == ""){
		     $("#servicetitle").focus().attr('required','required');
		     error_msg_display('Please Enter the Service Title!');
		     return false;
		   }else {
           $.ajax({
               type: "POST",
               url: url,
               data: formData,
               async: false,
               cache: false,
               contentType: false,
               processData: false,
               beforeSend:function(){
                 //$('#adduserform .formbtn').button('loading');
               },
               success: function(data){
			       	//alert(data);
			       if(data == "1m"){
	                   	error_msg_display('Service Featured image/Banner image Size Exceeds the limit');
	                   	$('#serviceimg').focus().attr('required','required');
	                   	return false;
                 	}else if(data == "dd"){
                      	error_msg_display('Email ID is already in use');
                      	$('#m_rol').focus().attr('required','required');
                      	return false;
                	}else if(data != 'error'){
		                   if($('#service_id').val() == ""){
		                     document.getElementById('addserviceform').reset();
		                     
		                     	success_msg_display('Added Successfully :)');
		                     	$('#servicetitle').focus(); $('#servicedesc').val('');
		                     	setTimeout(function ()
			                     {
			                     	$(location).attr('href','view-services.php');
			                       
			                     },2000);
		                     
		                   }else{
		                     	success_msg_display('Updated Successfully :)');
		                    	setTimeout(function (){
		                      		$(location).attr('href','view-services.php');
			                     },2000);			                 
		                   }
		                     $('#addserviceform .formbtn').button('complete');
		                     setTimeout(function ()
		                     {
		                       $('#addserviceform .formbtn').button('complete');
		                       //$(location).attr('href','index.php');
		                     },2000);
		                   }
		                   else if(data == 'error'){
		                     $('#addserviceform .formbtn').button('reset');
		                     error_msg_display('Something Went Wrong Try once again :)');
		                     return false;
		                   }
		               }
		           });
		         }
		         return false;
		});
	function error_msg_display(msg){
      $('.alert-danger > strong').html(msg);
      $('.alert-danger').slideUp(10000).show('slow');
    }
    function success_msg_display(msg){
      $('.alert-success > strong').html(msg);
      $('.alert-success').show('slow');
    }
	function front_error_msg_display(msg){
       $('.alert-danger > strong').html(msg);
       $('.alert-danger').slideUp().show('slow');
     }
     function front_success_msg_display(msg){
       $('.alert-success > strong').html(msg);
       $('.alert-success').show('slow');
     }
