<!DOCTYPE html>
<html lang="en">
<head>
<?php include('common/header_script.php');?>
<script type="text/javascript" src="<?=base_url("assets/js/nicEdit-latest.js");?>"></script>
<script type="text/javascript">
  //<![CDATA[
    bkLib.onDomLoaded(function() { new nicEditor({fullPanel : true}).panelInstance('description'); });
  //]]>
  </script>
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
                                <h1>All Hospital</h1>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                    <div class="col-lg-6 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Dashboard</a></li>
                                    <li class="active">Hospital</li>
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
									<form action="<?=site_url('web-admin/hospitals');?>" method="post">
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
											<a class="badge badge-success form-control" href="#" data-toggle="modal" data-target="#addHospitals">Add</a>
										</div>
									</form>
								</div>
							</div>
                        </div>
                        <div class="card-body">
                            <table class="table f-s-13">
                                <thead>
                                    <tr>
                                        <th>S no.</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Address</th>
                                        <th>Last Updated</th>
                                        <th>Updated By</th>
                                        <th>Action</th>
                                        <th>Edit</th>
                                    </tr>
                                </thead>
								<tbody>
                                    <?php $count = 1; foreach($hospitals as $hosp){ if(isset($user_info[$hosp->update_by]->f_name)){?>
										<tr>
											<td><?= $count++; ?></td> 
											<td><img src="<?= base_url("assets/images/". $images[$hosp->img_id]->location );?>" width="200px"></td>
											<td><?= $hosp->name; ?></td> 
											<td><?= $hosp->address; ?></td>
											<td><?= $hosp->last_update; ?></td>
											<td><?= $user_info[$hosp->update_by]->f_name; ?></td>
											<td id="slide-<?=$hosp->id?>"><?= ($hosp->status == 'D')?'<a href="#"
											 data-src="'.site_url('/web-admin/hospitals/change_hospitals_status').'"   data-id="'.$hosp->id.'" data-status="'.$hosp->status.'" class="change-status badge badge-primary">ACTIVE</a>':'<a href="#" data-src="'.site_url('/web-admin/hospitals/change_hospitals_status').'" data-id="'.$hosp->id.'" data-status="'.$hosp->status.'" class="change-status badge badge-danger">DEACTIVE</a>'; ?></td>
											<td><a class="edit-hospitals badge badge-primary" href="#" data-toggle="modal" data-target="#editHospital" data-imgid="<?=$hosp->img_id?>" data-main_hospital="<?= $hosp->main_hospital; ?>" data-name="<?= $hosp->name; ?>"    data-address="<?= $hosp->address ;?>"  
											data-img_src="<?= base_url("assets/images/". $images[$hosp->img_id]->location ); ?>" data-id="<?= $hosp->id; ?>" data-alt="<?= $hosp->alt;?>"  data-title="<?= $hosp->title;?>">Edit</a></td>
										</tr>
									<?php } } ?>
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
	
<div class="modal fade" id="addHospitals" role="dialog">
	<div class="modal-dialog modal-lg modal-full">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Hospital</h4>
			</div>
			<div class="modal-body">
				<ul class="nav nav-tabs">
					<li ><a data-toggle="tab" href="#uploadadd">Upload Files</a></li>
					<li class="active"><a data-toggle="tab" href="#mediaadd">Media Library</a></li>
				</ul>
				<div class="tab-content">
					<div id="uploadadd" class="tab-pane fade">
						<form class="form-submit" style="margin:40px 0;" action="<?= site_url('web-admin/hospitals/upload_hospitals_img')?>" method="post" enctype="multipart/form-data">
							<input type="file" name="hospitals_images" multiple>
							<small>Image Size : (1024*768)</small>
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
								<form class="form-submit" method="post" action="<?= site_url('web-admin/hospitals/add_hospitals')?>">
									<div class="row">
										<div class="col-md-12">
											<h6>Doctors Details</h6>
											<img src="<?=base_url("assets/images/question/Penguins.jpg")?>" id="display-img" title="">
										</div>
									</div> 
									<div class="row">
										<div class="col-md-6 col-sm-6 form-group" >
											<label>Name </label>
											<input type="text" name="name" class="form-control" placeholder="Hospital Name"autocomplete="off">
										</div> 
										<div class="col-md-6 col-sm-6 form-group" >
											<label>Hospital </label>
											<select name="main_hospital" class="form-control">
												<option value="">Choose</option>
												<?php if(isset($main_hospital)){ ?>
												<?php foreach($main_hospital as $id => $name){ ?>
												<option value="<?=$id;?>"><?=$name;?></option>
												<?php } ?>
												<?php } ?>
											</select>
										</div> 
									</div>
									<div class="row">
										<div class="col-md-6 col-sm-6 form-group" >
											<label>Alt</label>
											<input type="text" name="alt" class="form-control" placeholder="Alt"autocomplete="off">
										</div>
										<div class="col-md-6 col-sm-6 form-group" >
											<label>Title</label>
											 <input type="text" name="title" class="form-control" placeholder="Title"autocomplete="off">
										</div>
									</div>
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group" >
											<label>Address</label>
											<textarea type="text" rows="10" id=""   name="address" class="form-control" placeholder="Address"></textarea>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group">
											<input type="hidden" class="form-control" name="image_id">
											<button type="submit" class="btn btn-success" style="width: 100%;"> <span class="btn-val">Add Doctors</span></button>
										</div>
										<div class="col-md-12 col-sm-12 form-group">
										<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
													
											<!--<button type="button" class="btn btn-danger" style="width: 100%;"> <span class="btn-val">Delete Image</span></button> -->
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
	
