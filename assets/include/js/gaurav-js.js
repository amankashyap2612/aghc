
function update_token(result)
{
    csrf_token = result.error_token.cname;
    csrf_hash = result.error_token.cvalue;
}
$(document).ready(function(){
    
	$('.form-submit').submit(function(e){ 
        e.preventDefault();
        var frm = $(this);
		var form_btn = $(frm).find('button[type="submit"]');
		var form_result_div = '#form-result';
		$(form_result_div).remove();
		form_btn.before('<div id="form-result" class="alert alert-success" role="alert" style="display: none;"></div>');
		var csrf = frm.find('.csrf-token').val();
		var form_btn_old_msg = form_btn.html();
		form_btn.html(form_btn.prop('disabled', true).data("loading-text"));
		if(csrf && csrf.length > 5)
		{
			$.ajax({
				url: frm.attr('action'),
				data: new FormData(this),
				type: 'post',
				dataType: 'json',
				contentType: false,
				processData: false,
				cache: false,
				success: function(result)
				{
					update_token(result);
					$('input[name='+ csrf_token +']').attr('value',csrf_hash);
					if(result.success == true){
						form_btn.prop('disabled', false).html(form_btn_old_msg);
						if(result.rlink){
							window.location.href = result.rlink;
						}
						else if(result.alert){
							$(frm).find('.form-control').val('');
							frm.before(result.alert);
						}
						else if(result.alert1){
							if(result.null_fields!='no')
							{
								$(frm).find('.form-control').val('');
								
							}
							$(form_result_div).html(result.alert1).fadeIn('slow');
							setTimeout(function(){ $(form_result_div).fadeOut('slow') }, 6000);
						}else{
							location.reload();
						}
					}else{
						form_btn.prop('disabled', false).html(form_btn_old_msg);
						var error = '';
						$.each(result.message, function(key,value){
							var inpt = frm.find('input[name='+key+'], textarea[name='+key+'], select[name='+key+']');
							if(value.length > 2){
								if(result.border == true){
									inpt.addClass('border-danger');
									error = error+' '+value;
								}else{
									inpt.addClass('border-danger').before(value);
								}
							}
						});
						$(form_result_div).html(error).fadeIn('slow');
						setTimeout(function(){ $(form_result_div).fadeOut('slow') }, 6000);
					}
				}
			});
		}
		else
		{
			$('.preloader').hide();
            $('#toast-erromsg').show().append('CSRF Required');
            setTimeout(function(){
                $('#toast-erromsg').fadeOut(600)
            }, 3500);
		}	
    });
});