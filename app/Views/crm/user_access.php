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
                                <h1>User Access</h1>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                    <div class="col-lg-6 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb float-end p-2">
                                    <li class="p-l-5"><a href="#">Dashboard</a></li>
                                    <li class="p-l-5"><a href="#">/</a></li>
                                    <li class="p-l-5"><a href="#">Home</a></li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                </div>
                <!-- /# row -->
                <section id="main-content">
                    <div class="card">
                        <div class="card-header">
							<form action="<?=site_url('crm/user/user_access');?>" method="get">
								<div class="row">
									<div class="col-md-4">
										<select class="form-control" name="user_id">
											<?php foreach($emp as $em){ ?>
												<option value="<?=data_encode($em->id);?>" <?php echo (($user_id==$em->id)?'selected':''); ?>><?=ucfirst($em->f_name);?></option>
											<?php } ?>
										</select>
									</div>
									<div class="col-md-4">
										<input type="submit" class="form-control btn btn-success" value="Fetch">
									</div>
									<?php if(in_array('1',$other_action)){ ?>
									<div class="col-md-4">
										<input type="button" class="form-control btn btn-success" data-bs-toggle="modal" data-bs-target="#addUser" value="Add New">
									</div>
									<?php } ?>
								</div>
							</form>
                        </div>
                        <div class="card-body">
							<div class="row">
                                <div class="col-md-6">
									<form class="form-submit" method="post" action="<?= site_url('crm/user/update_user_info'); ?>">
									<fieldset>
									<legend>User Information</legend>
										<div class="row form-group">
											<div class="col-md-6">
												<label>First Name</label>
												<input type="text" name="f_name" value="<?=$emp_info->f_name;?>" class="form-control">
											</div>
											<div class="col-md-6">
												<label>Last Name</label>
												<input type="text" name="l_name" value="<?=$emp_info->l_name;?>" class="form-control">
											</div>
										</div>
										<div class="row form-group">
											<div class="col-md-12">
												<label>Email ID</label>
												<input type="text" name="email" value="<?=$emp_info->email_id;?>" class="form-control">
											</div>
										</div>
										<div class="row form-group">
											<div class="col-md-6">
												<select name="type" class="form-control">
												<?php foreach($user_type as $ut){ ?>
													<option value="<?= $ut->user_key; ?>" <?= (($emp_info->type == $ut->user_key)?'selected':''); ?> ><?= $ut->name; ?></option>
												<?php } ?>
												</select>
											</div>
											<div class="col-md-6">
												<select name="status" class="form-control">
													<option value="A" <?= (($emp_info->status == "A")?'selected':''); ?> >Activate</option>
													<option value="D" <?= (($emp_info->status == "D")?'selected':''); ?> >Deactivate</option>
												</select>
											</div>
										</div>
										<div class="row form-group">
											<div class="col-md-12">
											<?php if(in_array('2',$other_action)){ ?>
												<input type="hidden" name="user_id" value="<?= $user_id; ?>">
												<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
												<button type="submit" class="btn btn-success form-control">Update</button>
											<?php } ?>
											</div>
										</div>
									</fieldset>
									</form>
									<div class="col-md-12">
										<h4>Change Password</h4>
										<hr>
										<form class="form-submit" method="post" action="<?= site_url('crm/user/update_user_password'); ?>">
											<div class="row form-group">
												<div class="col-md-12">
													<label>New Password</label>
													<input type="text" name="new_password" class="form-control">
												</div>
											</div>
											<div class="row form-group">
												<div class="col-md-12">
													<label>Confirm Password</label>
													<input type="text" name="con_password" class="form-control">
												</div>
											</div>
											<div class="row form-group">
												<div class="col-md-12">
												<?php if(in_array('2',$other_action)){ ?>
													<input type="hidden" name="user_id" value="<?= isset($user_id)?$user_id:''; ?>">
													<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
													<button type="submit" class="btn btn-success form-control">Update</button>
												<?php } ?>
												</div>
											</div>
										</form>
									</div>
							   </div>
                                <div class="col-md-6">
									<form class="form-submit" method="post" action="<?= site_url('crm/user/update_access'); ?>">
										<table class="table f-s-13">
											<?php
												//var_dump($menu);die();
											foreach($menu as $tbgroup => $submenu){ ?>
												<tr><th><i class="<?=$submenu['icon'];?>"></i></th><th colspan="2"><?=$tbgroup;?></th></tr>
												<?php 
													//print_r($submenu['icon']);die();
												
													foreach($submenu['menu'] as $name => $prop){ 
													$oa = explode(',',$prop['other_action']);
													?>
														<tr>
															<th><input type="checkbox" name="tab[]" value="<?=$prop['id'];?>" <?php echo ((isset($user_access[$prop['id']]) && $user_access[$prop['id']]['status']=='A')?'checked':''); ?> ></th>
															<th><?=$name;?></th>
															<td>
																<?php 
																if($oa[0] != null)
																{
																	$uaoa = array();
																	if(isset($user_access[$prop['id']]['other_action']))
																	{
																		$uaoa = explode(' ',$user_access[$prop['id']]['other_action']);
																	}
																	foreach($oa as $a){
																		$toa = explode('|',$a);
																		echo '<label><input type="checkbox" name="action['.$prop['id'].'][]" value="'.$toa[1].'" '.((in_array($toa[1],$uaoa)?'checked':'')).'> '.ucfirst($toa[0]).'</label> ';
																		
																	}
																}
																?>
															</td>
														</tr>
													<?php } ?>
											<?php } ?>
											<tr>
												<td colspan="3">
												<?php if(in_array('2',$other_action)){ ?>
													<input type="hidden" name="user_id" value="<?= $user_id; ?>">
													<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
													<button type="submit" class="btn btn-success form-control">Update</button>
												<?php } ?>
												</td>
											</tr>
										</table>
									</form>
                                </div>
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

