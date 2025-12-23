$(document).ready(function(){
	/* CL Editor */
	$(".cleditor").cleditor({
		width: "auto",
		height: "350"
	});

	$('.datepicker').datepicker({autoclose: true,format: 'yyyy-mm-dd',});

	$('#dataTable').DataTable();

	$(".select_options,.movie_select_options").select2({
		placeholder: "Select a Type",
		minimumInputLength: 0,
		width: "100%"
	});
	$(".movie_select_options").on("change", function(e) {
        window.location.href = 'viewreviews.php?mid=' +  e.val;
    });
		$(".topic_select_options, .select_option").select2({
		  placeholder: "Select a Type",
		  minimumInputLength: 0,
		  width: "100%"
		});
		$(".topic_select_options").on("change", function(e) {
		      window.location.href = 'viewdiscussions.php?topic_id=' +  e.val;
		  });
});
$(document).on('click','button[data-more-button="more"]', function(){ 
  var $idval = $('div[class="add-'+$(this).attr('data-rel-string')+'"]:last').attr('id').split('-'); 
  var id = parseInt($idval[2])+1; var idinc = id+1;
  var $div = $('div[class="add-'+$(this).attr('data-rel-string')+'"]:last');  
  if($(this).attr('data-rel-string') == "propimg"){
    if(idinc <= $(this).attr('data-limit')){
    $div.after( $div.clone().attr('id',$(this).attr('data-rel-string')+'-box-'+id));
    }
  }else{
    $div.after( $div.clone().attr('id',$(this).attr('data-rel-string')+'-box-'+id));
  }
  if(id == 1){
  $('#'+$(this).attr('data-rel-string')+'-box-'+id).find('.remove-box').after('<i class="icon-remove pull-right margintten rb-clone"></i>');
  }
  $('#'+$(this).attr('data-rel-string')+'-box-'+id+' input').each(function(){
    var input = $(this);
    input.val('');
  });
  $('#'+$(this).attr('data-rel-string')+'-box-'+id+' textarea').each(function(){
    var input = $(this);
    input.val('');
  });
  if($(this).attr('data-rel-string') == "propimg" || $(this).attr('data-rel-string') == "servimg"){
    $('#'+$(this).attr('data-rel-string')+'-box-'+id+' input[type=radio]').each(function(){
      var input = $(this);
      input.val(idinc);
    });
    $('#'+$(this).attr('data-rel-string')+'-box-'+id+' input[type=file]').each(function(){
      var input = $(this);
      input.val('');
    });
    $('#'+$(this).attr('data-rel-string')+'-box-'+id).find('img').remove();
  }
});

$(document).on('click','button[data-more-button="prices_more"]', function(){ 
  var $idval = $('div[class="add-'+$(this).attr('data-rel-string')+'"]:last').attr('id').split('-'); 
  var id = parseInt($idval[2])+1; var idinc = id+1;
  var $div = $('div[class="add-'+$(this).attr('data-rel-string')+'"]:last');  
  if($(this).attr('data-rel-string') == "propimg"){
    if(idinc <= $(this).attr('data-limit')){
    $div.after( $div.clone().attr('id',$(this).attr('data-rel-string')+'-box-'+id));
    }
  }else{
    $div.after( $div.clone().attr('id',$(this).attr('data-rel-string')+'-box-'+id));
  }
  if(id == 1){
  $('#'+$(this).attr('data-rel-string')+'-box-'+id).find('.remove-box').after('<i class="icon-remove pull-right margintten rb-clone"></i>');
  }
  $('#'+$(this).attr('data-rel-string')+'-box-'+id+' input').each(function(){
    var input = $(this);
    input.val('');
  });
  $('#'+$(this).attr('data-rel-string')+'-box-'+id+' textarea').each(function(){
    var input = $(this);
    input.val('');
  });
  if($(this).attr('data-rel-string') == "propimg" || $(this).attr('data-rel-string') == "servimg"){
    $('#'+$(this).attr('data-rel-string')+'-box-'+id+' input[type=radio]').each(function(){
      var input = $(this);
      input.val(idinc);
    });
    $('#'+$(this).attr('data-rel-string')+'-box-'+id+' input[type=file]').each(function(){
      var input = $(this);
      input.val('');
    });
    $('#'+$(this).attr('data-rel-string')+'-box-'+id).find('img').remove();
  }
});
$(document).on('click','button[data-more-button="personal_interest_more"]', function(){ 
  var $idval = $('div[class="add-'+$(this).attr('data-rel-string')+'"]:last').attr('id').split('-'); 
  var id = parseInt($idval[2])+1; var idinc = id+1;
  var $div = $('div[class="add-'+$(this).attr('data-rel-string')+'"]:last');  
  if($(this).attr('data-rel-string') == "propimg"){
    if(idinc <= $(this).attr('data-limit')){
    $div.after( $div.clone().attr('id',$(this).attr('data-rel-string')+'-box-'+id));
    }
  }else{
    $div.after( $div.clone().attr('id',$(this).attr('data-rel-string')+'-box-'+id));
  }
  if(id == 1){
  $('#'+$(this).attr('data-rel-string')+'-box-'+id).find('.remove-box').after('<i class="icon-remove pull-right margintten rb-clone"></i>');
  }
  $('#'+$(this).attr('data-rel-string')+'-box-'+id+' input').each(function(){
    var input = $(this);
    input.val('');
  });
  $('#'+$(this).attr('data-rel-string')+'-box-'+id+' textarea').each(function(){
    var input = $(this);
    input.val('');
  });
  if($(this).attr('data-rel-string') == "propimg" || $(this).attr('data-rel-string') == "servimg"){
    $('#'+$(this).attr('data-rel-string')+'-box-'+id+' input[type=radio]').each(function(){
      var input = $(this);
      input.val(idinc);
    });
    $('#'+$(this).attr('data-rel-string')+'-box-'+id+' input[type=file]').each(function(){
      var input = $(this);
      input.val('');
    });
    $('#'+$(this).attr('data-rel-string')+'-box-'+id).find('img').remove();
  }
});