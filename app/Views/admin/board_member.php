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
                                <h1>Member</h1>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                    <div class="col-lg-6 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Dashboard</a></li>
                                    <li class="active">Member</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                </div>
                <!-- /# row -->
                <section id="main-content">
                    <div class="card" style="overflow: scroll;">
                        <div class="card-header m-b-20">
                           <div class="card-header m-b-20">
								<div class="row form-group">
									<form action="<?=site_url('web-admin/board_member');?>" method="post">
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
											<a class="badge badge-success form-control" href="#" data-toggle="modal" data-target="#addMember">Add</a>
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
										<th>Member Type</th> 
                                        <th>Description</th>
                                        <th>Last Updated</th>
                                        <th>Updated By</th>
                                        <th>Action</th>
                                        <th>Edit</th>
                                    </tr>
                                </thead>
								<tbody>
                                    <?php foreach($member as $board){?>
										<tr>
											<td><img src="<?= base_url("assets/images/". $images[$board->img_id]->location );?>" width="200px"></td>
											<td><?= $board->name; ?></td> 
											<td><?php if(isset($mem_ty[$board->type])){ echo $mem_ty[$board->type]->name; }?></td>
											<td><textarea name="" id="" cols="40" rows="5"><?= $board->description; ?></textarea></td>
											<td><?= $board->last_update; ?></td>
											<td><?= $user_info[$board->update_by]->f_name; ?></td>
											<td id="slide-<?=$board->id?>"><?= ($board->status == 'D')?'<a href="#"
											 data-src="'.site_url('/web-admin/board_member/change_member_status').'"   data-id="'.$board->id.'" data-status="'.$board->status.'" class="change-status badge badge-primary">ACTIVE</a>':'<a href="#" data-src="'.site_url('/web-admin/board_member/change_member_status').'" data-id="'.$board->id.'" data-status="'.$board->status.'" class="change-status badge badge-danger">DEACTIVE</a>'; ?></td>
											<td><a class="edit-member badge badge-primary" href="#" data-toggle="modal" data-target="#editMember" data-imgid="<?=$board->img_id?>" data-name="<?= $board->name; ?>" data-position="<?= $board->position;?>"   data-description="<?= $board->description ;?>"  
											data-img_src="<?= base_url("assets/images/". $images[$board->img_id]->location ); ?>" 
											data-id="<?= $board->id; ?>" 
											data-alt="<?= $board->alt;?>"  
											data-title="<?= $board->title;?>" 
											data-type="<?= $board->type;?>"
											>Edit</a></td>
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
	
<div class="modal fade" id="addMember" role="dialog">
	<div class="modal-dialog modal-lg modal-full">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Members</h4>
			</div>
			<div class="modal-body">
				<ul class="nav nav-tabs">
					<li ><a data-toggle="tab" href="#uploadadd">Upload Files</a></li>
					<li class="active"><a data-toggle="tab" href="#mediaadd">Media Library</a></li>
				</ul>
				<div class="tab-content">
					<div id="uploadadd" class="tab-pane fade">
						<form class="form-submit" style="margin:40px 0;" action="<?= site_url('web-admin/board_member/upload_member_img')?>" method="post" enctype="multipart/form-data">
							<input type="file" name="member_images" multiple>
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
								<form class="form-submit" method="post" action="<?= site_url('web-admin/board_member/add_member')?>">
									<div class="row">
										<div class="col-md-12">
											<h6>Member Details</h6>
											<img src="<?=base_url("assets/images/question/Penguins.jpg")?>" id="display-img" title="">
										</div>
									</div> 
									<div class="row">
										<div class="col-md-6 col-sm-6 form-group" >
											<label>Name</label>
											<input type="text" name="name" class="form-control" placeholder="Name">
										</div>
										<div class="col-md-6 col-sm-6 form-group" >
											<label>Position</label>
											<input type="text" name="position" class="form-control" placeholder="Name">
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
											<label>Member Type</label>
											<select name="type" class="form-control">
												<?php foreach($member_type as $ty){ ?>
													<option value="<?=$ty->id;?>"><?=$ty->name;?></option>
												<?php } ?>	
											</select>
										</div>
									</div>
									
									
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group" >
											<label>Description</label>
											<textarea type="text" rows="10" id=""   name="description" class="form-control" placeholder="Description"></textarea>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group">
											<input type="hidden" class="form-control" name="image_id">
											<button type="submit" class="btn btn-success" style="width: 100%;"> <span class="btn-val">Add Member</span></button>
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
<!--End Add Home Slide-->

<!--Edit slider-->
	
<div class="modal fade" id="editMember" role="dialog">
	<div class="modal-dialog modal-lg modal-full">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Update Member</h4>
			</div>
			<div class="modal-body">
				<ul class="nav nav-tabs">
					<li ><a data-toggle="tab" href="#edtuploadadd">Upload Files</a></li>
					<li class="active"><a data-toggle="tab" href="#edtmediaadd">Media Library</a></li>
				</ul>
				<div class="tab-content">
					<div id="edtuploadadd" class="tab-pane fade">
						<form class="form-submit" style="margin:40px 0;" action="<?= site_url('web-admin//board_member/upload_member_img')?>" method="post" enctype="multipart/form-data">
							<input type="file" name="member_images" multiple>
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
								<form class="form-submit" method="post" action="<?= site_url('web-admin/board_member/update_member')?>">
									<div class="row">
										<div class="col-md-12">
											<h6>Member Details</h6>
											<img src="<?=base_url("assets/images/question/Penguins.jpg")?>" id="edit-display-img" title="">
										</div>
									</div>
									<div class="row">
										<div class="col-md-6 col-sm-6 form-group" >
											<label>Name</label>
											<input type="text" name="edt_name" class="form-control" placeholder="Enter  Name">
										</div>
										<div class="col-md-6 col-sm-6 form-group" >
											<label>Position</label>
											<input type="text" name="edt_position" class="form-control" placeholder="Position">
										</div>
									</div>
									<div class="row">
										<div class="col-md-6 col-sm-6 form-group" >
											<label>Alt</label>
											<input type="text" name="edt_alt" class="form-control" placeholder="Alt">
										</div>
										<div class="col-md-6 col-sm-6 form-group" >
											<label>Title</label>
											<input type="text" name="edt_title" class="form-control" placeholder="Title">
										</div>
									</div>
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group" >
											<label>Member Type</label>
											<select name="edt_type" class="form-control">
												<?php foreach($member_type as $ty){ ?>
													<option value="<?=$ty->id;?>"><?=$ty->name;?></option>
												<?php } ?>
											</select>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group" >
											<label>Description</label>
											<textarea type="text" rows="10" id=""   name="edt_description" class="form-control" placeholder="Description"></textarea>
										</div>
									</div>
									
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group">
											<input type="hidden" class="form-control" name="edt_image_id">
											<input type="hidden" class="form-control" name="doctor_id">
											<button type="submit" class="btn btn-success" style="width: 100%;"> <span class="btn-val">Update Member</span></button>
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
			
			$('.edit-member').on('click',function(){
				var  id = $(this).data('id');
				var imgid = $(this).data('imgid'); 
				var name = $(this).data('name');  
				var description = $(this).data('description');
				var position = $(this).data('position');
				var img_src = $(this).data('img_src');
				var alt = $(this).data('alt');
				var title = $(this).data('title');
				var type = $(this).data('type');
				
				$('input[name=doctor_id]').attr('value',id);
				$('input[name=edt_image_id]').attr('value',imgid);
				$('input[name=edt_name]').attr('value',name);  
				$('input[name=edt_title]').attr('value',title);  
				$('input[name=edt_alt]').attr('value',alt);  
				$('input[name=edt_position]').attr('value',position);  
				$('textarea[name=edt_description]').val(description);
				
				 $('select[name="edt_type"]').find('option[value="'+type+'"]').attr("selected",true);
				
				$('#edit-display-img').attr('src',img_src);
			});
			
		
		});
    </script>
</body>
</html>