<div class="modal fade" id="addUser" role="dialog">
	<div class="modal-dialog modal-lg modal-full">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title">Add User</h4>
				<button type="button" class="close" data-bs-dismiss="modal">&times;</button>
			</div>
			<div class="modal-body">
				<div class="tab-content">
					<form class="form-submit" method="post" action="<?= site_url('crm/user/add_user_info')?>">
						<div class="row">
							<div class="col-md-6 col-sm-12 form-group" >
								<label>First Name</label>
								<input type="text" name="f_name" class="form-control" placeholder="First Name">
							</div>
							<div class="col-md-6 col-sm-12 form-group" >
								<label>Last Name</label>
								<input type="text" name="l_name" class="form-control" placeholder="Last Name">
							</div>
						</div>
						<div class="row">
							<div class="col-md-6 col-sm-12 form-group ">
								<label>Type</label>
								<select name="type" class="form-control">
								<?php foreach($user_type as $key => $obj){ ?>
									<option value="<?=$obj->user_key;?>"><?=strtoupper($obj->name);?></option>
								<?php } ?>
								</select>
							</div>
							<div class="col-md-6 col-sm-12 form-group ">
								<label>Email ID</label>
								<input type="email" name="email" class="form-control" placeholder="Email-ID">
							</div>
						</div>
						<div class="row">
							<div class="col-md-6 col-sm-12 form-group" >
								<label>Password</label>
								<input type="text" name="password" class="form-control" placeholder="Password">
							</div>
							<div class="col-md-6 col-sm-12 form-group" >
								<label>Confirm Password</label>
								<input type="text" name="confirm" class="form-control" placeholder="Confirm Password">
							</div>
						</div>
						<div class="row">
							<div class="col-md-12 col-sm-12 form-group">
								<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
								<button type="submit" class="btn btn-success form-control">Add User</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
    </div>
</div>
<!--End Add Home Slide-->
<?php include('common/footer_script.php');?>
</body>
</html>