<div class="modal fade" id="editHospital" role="dialog">
	<div class="modal-dialog modal-lg modal-full">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Update Hospital</h4>
			</div>
			<div class="modal-body">
				<ul class="nav nav-tabs">
					<li ><a data-toggle="tab" href="#edtuploadadd">Upload Files</a></li>
					<li class="active"><a data-toggle="tab" href="#edtmediaadd">Media Library</a></li>
				</ul>
				<div class="tab-content">
					<div id="edtuploadadd" class="tab-pane fade">
						<form class="form-submit" style="margin:40px 0;" action="<?= site_url('web-admin/hospitals/upload_hospitals_img')?>" method="post" enctype="multipart/form-data">
							<input type="file" name="hospitals_images" multiple>
							<small>Image Size : (1024*768)</small>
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
								<form class="form-submit" method="post" action="<?= site_url('web-admin/hospitals/update_hospitals')?>">
									<div class="row">
										<div class="col-md-12">
											<h6>Doctors Details</h6>
											<img src="<?=base_url("assets/images/question/Penguins.jpg")?>" id="edit-display-img" title="">
										</div>
									</div>
									<div class="row">
										<div class="col-md-6 col-sm-6 form-group" >
											<label>Name </label>
											<input type="text" name="edt_name" class="form-control" placeholder="Enter Category Name">
										</div>
										<div class="col-md-6 col-sm-6 form-group" >
											<label>Hospital </label>
											<select name="edt_main_hospital" class="form-control">
												<option value="">Choose</option>
												<?php if(isset($main_hospital)){ ?>
												<?php foreach($main_hospital as $id => $name){ ?>
												<option value="<?=$id;?>"><?=$name;?></option>
												<?php } ?>
												<?php } ?>
											</select>
										</div> 
									</div>
									<div class="row">
										<div class="col-md-6 col-sm-6 form-group" >
											<label>Alt </label>
											<input type="text" name="edt_alt" class="form-control" placeholder="Enter Alt">
										</div>
										<div class="col-md-6 col-sm-6 form-group" >
											<label>Title </label>
											<input type="text" name="edt_title" class="form-control" placeholder="Enter Title">
										</div>
									</div>
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group" >
											<label>Address </label>
											<textarea type="text" rows="10" id=""   name="edt_address" class="form-control" placeholder="Description"></textarea>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group">
											<input type="hidden" class="form-control" name="edt_image_id">
											<input type="hidden" class="form-control" name="hospital_id">
											<button type="submit" class="btn btn-success" style="width: 100%;"> <span class="btn-val">Update Doctors</span></button>
										</div>
										<div class="col-md-12 col-sm-12 form-group">
										<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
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
<?php include ('common/footer.php');?>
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
			
			$('.edit-hospitals').on('click',function(){
				var  id = $(this).data('id');
				var imgid = $(this).data('imgid'); 
				var name = $(this).data('name'); 
				var category = $(this).data('category');
				var address = $(this).data('address');
				var img_src = $(this).data('img_src');
				var alt = $(this).data('alt');
				var title = $(this).data('title'); 
				var main_hospital = $(this).data('main_hospital'); 
				
				$('input[name=hospital_id]').attr('value',id);
				$('input[name=edt_image_id]').attr('value',imgid);
				$('input[name=edt_name]').attr('value',name);  
				$('textarea[name=edt_address]').val(address);
				$('input[name=edt_title]').val(title);
				$('input[name=edt_alt]').val(alt);
				$('select[name=edt_main_hospital]').find("option[value="+main_hospital+"]").attr("selected","selected");
				$('select[name="edt_category"]').find('option[value="'+category+'"]').attr("selected",true);
				$('#edit-display-img').attr('src',img_src);
			});
			
		
		});
    </script>
</body>
</html>