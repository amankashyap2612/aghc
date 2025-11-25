
<script>
 $( ".datepicker" ).datepicker({
                dateFormat: 'yy-mm-dd',
                changeYear: true,
                changeMonth: true
            });
            $( "#datepicker1,#datepicker2" ).datepicker({
				dateFormat: 'yy-mm-dd',
                changeYear: true,
                changeMonth: true
            });

$('.change-status').on('click', function(){ 
            var item = $(this).data('id');
            var status = $(this).data('status');
			      var src = $(this).data('src');
            var crsf_name = '<?=csrf_token();?>';
            var crsf_hash = '<?=csrf_hash();?>';
			

            if(item != "" && status != "")
            {  
              $("#status-"+item).html("<img src='<?= base_url('assets'); ?>/images/loader.gif' style='width: 40px;'>");
              $.ajax({
                type: "POST",
                url: src,
                data: {status:status,id:item, [crsf_name]:crsf_hash},
                dataType: 'json',
                cache: false,
                success: function(result){
                  if(result.success == true){
                    if(result.rlink){
                      window.location.href = result.rlink;
                    }else if(result.alert){
                      frm.before(result.alert);
                    }else if(result.alert1){
                      frm.before(result.alert1);
                      frm.remove();
                    }else{
                      location.reload();
                    }
                  }else{
                    $.each(result.message, function(key,value){
                      var inpt = frm.find('input[name='+key+'], textarea[name='+key+'], select[name='+key+']');
                      if(value.length > 2){
                        if(result.border == true){
                          inpt.addClass('border-danger');
                          $('#toast-erromsg').show().append(value);
                        }else{
                          inpt.addClass('border-danger').before(value);
                        }
                      }
                    });
                    setTimeout(function(){
                      $('#toast-erromsg').fadeOut(600)
                    }, 3500);
                  }
                  $('.preloader').hide();
                }
              });
            } 
          });
</script>