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
                                <h1>FAQ</h1>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                    <div class="col-lg-6 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Dashboard</a></li>
                                    <li class="active">FAQ</li>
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
									<form action="<?=site_url('web-admin/faq');?>" method="post">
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
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Last Updated</th>
                                        <th>Updated By</th>
                                        <th>Action</th>
                                        <th>Edit</th>
                                    </tr>
                                </thead>
								<tbody>
                                    <?php foreach($list as $board){?>
										<tr>
											<td><?= $board->title; ?></td> 
											<td><textarea name="" id="" cols="40" rows="5"><?= $board->description; ?></textarea></td>
											<td><?= $board->last_update; ?></td>
											<td><?= $user_info[$board->update_by]->f_name; ?></td>
											<td id="slide-<?=$board->id?>"><?= ($board->status == 'D')?'<a href="#"
											 data-src="'.site_url('/web-admin/faq/change_faq_status').'"   data-id="'.$board->id.'" data-status="'.$board->status.'" class="change-status badge badge-primary">ACTIVE</a>':'<a href="#" data-src="'.site_url('/web-admin/faq/change_faq_status').'" data-id="'.$board->id.'" data-status="'.$board->status.'" class="change-status badge badge-danger">DEACTIVE</a>'; ?></td>
											
											<td><a class="edit-member badge badge-primary" href="#" data-toggle="modal" data-target="#editMember" 
										
											data-description="<?= $board->description ;?>"  
											data-id="<?= $board->id; ?>" 
											data-title="<?= $board->title;?>" 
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
				<h4 class="modal-title">FAQ</h4>
			</div>
			<div class="modal-body">
				
					<div id="mediaadd" class="tab-pane fade in active">
						<div class="row">
							
							<div class="col-sm-12 attach-details">
								<form class="form-submit" method="post" action="<?= site_url('web-admin/faq/add_faq')?>">
									
									<div class="row">
										<div class="col-md-12 form-group" >
											<label>Title</label>
											<input type="text" name="title" class="form-control" placeholder=" Title">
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
<!--End Add Home Slide-->

<!--Edit slider-->
	
<div class="modal fade" id="editMember" role="dialog">
	<div class="modal-dialog modal-lg modal-full">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Update FAQ</h4>
			</div>
			<div class="modal-body">
					<div class="row">
							

							<div class="col-sm-12 attach-details">
								<form class="form-submit" method="post" action="<?= site_url('web-admin/faq/update_faq')?>">
									
									<div class="row">
									
										<div class="col-md-12 form-group" >
											<label>Title</label>
											<input type="text" name="edt_title" class="form-control" placeholder="Title">
										</div>
									</div>
									
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group" >
											<label>Description</label>
											<textarea type="text" rows="10" id=""  name="edt_description" class="form-control" placeholder="Description"></textarea>
										</div>
									</div>
									
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group">
											<input type="hidden" class="form-control" name="obj_id">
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
				var description = $(this).data('description');
				var title = $(this).data('title');
				
				$('input[name=obj_id]').attr('value',id);
				$('input[name=edt_title]').attr('value',title);  
				$('textarea[name=edt_description]').val(description);
			});
			
		
		});
    </script>
</body>
</html>