<!DOCTYPE html>
<html lang="en">
<head>
<?php include('common/header_script.php');?>
</head>

<body>

    <?php include('common/side.php'); ?>
    <!-- /# sidebar -->

    <?php include('common/header.php'); ?>
    


    <div class="content-wrap">
        <div class="main">
            <div class="container-fluid">
                
                <div class="row">
                    <div class="col-lg-6 p-r-0 title-margin-right">
                        <div class="page-header">
                            <div class="page-title">
                                <h1>Slider</h1>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                    <div class="col-lg-6 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Dashboard</a></li>
                                    <li class="active">Slider</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                </div>
                <!-- /# row -->
                <section id="main-content">
                    <div class="card">
                        <div class="card-header m-b-20">
                           <div class="card-header m-b-20">
								<div class="row form-group">
									<form action="<?=site_url('web-admin/images');?>" method="post">
										<div class="col-md-6">
											<select class="form-control" name="status">
												<option value="A" <?php echo (('A'==$status)?'selected':''); ?>>Activated</option>
												<option value="D" <?php echo (('D'==$status)?'selected':''); ?>>Deactivated</option>
											</select>
										</div>
										<div class="col-md-6">
											<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
											<input type="submit" class="form-control btn btn-success" value="Fetch">
										</div>
									</form>
								</div>
							</div>
                        </div>
                        <div class="card-body">
                            <table class="table f-s-13">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Purpose</th> 
                                        <th>Updated On</th>
                                        <th>Updated By</th>
                                        <th>Action</th> 
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($images as $img){?>
									<tr>
                                        <td><img src="<?=  base_url('assets/images/'.$img->location);?>" width="200px"></td>
                                        <td><?= $img->purpose; ?></td> 
                                        <td><?= $img->upload_time; ?></td>
                                        <td><?= $user_info[$img->upload_by]->f_name; ?></td>
                                        <td id="slide-<?=$img->id?>"><?= ($img->status == 'D')?'<a href="#" data-id="'.$img->id.'" data-status="'.$img->status.'" class="change-status badge badge-primary">ACTIVE</a>':'<a href="#" data-id="'.$img->id.'" data-status="'.$img->status.'" class="change-status badge badge-danger">DEACTIVE</a>'; ?></td>
                                        <!--<td><a class="edit-slider badge badge-primary" href="#" data-toggle="modal" data-target="#editSlider" data-imgid="<?=$img->id?>"     data-img_src="<?=  base_url('assets/images/'.$img->location);?>" data-slideid="<?= $img->id; ?>" >Edit</a></td>-->
                                    </tr>
									<?php } ?>
                                </tbody>
                            </table>
                            <div class="m-t-10 text-center">
                               
                            </div>
                            
                        </div>

                    </div>
                    
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="footer">
                                <p>This page was generated on <span id="date-time"><?= date('h:i a, d M Y')?>. </span> <a href="#" class="page-refresh">Refresh Page</a></p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    
  

    <!-- jquery vendor -->
    <script src="<?= base_url('assets'); ?>/js/lib/jquery.min.js"></script>
    <script src="<?= base_url('assets'); ?>/js/lib/jquery.nanoscroller.min.js"></script>
    <!-- nano scroller -->
    <script src="<?= base_url('assets'); ?>/js/lib/menubar/sidebar.js"></script>
    <script src="<?= base_url('assets'); ?>/js/lib/preloader/pace.min.js"></script>
    <!-- sidebar -->
    <script src="<?= base_url('assets'); ?>/js/lib/bootstrap.min.js"></script>
    <!-- bootstrap -->
    <script src="<?= base_url('assets'); ?>/js/scripts.js"></script>
    <script src="<?= base_url('assets'); ?>/js/myjs.js"></script>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script>
        $( function() {
            $( "#datepicker" ).datepicker({
                maxDate : "-18y",
                changeYear: true,
                changeMonth: true
            });
            $( "#datepicker1,#datepicker2" ).datepicker({
                changeYear: true,
                changeMonth: true
            });
			$('.img-select').on('click',function(){
				//alert($(this).data('id'));
				var img_src = $(this).attr('src');
				var img_id = $(this).data('id');
				$('#display-img').attr('src',img_src);
				$('input[name=image_id]').attr('value',img_id);
			});
			$('.edit-img-select').on('click',function(){
				//alert($(this).data('id'));
				var img_src = $(this).attr('src');
				var img_id = $(this).data('id');
				$('#edit-display-img').attr('src',img_src);
				$('input[name=edt_image_id]').attr('value',img_id);
			});
			
			$('.edit-slider').on('click',function(){
				var slideid = $(this).data('slideid');
				var imgid = $(this).data('imgid');
				var top = $(this).data('top');
				var bottom = $(this).data('bottom');
				var link_button = $(this).data('link_button');
				var form_button = $(this).data('form_button');
				var form_type = $(this).data('form_type');
				var url_ref = $(this).data('url_ref');
				var img_src = $(this).data('img_src');
				
				$('input[name=slider_id]').attr('value',slideid);
				$('input[name=edt_image_id]').attr('value',imgid);
				$('input[name=edt_top]').attr('value',top);
				$('input[name=edt_bottom]').attr('value',bottom);
				if(link_button == 'Y'){
					$('input[name="edt_link_button"]').prop("checked",true);
				}
				else{
					$('input[name="edt_link_button"]').prop("checked",false);
				}
				if(form_button == 'Y'){
					$('input[name="edt_form_button"]').prop("checked",true);
				}
				else{
					$('input[name="edt_form_button"]').prop("checked",false);
				}
				$('select[name="edt_form_type"]').find('option[value="'+form_type+'"]').attr("selected",true);
				$('input[name=edt_url_ref]').attr('value',url_ref);
				$('#edit-display-img').attr('src',img_src);
			});
			
			$('.change-status').on('click', function(){
				var item = $(this).data('id');
				var status = $(this).data('status');
				var crsf_name = '<?=csrf_token();?>';
				var crsf_hash = '<?=csrf_hash();?>';
				if(item != "" && status != "")
				{
					$("#slide-"+item).html("<img src='<?= base_url('assets'); ?>/images/loader.gif' style='width: 40px;'>");
					$.ajax({
						type: "POST",
						url: "<?= site_url('web-admin/slider/change_slide_status'); ?>",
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
		});
    </script>
</body>
</html>