<!doctype html>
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
                                <h1>Settings</h1>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                    <div class="col-lg-6 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Dashboard</a></li>
                                    <li class="active">Settings</li>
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
									<form action="<?=site_url('web-admin/web_setting');?>" method="post">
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
											<a class="badge badge-success form-control" href="#" data-toggle="modal" data-target="#addSetting">Add</a>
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
                                        <th>Name</th>
                                        <th>Value</th>
                                        <th>Updated On</th>
                                        <th>Updated By</th>
                                        <th>Action</th>
                                        <th>Edit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $count = 1; 
									foreach($settings as $sld){?>
									<tr>
                                        <td><?= $count++; ?></td>
                                        <td><?= $sld->name; ?></td>
                                        <td><textarea><?= $sld->value; ?></textarea></td>
                                        <td><?= $sld->last_update; ?></td>
                                        <td><?= $user_info[$sld->update_by]->f_name; ?></td>
                                        <td id="slide-<?=$sld->id?>"><?= ($sld->status == 'D')?'<a href="#"  data-src="'.site_url('/web-admin/settings/change_setting_status').'" data-id="'.$sld->id.'" data-status="'.$sld->status.'" class=" change-status badge badge-primary">ACTIVE</a>':'<a href="#" data-src="'.site_url('/web-admin/settings/change_setting_status').'"data-id="'.$sld->id.'" data-status="'.$sld->status.'" class=" change-status badge badge-danger">DEACTIVE</a>'; ?></td>
                                        <td><a class="edit-setting badge badge-primary" href="#" data-toggle="modal" data-target="#editSetting"  data-name="<?= $sld->name; ?>" data-value="<?= $sld->value ;?>" data-id="<?= $sld->id;?>" >Edit</a></td>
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
	
<!--Add Setting-->	


<div class="modal fade" id="addSetting" role="dialog">
	<div class="modal-dialog modal-lg modal-full">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Add Setting</h4>
			</div>
			<div class="modal-body"> 
				<div class="tab-content"> 
					<div id="edtmediaadd" class="tab-pane fade in active">
						<div class="row"> 
							<div class="col-sm-12 ">
								<form class="form-submit" method="post" action="<?= site_url('/web-admin/settings/add_setting')?>">
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group" >
											<input type="text" name="name" class="form-control" placeholder="Name">
										</div>
									</div>
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group" >
											<input type="text" name="value" class="form-control" placeholder="Value">
										</div>
									</div> 
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group"> 
											<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
											<button type="submit" class="btn btn-success" style="width: 100%;"> <span class="btn-val"> Add Settings</span></button>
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
	



<!--Add Setting end -->	
	

	
<div class="modal fade" id="editSetting" role="dialog">
	<div class="modal-dialog modal-lg modal-full">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Update Settings</h4>
			</div>
			<div class="modal-body"> 
				<div class="tab-content"> 
					<div id="edtmediaadd" class="tab-pane fade in active">
						<div class="row"> 
							<div class="col-sm-12 ">
								<form class="form-submit" method="post" action="<?= site_url('/web-admin/settings/update_setting')?>">
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group" >
											<input type="text" name="edt_name" class="form-control" placeholder="Name">
										</div>
									</div>
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group" >
											<input type="text" name="edt_value" class="form-control" placeholder="Value">
										</div>
									</div> 
									<div class="row">
										<div class="col-md-12 col-sm-12 form-group"> 
											<input type="hidden" class="form-control" name="edt_id">
											<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
											<button type="submit" class="btn btn-success" style="width: 100%;"> <span class="btn-val">Update Settings</span></button>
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
<?php include('common/footer_script.php'); ?>
<?php include('common/footer.php'); ?>
<script>
  $( function() {
             
			$('.edit-setting').on('click',function(){
				var id = $(this).data('id');
				var name = $(this).data('name');
				var value = $(this).data('value');
				
				$('input[name=edt_id]').attr('value',id);
				$('input[name=edt_name]').attr('value',name);
				$('input[name=edt_value]').attr('value',value);
			});
			 
		});

</script>
</body>
</html>