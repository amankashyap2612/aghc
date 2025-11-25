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
                                <h1>User Query</h1>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                    <div class="col-lg-6 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Dashboard</a></li>
                                    <li class="active">User Query</li>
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
									<form action="<?=site_url('web-admin/contact');?>" method="post">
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
                                        <th>S.no</th>
                                        <th>Name</th>
                                        <th>Email_ID</th>
                                        <th>Country</th>
                                        <th>City</th>
                                        <th>Contact</th>
                                        <th>Purpose</th>
                                        <th>Message</th>
                                        <th>Insert Time</th>
                                        <th>System Info</th>
                                        <th>I.P Address</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
								<tbody>
									<?php $i=1; foreach($emp as $em){ ?>
									<tr>
                                        <td><?=$i++;?></td>
                                        <td><?=$em->name;?></td>
                                        <td><textarea readonly ><?=$em->email_id;?></textarea></td>
                                        <td><?=$em->country;?></td>
                                        <td><?=$em->city;?></td>
                                        <td><?=$em->contact;?></td>
                                        <td><?=$em->purpose;?></td>
                                        <td><textarea readonly ><?=$em->message;?></textarea></td>
										<td><?=$em->insert_time;?></td> 
										<td><textarea readonly ><?=$em->system_info;?></textarea></td> 
										<td><?=$em->ip_address;?></td> 
										<td id="slide-<?=$em->id?>"><?= ($em->status == 'D')?'<a href="#" data-src="'.site_url('web-admin/form/change-contact-form-status').'" data-id="'.$em->id.'" data-status="'.$em->status.'" class="change-status badge badge-primary">ACTIVE</a>':'<a href="#" data-src="'.site_url('web-admin/form/change-contact-form-status').'"data-id="'.$em->id.'" data-status="'.$em->status.'" class="change-status badge badge-danger">DEACTIVE</a>'; ?></td>
                                        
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
<?php include('common/footer_script.php');?>
<?php include('common/footer.php');?>

</body>
</html>