<!DOCTYPE html>
<html lang="en">
<head>
<?php include('common/header_script.php');?>
<link rel="stylesheet" href="<?= base_url('assets');?>/richtexteditor/rte_theme_default.css" />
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
                                <h1>Services</h1>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                    <div class="col-lg-6 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Dashboard</a></li>
                                    <li class="active">Services</li>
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
									<form action="<?=site_url('web-admin/service');?>" method="post">
										<div class="col-md-4">
											<select class="form-control" name="status">
												<option value="A" <?php echo (('A'==$status)?'selected':''); ?>>Activated</option>
												<option value="D" <?php echo (('D'==$status)?'selected':''); ?>>Deactivated</option>
											</select>
										</div>
										<div class="col-md-4">
											<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
											<input type="submit" class="form-control btn btn-success" value="Fetch">
										</div>
										<div class="col-md-4 text-right">
											<a class="badge badge-success form-control" href="#" data-toggle="modal" data-target="#addService">Add</a>
										</div>
									</form>
								</div>
							</div>
                        </div>
                        <div class="card-body">
                            <table class="table f-s-13">
                                <thead>
                                    <tr>
                                        <th>S.no</th>  
										<th>Images</th>
                                        <th>Name</th> 
                                        <th>Last Updated</th>
                                        <th>Updated By</th>
                                        <th>Action</th>
                                        <th>Edit</th>
                                    </tr>
                                </thead>
								<tbody>
                                    <?php $count = 1; foreach($service as $serv){ ?>
										<tr>
											<td><?= $count++;?></td> 
											<td><img src="<?= base_url('assets/images/'.$images[$serv->img_id]->location);?>" width="200px" alt=""></td> 
											<td><?= $serv->name; ?></td> 
											<td><?= $serv->last_update; ?></td>
											<td><?= $user_info[$serv->update_by]->f_name; ?></td>
											<td id="slide-<?=$serv->id?>"><?= ($serv->status == 'D')?'<a href="#"
											 data-src="'.site_url('/web-admin/service/change_service_status').'"   data-id="'.$serv->id.'" data-status="'.$serv->status.'" class="change-status badge badge-primary">ACTIVE</a>':'<a href="#" data-src="'.site_url('/web-admin/service/change_service_status').'" data-id="'.$serv->id.'" data-status="'.$serv->status.'" class="change-status badge badge-danger">DEACTIVE</a>'; ?></td>
											<td><a class="edit-Service badge badge-primary" href="#" data-toggle="modal" data-target="#editService" data-imgid="<?=$serv->img_id?>" data-src="<?= base_url('assets/images/'.$images[$serv->img_id]->location);?>" data-name="<?= $serv->name; ?>"    data-description='<?= $serv->description ;?>' 
											data-id="<?= $serv->id; ?>" data-alt="<?= $serv->alt;?>"  data-title="<?= $serv->title;?>" >Edit</a></td>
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
    
    <!--add slider-->
	
<div class="modal fade" id="addService" role="dialog">
	<div class="modal-dialog modal-lg modal-full">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Doctors</h4>
			</div>
			<div class="modal-body">
				<ul class="nav nav-tabs">
					<li ><a data-toggle="tab" href="#uploadadd">Upload Files</a></li>
					<li class="active"><a data-toggle="tab" href="#mediaadd">Media Library</a></li>
				</ul>
				<div class="tab-content">
					<div id="uploadadd" class="tab-pane fade">
						<form class="form-submit" style="margin:40px 0;" action="<?= site_url('web-admin/service/upload_service_img')?>" method="post" enctype="multipart/form-data">
							<input type="file" name="service_images" multiple>
							<small>Image Size : (240*240)</small>
							<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
													
							<button type="submit" class="btn btn-custom" style="margin-top:10px;"> <span class="btn-val">Upload</span></button>
						</form>
					</div>
					<div id="mediaadd" class="tab-pane fade in active">
						<div class="row">
							<div class="col-sm-6">
								<ul class="media-list1">
									 <?php foreach($images as $img){?>
									<li>
										<label> <input type='radio' value='<?= $img->id; ?>' name='imgradio'/> <img class="img-select" data-id="<?= $img->id; ?>" src="<?=base_url("assets/images/". $images[$img->id]->location );?>"  class='single-image'/> </label>
									</li>
									<?php } ?>
								</ul>
							</div>

							<div class="col-sm-6 attach-details">
								<form class="form-submit" method="post" action="<?= site_url('web-admin/service/add_service')?>">
									<div class="row">
										<div class="col-md-12">
											<h6>Service Details</h6>
											<img src="<?=base_url("assets/images/question/Penguins.jpg")?>" id="display-img" title="">
										</div>
									</div> 
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group" >
											<label>Name</label>
											<input type="text" name="name" class="form-control" placeholder="Name">
										</div> 
									</div>
									<div class="row">
										<div class="col-md-6 col-sm-6 form-group" >
											<label>Alt</label>
											<input type="text" name="alt" class="form-control" placeholder=" Alt">
										</div>
										<div class="col-md-6 col-sm-6 form-group" >
											<label>Title</label>
											<input type="text" name="title" class="form-control" placeholder=" Title">
										</div>
									</div>
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group" >
											<label>Description</label>
											<textarea type="text" rows="10" name="description" id="" class="form-control" placeholder="Description"></textarea>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group">
											<input type="hidden" class="form-control" name="image_id">
											<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
											<button type="submit" class="btn btn-success form-control">Add Service</button>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
    </div>
</div>
<!--End Add Home Slide-->

<!--Edit slider-->
	
<div class="modal fade" id="editService" role="dialog">
	<div class="modal-dialog modal-lg modal-full">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Update Service</h4>
			</div>
			<div class="modal-body">
				<ul class="nav nav-tabs">
					<li ><a data-toggle="tab" href="#edtuploadadd">Upload Files</a></li>
					<li class="active"><a data-toggle="tab" href="#edtmediaadd">Media Library</a></li>
				</ul>
				<div class="tab-content">
					<div id="edtuploadadd" class="tab-pane fade">
						<form class="form-submit" style="margin:40px 0;" action="<?= site_url('web-admin/service/upload_service_img')?>" method="post" enctype="multipart/form-data">
							<input type="file" name="service_images" multiple>
							<small>Image Size : (240*240)</small>
							<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
													
							<button type="submit" class="btn btn-custom" style="margin-top:10px;"> <span class="btn-val">Upload</span></button>
						</form>
					</div>
					<div id="edtmediaadd" class="tab-pane fade in active">
						<div class="row">
							<div class="col-sm-6">
								<ul class="media-list1">
									<?php foreach($images as $img){?>
									<li>
										<label> <input type='radio' value='<?= $img->id; ?>' name='imgradio'/> <img class="edit-img-select" data-id="<?= $img->id; ?>" src="<?=base_url("assets/images/". $images[$img->id]->location );?>" class='single-image'/> </label>
									</li>
									<?php } ?>
								</ul> 
							</div>
							<div class="col-sm-6 attach-details">
								<form class="form-submit" method="post" action="<?= site_url('web-admin/service/update_service')?>">
									<div class="row">
										<div class="col-md-12">
											<h6>Service</h6>
											<img src="<?=base_url("assets/images/question/Penguins.jpg")?>" id="edit-display-img" title="">
										</div>
									</div>
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group" >
											<label>Name</label>
											<input type="text" name="edt_name" class="form-control" placeholder="Enter   Name">
										</div> 
									</div>
									<div class="row">
										<div class="col-md-6 col-sm-6 form-group" >
											<label>Alt</label>
											<input type="text" name="edt_alt" class="form-control" placeholder=" Alt">
										</div>
										<div class="col-md-6 col-sm-6 form-group" >
											<label>Title</label>
											<input type="text" name="edt_title" class="form-control" placeholder=" Title">
										</div>
									</div>
									<div class="row">
										<div class="col-md-12 form-group">
											<label>Description</label>
											<textarea class="form-control" id="edt_description"  name="edt_description"></textarea>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group">
											<input type="hidden" class="form-control" name="edt_image_id">
											<input type="hidden" class="form-control" name="service_id">
											<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
											<button type="submit" class="btn btn-success form-control">Update Service</button>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
    </div>
</div>
<?php include ('common/footer_script.php');?>
<script src="<?= base_url('assets'); ?>/js/ckeditor.js"></script>
<script type="text/javascript" src="<?= base_url('assets'); ?>/richtexteditor/rte.js"></script>
<script type="text/javascript" src='<?= base_url('assets'); ?>/richtexteditor/plugins/all_plugins.js'></script>
<?php include ('common/footer.php');?>
<script>
	var editor1 = new RichTextEditor("#div_editor1");
	var editor1 = new RichTextEditor("#div_editor2");
	//editor1.setHTMLCode("Use inline HTML or setHTMLCode to init the default content.");
	editor2.attachEvent("change", function () {      
    var textCount = editor2.getPlainText().trim().length;      
    document.title = "textCount:" + textCount;      
});  
</script>
    <script>
        $( function() {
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
			
			$('.edit-Service').on('click',function(){
				var  id = $(this).data('id');
				var imgid = $(this).data('imgid'); 
				var name = $(this).data('name'); 
				var category = $(this).data('category');
				var description = $(this).data('description');
				var img_src = $(this).data('src');
				var alt = $(this).data('alt');
				var title = $(this).data('title'); 
				$('input[name=service_id]').attr('value',id);
				$('input[name=edt_image_id]').attr('value',imgid);
				$('input[name=edt_name]').attr('value',name);  
				$('input[name=edt_title]').attr('value',title);  
				$('input[name=edt_alt]').attr('value',alt);  
				$('#edt_description').val(description);
				
				 //$('select[name="edt_category"]').find('option[value="'+category+'"]').attr("selected",true);
				
				$('#edit-display-img').attr('src',img_src);
			});
		});
    </script> 
</body>
</html>