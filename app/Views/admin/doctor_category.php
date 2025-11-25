<!DOCTYPE html>
<html lang="en">
<head>
<?php include('common/header_script.php');?>
</head>
<body>
    <?php include('common/side.php'); ?>
    <?php include('common/header.php'); ?>
    <div class="content-wrap">
        <div class="main">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-6 p-r-0 title-margin-right">
                        <div class="page-header">
                            <div class="page-title">
                                <h1>Doctors Category</h1>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                    <div class="col-lg-6 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Dashboard</a></li>
                                    <li class="active">Doctors Category</li>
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
									<form action="<?=site_url('web-admin/doctor_category');?>" method="post">
										<div class="col-md-3">
											<select class="form-control" name="category">
												<option value="0" <?php echo (('0'==$category)?'selected':''); ?>>Top Menu</option>
												<?php foreach($parent_cat as $id => $obj){ ?>
												<option value="<?=$obj->id;?>" <?php echo (($obj->id==$category)?'selected':''); ?>><?=$obj->name;?></option>
												<?php } ?>
											</select>
										</div>
										<div class="col-md-3">
											<select class="form-control" name="status">
												<option value="A" <?php echo (('A'==$status)?'selected':''); ?>>Activated</option>
												<option value="D" <?php echo (('D'==$status)?'selected':''); ?>>Deactivated</option>
											</select>
										</div>
										<div class="col-md-3">
											<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
											<input type="submit" class="form-control btn btn-success" value="Fetch">
										</div>
										<div class="col-md-3 text-right">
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
                                        <th>S.no</th>  
                                        <th>Image</th>  
                                        <th>Name</th>  
                                        <th>Last Updated</th>
                                        <th>Updated By</th>
                                        <th>Action</th>
                                        <th>Edit</th>
                                    </tr>
                                </thead>
								<tbody>
                                    <?php $count =1; foreach($doctor_category as $doc){ if($category == $doc->parent_id){ ?>
										<tr> 
											<td><?= $count++; ?></td>  
											<td><img src="<?= base_url("assets/images/".(isset($images[$doc->img_id])?$images[$doc->img_id]->location:"")); ?>"></td>  
											<td><?= $doc->name; ?></td>  
											<td><?= $doc->last_update; ?></td>
											<td><?= $user_info[$doc->update_by]->f_name; ?></td>
											<td id="slide-<?=$doc->id?>"><?= ($doc->status == 'D')?'<a href="#"
											 data-src="'.site_url('/web-admin/doctor/change_doctor_category_status').'"   data-id="'.$doc->id.'" data-status="'.$doc->status.'" class="change-status badge badge-primary">ACTIVE</a>':'<a href="#" data-src="'.site_url('/web-admin/doctor/change_doctor_category_status').'" data-id="'.$doc->id.'" data-status="'.$doc->status.'" class="change-status badge badge-danger">DEACTIVE</a>'; ?></td>
											<td><a class="edit-category badge badge-primary" href="#" data-toggle="modal" data-target="#editDoctors"  data-name="<?= $doc->name; ?>" data-id="<?= $doc->id; ?>" data-parent_id="<?= $doc->parent_id; ?>" data-url="<?=$doc->url;?>" data-img_id="<?=$doc->img_id;?>" >Edit</a></td>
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
	
<div class="modal fade" id="addDoctors" role="dialog">
	<div class="modal-dialog modal-lg modal-full">
		<!-- Modal content-->
		<div class="modal-content" style="width: 650px; margin: auto;">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Doctors Category</h4>
			</div>
			<div class="modal-body" >
				<div class="tab-content">
					<div class="row">
						<div class="col-sm-12">
							<form class="form-submit" method="post" action="<?= site_url('web-admin/doctor/add_doctors_category')?>">
								<div class="row">
									<div class="col-md-12 col-sm-12 form-group" >
										<input type="file" name="icon_file" class="form-control" >
									</div>
								</div>
								<div class="row">
									<div class="col-md-12 col-sm-12 form-group" >
										<input type="text" name="name" class="form-control" placeholder=" Enter Catergory Name" autocomplete="off"  oninput="this.value = this.value.replace(/[^A-z .]/g, '').replace(/(\..*?)\..*/g, '$1');">
									</div>
								</div>
								<div class="row">
									<div class="col-md-12 col-sm-12 form-group" >
										<input type="text" name="url" class="form-control" placeholder="Enter category URL" autocomplete="off">
									</div>
								</div>
								<div class="row">
									<div class="col-md-12 form-group">
										<select name="parent_id" class="form-control">
											<option value="0">Main Parent</option>
											<?php if(isset($parent_cat)){ ?>
											<?php foreach($parent_cat as $id => $obj){ ?>
												<option value="<?=$obj->id;?>"><?=$obj->name;?></option>
											<?php } ?>
											<?php } ?>
										</select>
									</div>
								</div>
								<div class="row">
									<div class="col-md-12 col-sm-12 form-group"> 
										<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
										<button type="submit" class="btn btn-success form-control">Add Doctors Category</button>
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

<div class="modal fade" id="editDoctors" role="dialog">
	<div class="modal-dialog modal-lg modal-full">
		<!-- Modal content-->
		<div class="modal-content" style="width: 650px; margin: auto;">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Doctors Category</h4>
			</div>
			<div class="modal-body" >
				<div class="tab-content">
					<div id="mediaadd" class="tab-pane fade in active">
						<div class="row">
							<div class="col-sm-12">
								<form class="form-submit" method="post" action="<?=site_url('web-admin/doctor/update_doctors_category')?>">
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group" >
											<input type="file" name="icon_file" class="form-control" >
										</div>
									</div>
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group" >
											<input type="text" name="edt_name" class="form-control" placeholder=" Enter Catergory Name" autocomplete="off"  oninput="this.value = this.value.replace(/[^A-z .]/g, '').replace(/(\..*?)\..*/g, '$1');">
										</div>
									</div>
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group" >
											<input type="text" name="edt_url" class="form-control" placeholder="Enter category URL" autocomplete="off">
										</div>
									</div>
									<div class="row">
										<div class="col-md-12 form-group">
											<select name="edt_parent_id" class="form-control">
												<option value="0">Main Parent</option>
												<?php if(isset($parent_cat)){ ?>
												<?php foreach($parent_cat as $id => $obj){ ?>
													<option value="<?=$obj->id;?>"><?=$obj->name;?></option>
												<?php } ?>
												<?php } ?>
											</select>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group">
											<input type="hidden" class="form-control" name="img_id">
											<input type="hidden" class="form-control" name="doctor_id">
											<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
											<button type="submit" class="btn btn-success form-control">Update Doctors Category</button>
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
        $(function(){
			$('.edit-category').on('click',function(){
				var  id = $(this).data('id'); 
				var name = $(this).data('name');  
				var parent_id = $(this).data('parent_id');  
				var url = $(this).data('url');  
				var img_id = $(this).data('img_id');  
				$('input[name=doctor_id]').attr('value',id); 
				$('input[name=img_id]').attr('value',img_id); 
				$('input[name=edt_name]').attr('value',name);
				$('input[name=edt_url]').attr('value',url);
				$('select[name="edt_parent_id"]').find('option[value="'+parent_id+'"]').attr("selected",true);
			});
		});
    </script>
</body>
</html>