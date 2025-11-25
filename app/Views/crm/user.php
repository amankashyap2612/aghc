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
                                <h1>User</h1>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                    <div class="col-lg-6 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb pull-right p-2">
                                    <li class="p-l-5"><a href="#">Dashboard</a></li>
                                    <li class="p-l-5"><a href="#">/</a></li>
                                    <li class="p-l-5"><a href="#">User</a></li>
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
							<form action="<?=site_url('crm/user');?>" method="post">
								<div class="row">
									<div class="col-md-6">
										<select class="form-control" name="status">
											<option value="A" <?php echo (('A'==$status)?'selected':''); ?>>Activated</option>
											<option value="D" <?php echo (('D'==$status)?'selected':''); ?>>Deactivated</option>
										</select>
									</div>
									<div class="col-md-3">
										<input type="submit" class="form-control btn btn-success" value="Fetch">
									</div>
									<div class="col-md-3">
									<?php if(in_array('1',$other_action)){ ?>
										<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
										<input type="button" class="form-control btn btn-success" data-bs-toggle="modal" data-bs-target="#addUser" value="Add New">
									<?php } ?>
									</div>
								</div>
							</form>
                        </div>
                        <div class="card-body">
							<table class="table f-s-13">
                                <thead>
                                    <tr>
                                        <th>S.no</th>
                                        <th>Name</th>
                                        <th>Email_ID</th>
                                        <th>Type</th>
										<th>CreateAT</th>
										<th>LastUpdate</th>
										<th>UpdateBy</th>
                                        <th>Edit</th>
                                    </tr>
                                </thead>
								<tbody>
									<?php $i=1; foreach($emp as $em){ ?>
									<tr>
                                        <td><?=$i++;?></td>
                                        <td><?=$em->f_name;?></td>
                                        <td><?=$em->email_id;?></td>
                                        <td><?= strtoupper($user_type[$em->type]->name); ?></td>
										<td><?= date('Y-m-d H:i:s',strtotime($em->create_time)); ?></td>
										<td><?= date('Y-m-d H:i:s',strtotime($em->update_time)); ?></td>
										<td><?=$user_info[$em->update_by]->f_name;?></td>
                                        <td>
										<?php if(in_array('3',$other_action)){ ?>
											<a href="<?=site_url("crm/user/user_access");?>?user_id=<?=data_encode($em->id);?>"><i class="fa fa-eye" aria-hidden="true"></i></a>
										<?php } ?>
										</td>
                                    </tr>
									<?php } ?>
								</tbody>
							</table>
							<div class="m-t-10 text-center"></div>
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