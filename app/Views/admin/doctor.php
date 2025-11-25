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
                                <h1>All Doctors</h1>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                    <div class="col-lg-6 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Dashboard</a></li>
                                    <li class="active">Doctors</li>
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
									<form action="<?=site_url('web-admin/doctor');?>" method="post">
										<div class="col-md-3">
											<select name="hospital" class="form-control">
												<option value="">Choose Hospital</option>
												<?php foreach($main_hospital as $id => $hosp){ ?>
												<option value="<?=$hosp->id;?>" <?=(($hospital == $hosp->id)?"selected":"");?>><?=$hosp->name;?></option>
												<?php } ?>
											</select>
										</div>
										<div class="col-md-3">
											<select name="doc_pro" class="form-control">
												<option value="">Choose Speciality</option>
												<?php foreach($doctor_category as $id => $obj){ if($id!=0){ ?>
												<option value="<?=$obj->id;?>" <?=(($doc_pro == $obj->id)?"selected":"");?>><?=$obj->name;?></option>
												<?php } } ?>
											</select>
										</div>
										<div class="col-md-3">
											<select class="form-control" name="status">
												<option value="A" <?php echo (('A'==$status)?'selected':''); ?>>Activated</option>
												<option value="D" <?php echo (('D'==$status)?'selected':''); ?>>Deactivated</option>
											</select>
										</div>
										<div class="col-md-2">
											<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
											<input type="submit" class="form-control btn btn-success" value="Fetch">
										</div>
										<div class="col-md-1 text-right">
											<button type="button" class="btn btn-success form-control" data-toggle="modal" data-target="#addDoctors">Add</button>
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
                                        <th>Name</th>
                                        <th>Speciality</th>
                                        <th>Hospital</th>
                                        <th>Last Updated</th>
                                        <th>Updated By</th>
                                        <th>Action</th>
                                        <th>Edit</th>
                                    </tr>
                                </thead>
								<tbody>
                                    <?php foreach($doctors as $doc){ ?>
										<tr>
											<td><img src="<?= base_url("assets/images/". $images[$doc->img_id]->location );?>" width="100px"></td>
											<td><?= $doc->name; ?></td>
											<td><?= $doctor_category[$doc->profile]->name; ?></td>
											<td><?= isset($main_hospital[$doc->main_hospital])?$main_hospital[$doc->main_hospital]->name:''; ?></td>
											<td><?= $doc->last_update; ?></td>
											<td><?= $user_info[$doc->update_by]->f_name; ?></td>
											<td id="slide-<?=$doc->id?>"><?= ($doc->status == 'D')?'<a href="#"
											 data-src="'.site_url('/web-admin/doctor/change_doctor_status').'"   data-id="'.$doc->id.'" data-status="'.$doc->status.'" class="change-status badge badge-primary">ACTIVE</a>':'<a href="#" data-src="'.site_url('/web-admin/doctor/change_doctor_status').'" data-id="'.$doc->id.'" data-status="'.$doc->status.'" class="change-status badge badge-danger">DEACTIVE</a>'; ?></td>
											<td><a class="edit-doctor badge badge-primary" href="#" data-toggle="modal" data-target="#editDoctor" data-imgid="<?=$doc->img_id?>" data-name="<?= $doc->name; ?>"    data-description="<?= $doc->description ;?>" data-category="<?= $doc->profile;?>" data-main_hospital="<?=$doc->main_hospital;?>"
											data-img_src="<?= base_url("assets/images/". $images[$doc->img_id]->location ); ?>" data-id="<?= $doc->id; ?>" data-alt="<?= $doc->alt;?>"  data-title="<?= $doc->title;?>" >Edit</a></td>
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
    
	
<div class="modal fade" id="addDoctors" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Doctors</h4>
			</div>
			<div class="modal-body">
				<div class="tab-content">
					<div class="row">
						<div class="col-sm-12">
							<form class="form-submit" method="post" action="<?= site_url('web-admin/doctor/add_doctors')?>" enctype="multipart/form-data">
								<div class="row">
									<div class="col-md-2">
										<img src="<?=base_url("assets/images/question/Penguins.jpg")?>" id="display-img" style="width:100%;" title="">
									</div>
									<div class="col-md-4">
										<p>Image Size : (150*150)</p>
										<p class="img-warning"></p>
										<input type="file" class="form-control doc_image" data-show-image="display-img" name="doctor_images">
									</div>
									<div class="col-md-6">
										<div class="row">
											<div class="col-md-12 form-group" >
												<label>Name</label>
												<input type="text" name="name" class="form-control" placeholder="Name">
											</div>
											<div class="col-md-12 form-group" >
												<label>Speciality</label>
												<select name="category" class="form-control">
													<option value="">Selected Category</option>
													<?php
													foreach($doctor_category as $doc_cat) { ?>
													<option value="<?= $doc_cat->id;?>"><?= $doc_cat->name;?></option>
													<?php } ?>												
												</select>
											</div>
										</div>
									</div>
								</div> 
								<div class="row">
									<div class="col-md-4 col-sm-6 form-group" >
										<label>Alt</label>
										<input type="text" name="alt" class="form-control" placeholder=" Alt">
									</div>
									<div class="col-md-4 col-sm-6 form-group" >
										<label>Title</label>
										<input type="text" name="title" class="form-control" placeholder=" Title">
									</div>
									<div class="col-md-4 col-sm-6 form-group" >
										<label>Hospital</label>
										<select name="hospital" class="form-control">
											<option value="">Choose Hospital</option>
											<?php foreach($main_hospital as $id => $hosp){ ?>
											<option value="<?=$hosp->id;?>"><?=$hosp->name;?></option>
											<?php } ?>
										</select>
									</div>
								</div>
								<div class="row">
									<div class="col-md-12 col-sm-12 form-group" >
										<label>Description</label>
										<textarea name="description" class="form-control" placeholder="Description"></textarea>
									</div>
								</div>
								<div class="row">
									<div class="col-md-12 col-sm-12 form-group">
										<input type="hidden" class="form-control" name="image_id">
										<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
										<button type="submit" class="btn btn-success form-control">Add Doctors</button>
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
<!--End Add Home Slide-->

<!--Edit slider-->
	
<div class="modal fade" id="editDoctor" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Update Doctors</h4>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12">
						<form class="form-submit" method="post" action="<?= site_url('web-admin/doctor/update_doctor')?>">
							<div class="row">
								<div class="col-md-2">
									<img src="<?=base_url("assets/images/question/Penguins.jpg")?>" id="edit-display-img" style="width:100%;" title="">
								</div>
								<div class="col-md-4">
									<p>Image Size : (150*150)</p>
									<p class="img-warning"></p>
									<input type="file" class="form-control doc_image" data-show-image="edit-display-img" name="edit_doctor_images">
								</div>
								<div class="col-md-6 col-sm-6 form-group" >
									<div class="row">
										<div class="col-md-12 form-group" >
											<label>Name</label>
											<input type="text" name="edt_name" class="form-control" placeholder="Enter Category Name">
										</div>
										<div class="col-md-12 form-group" >
											<label>Speciality</label>
											<select name="edt_category" class="form-control">
												<option value="">Selected Category</option>
												<?php
												foreach($doctor_category as $doc_cat) { ?>
												<option value="<?= $doc_cat->id;?>"><?= $doc_cat->name;?></option>
												<?php } ?>												
											</select>
										</div>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4 col-sm-6 form-group" >
									<label>Alt</label>
									<input type="text" name="edt_alt" class="form-control" placeholder=" Alt">
								</div>
								<div class="col-md-4 col-sm-6 form-group" >
									<label>Title</label>
									<input type="text" name="edt_title" class="form-control" placeholder=" Title">
								</div>
								<div class="col-md-4 col-sm-6 form-group" >
										<label>Hospital</label>
										<select name="edt_hospital" class="form-control">
											<option value="">Choose Hospital</option>
											<?php foreach($main_hospital as $id => $hosp){ ?>
											<option value="<?=$hosp->id;?>"><?=$hosp->name;?></option>
											<?php } ?>
										</select>
									</div>
							</div>
							<div class="row">
								<div class="col-md-12 col-sm-12 form-group" >
									<label>Description</label>
									<textarea type="text" name="edt_description" class="form-control" placeholder="Description"></textarea>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12 col-sm-12 form-group">
									<input type="hidden" class="form-control" name="edt_image_id">
									<input type="hidden" class="form-control" name="doctor_id">
									<button type="submit" class="btn btn-success form-control">Update Doctors</button>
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
<?php include ('common/footer_script.php');?>
<?php include ('common/footer.php');?>
    <script>
		$(document).ready(()=>{
			$('.doc_image').change(function(){
				var _URL = window.URL;// || window.webkitURL;
				var show_image = $(this).data('show-image');
				const file = this.files[0];
				console.log(file);
				var img = ""; var hieght = 0; var width =0;
				if (file){
					img = new Image();
					var objectUrl = _URL.createObjectURL(file);
					img.onload = function () {
						hieght = this.height;
						width = this.width;
						if(width == 150 && hieght == 150)
						{
							let reader = new FileReader();
							reader.onload = function(event){
								console.log(event.target.result);
								//console.log(event.target.result);
								$('#'+show_image).attr('src', event.target.result);
								$('.img-warning').text("");
							}
							reader.readAsDataURL(file);
						}
						else
						{
							$('.img-warning').css("color","red");
							$('.img-warning').text("Please choose the correct size: 150x150; ");
						}
						_URL.revokeObjectURL(objectUrl);
					};
					img.src = objectUrl;
				}
			});
		});
		
        $( function() {
			$('.edit-doctor').on('click',function(){
				var  id = $(this).data('id');
				var imgid = $(this).data('imgid'); 
				var name = $(this).data('name'); 
				var category = $(this).data('category');
				var main_hospital = $(this).data('main_hospital');
				var description = $(this).data('description');
				var img_src = $(this).data('img_src');
				var alt = $(this).data('alt');
				var title = $(this).data('title');
				
				$('input[name=doctor_id]').attr('value',id);
				$('input[name=edt_image_id]').attr('value',imgid);
				$('input[name=edt_name]').attr('value',name);  
				$('input[name=edt_title]').attr('value',title);  
				$('input[name=edt_alt]').attr('value',alt);  
				$('textarea[name=edt_description]').val(description);
				$('select[name="edt_category"]').find('option[value="'+category+'"]').attr("selected",true);
				$('select[name="edt_hospital"]').find('option[value="'+main_hospital+'"]').attr("selected",true);
				$('#edit-display-img').attr('src',img_src);
			});
		});
    </script>
</body>
</html>