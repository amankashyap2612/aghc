<!DOCTYPE html>
<html lang="en">
<head>
<?php include('common/header_script.php');?>
<style>
.logs-details{
	height: 300px;
}
.modal-header .close{
    border: none;
    background-color: azure;
}
.modal-header h4.modal-title{
	font-size: 18px;
}
.modal-header{
	padding: 10px;
    background-color: azure;
}
.accordion-button p {
	color:#fff;
}
.accordion-button:not(.collapsed)::after,
.accordion-button::after {
  background-image: unset !important;
}
#errorContainer {
	position: fixed;
	top: 80px; 
	right: -500px; 
	color: white; 
	opacity:0.9;
	padding: 10px;
	transition: right 0.3s;
}
#errorContainer p{
	opacity:1;
	color:red;
}
.rating {
            unicode-bidi: bidi-override;
            direction: rtl;
            text-align: center;
        }

        .rating > span {
            display: inline-block;
            position: relative;
            font-size: 54px; /* Adjust the font size to make stars larger */
            margin-right: 50px; /* Add spacing between stars */
            cursor: pointer; /* Add cursor pointer for hover effect */
        }

        .rating > span:before {
            content: "\2605";
            position: absolute;
        }

        .rating > span:not(.selected):before {
            color: #ccc;
        }

        .rating > span.selected:before {
            color: gold;
        }
		
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }

        th {
            background-color: #f2f2f2;
        }

        .total {
            font-weight: bold;
        }
		
</style>
</head>
<body>
    <?php include('common/side.php'); ?>
    <!-- /# sidebar -->
    <?php include('common/header.php'); ?>
    <div class="content-wrap">
        <div class="main">
            <div class="container-fluid">
               <div class="row">
			<div class="m-t-10 text-center"></div>
                   <!--  <div class="col-lg-6 p-r-0 title-margin-right">
                        <div class="page-header">
                            <div class="page-title">
                                <h1>Client</h1>
                            </div>
                        </div>
                    </div> -->
                    <!-- /# column -->
                   <!-- <div class="col-lg-6 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb pull-right p-2">
                                    <li class="p-l-5"><a href="#">Dashboard</a></li>
                                    <li class="p-l-5"><a href="#">/</a></li>
                                    <li class="p-l-5"><a href="#">User</a></li>
                                </ol>
                            </div>
                        </div>
                    </div>-->
                    <!-- /# column -->
               </div> 
                <!-- /# row -->
                <section id="main-content">
                    <div class="card">
						<div class="card-header">
							<div class="row">
								<div class="col-md-8">
									<input class="form-control" id="search_client" name="search" placeholder="Mobile Number / Name / Email Address">
								</div>
								<div class="col-md-4">
								<?php if(in_array('1',$other_action)){ ?>
									<button type="button" class="form-control btn btn-success" data-bs-toggle="modal" data-bs-target="#addObject">Add New</button>
								<?php } ?>
								</div>
							</div>
                        </div>
                        <div class="card-body bg-light m-t-5">
							<div class="row  p-5">
								<div class="col-md-12 border-end border-info">
									<h3 class="fs-6">Client Details</h3>
									<ul class="nav nav-tabs" id="tools" role="tablist">
										<li class="nav-item" role="presentation">
											<button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">Profile</button>
										</li>
										<li class="nav-item" role="presentation">
											<button class="nav-link" id="query-tab" data-bs-toggle="tab" data-bs-target="#query" type="button" role="tab" aria-controls="query" aria-selected="true">Query</button>
										</li>
										<li class="nav-item" role="presentation">
											<button class="nav-link" id="member-tab" data-bs-toggle="tab" data-bs-target="#member" type="button" role="tab" aria-controls="member" aria-selected="false">Member</button>
										</li>
										<li class="nav-item" role="presentation">
											<button class="nav-link" id="expense-tab" data-bs-toggle="tab" data-bs-target="#expense" type="button" role="tab" aria-controls="expense" aria-selected="false">Expense</button>
										</li>
										<li class="nav-item" role="presentation">
											<button class="nav-link" id="document-tab" data-bs-toggle="tab" data-bs-target="#document" type="button" role="tab" aria-controls="document" aria-selected="false">Documents Links</button>
										</li>
										<li class="nav-item" role="presentation">
											<button class="nav-link" id="remarks-tab" data-bs-toggle="tab" data-bs-target="#remarks" type="button" role="tab" aria-controls="remark" aria-selected="false">Remarks</button>
										</li>
									</ul>
									
									<div class="tab-content bg-white " style="height:400px;" id="myTabContent" >
										<div class="tab-pane fade show active p-2" id="profile" role="tabpanel" aria-labelledby="profile-tab" style="height:370px;">
											<p>Name <span class="float-end" id="client_name"></span></p>
											<p>Email <span class="float-end" id="client_email"></span></p>
											<p>Contact <span class="float-end" id="client_contact"></span></p>
											<p>Country <span class="float-end" id="client_country"></span></p>
											<p>Rating <span class="float-end" id="client_rating"></span></p>
											<p>Give Rating <span class="float-end" id="give_rating"></span></p>
										</div>
										<div class="tab-pane fade" id="query" role="tabpanel" aria-labelledby="query-tab" style="height:370px;">
											<div class="accordion" id="accordionExample" style="height:350px;overflow:scroll;overflow-x: hidden;">		
											<!-- FOR QUERY -->
											</div>
										</div>
										<div class="tab-pane fade" id="member" role="tabpanel" aria-labelledby="member-tab" style="height:370px;">
											<div class="col-md-12" id="member-div" style="height:350px;overflow:scroll;overflow-x: hidden;">
											<!-- FOR MEMBER-->
											</div>
										</div>
										<div class="tab-pane fade" id="expense" role="tabpanel" aria-labelledby="expense-tab" style="height:370px;">
											<div class="col-md-12" id="expense-div" style="height:350px;overflow:scroll;overflow-x: hidden;">
											<!-- FOR Expense -->
											<select name="q_unique_id" class="form-control unique_id" id="q_unique_id">
												<option value="">Choose Queries IDs</option>
											</select>
											
											<table>
												<thead>
													<tr>
														<th>Expense Date</th>
														<th>Expense Type</th>
														<th>Client With Members</th>
														<th>Debit (DR)</th>
														<th>Credit (CR)</th>
													</tr>
												</thead>
												<tbody id="expense-tbody">
													
													<!-- Add more rows for additional expenses -->
												</tbody>
												<tfoot>
													<tr class="total">
														<td colspan="3" style="text-align: center;"> Total </td>
														<td id= "dr-total" style="text-align: center;"></td>
														<td id ="cr-total" style="text-align: center;"></td>
													</tr>
													<tr class="total">
														<td colspan="3" style="text-align: center;"> Profit / Loss </td>
														<td colspan="2" id ="profit_loss" style="text-align: center;"></td>
													</tr>
												</tfoot>
											</table>
											
											</div>
										</div>
										<div class="tab-pane fade" id="document" role="tabpanel" aria-labelledby="document-tab" style="height:370px;">
											<div class="col-md-12" id="alertDocument" style="height:350px;overflow:scroll;overflow-x: hidden;">
											<!-- FOR Links  -->
											</div>
										</div>
										<div class="tab-pane fade" id="remarks" role="tabpanel" aria-labelledby="remarks-tab" style="height:370px;">
											<div class="col-md-12" id="alertContainer" style="height:320px;overflow:scroll;overflow-x: hidden;">
										<!-- FOR REMARK -->
									
											</div>		
										<form  id="RemarkForm" method="post" action="<?= site_url('crm/client/add_remark')?>">
											<div class="row" >
												<div class="col-md-4 col-sm-12 form-group" >
													<select name="q_id" class="form-control unique_id">
														<option value="">Queries IDs</option>
														
													</select>
												</div>
												<div class="col-md-6 p-0 p-l-6">
													<input type="text" class="form-control" placeholder="remark" name="send_remark" autocomplete="off">
												</div>
												<div class="col-md-2 p-0 p-r-6">
												<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
												<input class="c_id" type="hidden" name="c_id" value="">
													<button type="submit" class="form-control btn btn-primary" id="remark-btn"><i class="fa fa-paper-plane" aria-hidden="true"></i></button>
												</div>
											</div>
										</form>	
										</div>
										<div class="m-t-15 text-center"></div>
										<div class="row">
											<div class="col-md-3">
												<button type="button" class="btn btn-primary form-control" data-bs-toggle="modal" data-bs-target="#addQuery">Add Query</button>
											</div>
											<div class="col-md-3">
												<button type="button" class="btn btn-success form-control" data-bs-toggle="modal" data-bs-target="#addMember">Add Member</button>
											</div>
											<div class="col-md-3">
												<button type="button" class="btn btn-danger form-control" data-bs-toggle="modal" data-bs-target="#addExpense">Add Expense</button>
											</div>
											<div class="col-md-3">
											<!--<a id="doc-show" href="" target="">-->
											<button type="button" id="document-btn" class="btn btn-warning form-control" data-bs-toggle="modal" data-bs-target="">Add/View Doc.</button>
											<!--</a>-->
											</div>
										</div>
									</div>
						
								</div>
								<!--<div class="col-md-4">
									<h3 class="fs-6">Last Activity</h3>
									<div class="bg-white logs-details" id="alertContainer" style="overflow:scroll;">
										 FOR REMARK 
									
									</div>
									<form  id="RemarkForm" method="post" action="<?= site_url('crm/client/add_remark')?>">
										<div class="row">
											<div class="col-md-10 p-0 p-l-6">
												<input type="text" class="form-control" placeholder="remark" name="send_remark" autocomplete="off">
											</div>
											<div class="col-md-2 p-0 p-r-6">
											<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
											<input class="c_id" type="hidden" name="c_id" value="">
												<button type="submit" class="form-control btn btn-primary" id="remark-btn"><i class="fa fa-paper-plane" aria-hidden="true"></i></button>
											</div>
										</div>
									</form>
								</div>-->
							</div>
							<div class="m-t-10 text-center"></div> 
                        </div>
                    </div>
                   <!-- <div class="row">
                        <div class="col-lg-12">
                            <div class="footer">
                                <p>This page was generated on <span id="date-time"><?= date('h:i a, d M Y')?>. </span> <a href="#" class="page-refresh">Refresh Page</a></p>
                            </div>
                        </div>
                    </div> -->
                </section>
            </div>
        </div>
    </div>
  <!--add slider-->
<div class="modal fade modal-lg" id="addObject" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title">Create Client</h4>
				<button type="button" class="close" data-bs-dismiss="modal">&times;</button>
			</div>
			<div class="modal-body">
				<form class="form-submit" method="post" action="<?= site_url('crm/client/add_client')?>">
					<div class="row">
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Country</p>
							<select name="country" class="form-control">
								<option value="">Choose Country</option>
								<?php foreach($countries as $obj){ ?>
								<option value="<?=$obj->id;?>" data-code="<?=$obj->phonecode;?>"><?=$obj->name;?></option>
								<?php } ?>
							</select>
						</div>
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Client Name(Not patient name)</p>
							<input type="text" name="c_name" class="form-control" placeholder="Client Name">
						</div>
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Email Address</p>
							<input type="text" name="email" class="form-control" placeholder="Email Address">
						</div>
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Code</p>
							<input type="text" name="country_code" class="form-control" placeholder="XXXX" Readonly>
						</div>
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Contact Number(M)</p>
							<input type="text" name="contact_number" class="form-control" placeholder="Mobile Number">
						</div>
						<div class="col-md-4 col-sm-12 form-group" >
							<p>DOB</p>
							<input type="date" name="dob" class="form-control datepicker" placeholder="DOB">
						</div>
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Marriage Date</p>
							<input type="date" name="marriage" class="form-control datepicker" placeholder="DOB">
						</div>
						<div class="col-md-12 col-sm-12 form-group">
							<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
							<button type="submit" class="btn btn-success form-control m-t-40">Create Client</button>
						</div>
					</div>
				</form>
			</div>
		</div>
    </div>
</div>

<div class="modal fade modal-lg" id="addQuery" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title">Add Query</h4>
				<button type="button" class="close" data-bs-dismiss="modal">&times;</button>
			</div>
			<div class="modal-body">
				<form id="QueryForm" method="post" action="<?= site_url('crm/client/add_query'); ?>">
					<div class="row">
						<div class="col-md-6 col-sm-12 form-group" >
							<p>Hospitals category</p>
							<select name="hospital_cat" class="form-control change-stream" data-change="hospital">
								<option value="">Choose hospitals</option>
								<?php foreach($hospitals as $obj){ ?>
								<option value="<?=$obj->id;?>" data-code="<?=$obj->name;?>"><?=$obj->name;?></option>
								<?php } ?>
							</select>
						</div>
						<div class="col-md-6 form-group">
							<label>Hospitals</label>
							<select class="form-control" name="hospital">
								<option value="">Select</option>
							</select>
						</div>
					</div>
					<div class="row">
						<div class="col-6 form-group">
							<div class="col-sm-12">
							<label>Members</label>
								<select name="members[]"  class="form-control   select-1"   multiple="multiple">
									<option value="" >Select Sector </option>
								</select>
							</div>
						</div>
						<div class="col-md-6 col-sm-12 form-group" >
							<p>Remark</p>
							<input type="text" name="remark" class="form-control" placeholder="Remark">
						</div>
					</div>
					<div class="row">
						<div class="col-md-12 col-sm-12 form-group">
							<input class="c_id" type="hidden" name="c_id" value="">
							<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
							<button type="submit" class="btn btn-success form-control m-t-40">Add Query</button>
						</div>
					</div>
				</form>
			</div>
		</div>
    </div>
</div>
<div class="modal fade modal-lg" id="addMember" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title">Add Member</h4>
				<button type="button" class="close" data-bs-dismiss="modal">&times;</button>
			</div>
			<div class="modal-body">
				<form id="MemberForm" method="post" action="<?= site_url('crm/client/add_member'); ?>">
					<div class="row">
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Country</p>
							<select name="country" class="form-control">
								<option value="">Choose Country</option>
								<?php foreach($countries as $obj){ ?>
								<option value="<?=$obj->id;?>" data-code="<?=$obj->phonecode;?>"><?=$obj->name;?></option>
								<?php } ?>
							</select>
						</div>
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Member Name(Not patient name)</p>
							<input type="text" name="m_name" class="form-control" placeholder="Member Name">
						</div>
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Email Address</p>
							<input type="text" name="email" class="form-control" placeholder="Email Address">
						</div>
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Code</p>
							<input type="text" name="country_code" class="form-control" placeholder="XXXX" Readonly>
						</div>
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Contact Number(M)</p>
							<input type="text" name="contact_number" class="form-control" placeholder="Mobile Number">
						</div>
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Relation</p>
							<select name="relation" class="form-control">
								<option value="">Choose Relation</option>
								<option value="parents">Parents</option>
								<option value="grand_parents">Grand Parents</option>
								<option value="son">Son</option>
								<option value="daughter">Daughter</option>
								<option value="sister">Sister</option>
								<option value="husband">Husband</option>
								<option value="wife">Wife</option>
								<option value="brother">Brother</option>
								<option value="cousin">Cousin</option>
								<option value="friend">Friend</option>
								<option value="nephew">Nephew</option>
								<option value="uncle">Uncle</option>
								<option value="aunty">Aunty</option>
							</select>
						</div>
						<div class="col-md-12 col-sm-12 form-group">
							<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
							<input class="c_id" type="hidden" name="c_id" value="">
							<button type="submit" class="btn btn-success form-control m-t-40">Create Member</button>
						</div>
					</div>
				</form>
			</div>
		</div>
    </div>
</div>
<div class="modal fade modal-lg" id="addExpense" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title">Add Expense</h4>
				<button type="button" class="close" data-bs-dismiss="modal">&times;</button>
			</div>
			<div class="modal-body">
				<form id="ExpenseForm" method="post" action="<?= site_url('crm/client/add_expense'); ?>">
				<div class="row">
					<div class="col-md-6 col-sm-12 form-group" >
						<p>Queries</p>
						<select name="q_id" class="form-control unique_id" id="unique_id" data-change="total_member">
							<option value="">Queries IDs</option>
							
						</select>
					</div>
					<div class="col-md-6 col-sm-12 form-group" >
						<p>Total Members With Client</p>
						<input type="number" name="total_member" class="form-control" placeholder="Total" readonly>
					</div>
				</div>
					<div class="row">
						<div class="col-md-6 col-sm-12 form-group" >
							<p>Type</p>
							<select name="expense_type" class="form-control">
								<option value="">Expense Type</option>
								<?php foreach($exp_type as $obj){ ?>
								<option value="<?=$obj->id;?>"><?=$obj->name;?></option>
								<?php } ?>
							</select>
						</div>
						<div class="col-md-6 col-sm-12 form-group" >
							<p>Stage</p>
							<select name="stage" class="form-control">
								<option value="">-- Select --</option>
								<option value="Dr">Dr.</option>
								<option value="Cr">Cr.</option>
							</select>
						</div>
						<div class="col-md-6 col-sm-12 form-group" >
							<p>Amount</p>
							<input type="number" name="amt" class="form-control" placeholder="Amount">
						</div>
						<div class="col-md-6 col-sm-12 form-group" >
							<p>Date of Expense</p>
							<input type="date" name="doe" class="form-control" placeholder="Date of Expense">
						</div>
						<div class="col-md-12 col-sm-12 form-group">
							<input class="c_id" type="hidden" name="c_id" value="">
							<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
							<button type="submit" class="btn btn-success form-control m-t-40">Add Expense</button>
						</div>
					</div>
				</form>
			</div>
		</div>
    </div>
</div>
<div class="modal fade modal-lg" id="addDocu" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title">Add Document</h4>
				<button type="button" class="close" data-bs-dismiss="modal">&times;</button>
			</div>
			<div class="modal-body">
				<form id="DocForm" method="post" action="<?= site_url('crm/client/add_view_document'); ?>">
					<div class="row">
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Queries IDs</p>
							<select name="q_id" class="form-control unique_id">
								<option value="">Queries IDs</option>
								
							</select>
						</div>
						<div class="col-md-8 col-sm-12 form-group" >
							<p>Link</p>
							<input type="text" name="link" class="form-control" placeholder="Document Link">
						</div>
						<div class="col-md-12 col-sm-12 form-group">
							<input class="c_id" type="hidden" name="c_id" value="">
							<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
							<button type="submit" class="btn btn-success form-control m-t-40">Add Link</button>
						</div>
					</div>
				</form>
			</div>
		</div>
    </div>
</div>
<div class="modal fade modal-lg" id="statuschange" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title">Change Status</h4>
				<button type="button" class="close" data-bs-dismiss="modal">&times;</button>
			</div>
			<div class="modal-body">
				<form id="ChangeStatus" method="post" action="<?= site_url('crm/client/change_Status'); ?>">
					<div class="row">
						<div class="col-md-6 col-sm-12 form-group" >
							<p>Status</p>
							<select name="edit_status" class="form-control">
								<option value="">Status Type</option>
								<option value="N">New</option>
								<option value="F">FollowUp</option>
								<option value="C">Confirm</option>
								<option value="O">On Going</option>
								<option value="S">Successed</option>
								<option value="R">Reject</option>
							</select>
						</div>
						<div class="col-md-6 col-sm-12 form-group">
							<input class="c_id" type="hidden" name="c_id" value="">
							<input id="edit_q_id" type="hidden" name="edit_q_id" value="">
							<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
							<button type="submit" class="btn btn-success form-control m-t-40">Change</button>
						</div>
					</div>
				</form>
			</div>
		</div>
    </div>
</div>
<div class="modal fade modal-lg" id="editMember" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title">Edit Member</h4>
				<button type="button" class="close" data-bs-dismiss="modal">&times;</button>
			</div>
			<div class="modal-body">
				<form id="editMemberForm" method="post" action="<?= site_url('crm/client/update_member'); ?>">
					<div class="row">
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Country</p>
							<select name="edit_country" class="form-control">
								<option value="">Choose Country</option>
								<?php foreach($countries as $obj){ ?>
								<option value="<?=$obj->id;?>" data-code="<?=$obj->phonecode;?>"><?=$obj->name;?></option>
								<?php } ?>
							</select>
						</div>
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Member Name(Not patient name)</p>
							<input type="text" name="edit_m_name" class="form-control" placeholder="Member Name">
						</div>
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Email Address</p>
							<input type="text" name="edit_email" class="form-control" placeholder="Email Address">
						</div>
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Code</p>
							<input type="text" name="edit_country_code" class="form-control" placeholder="XXXX" Readonly>
						</div>
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Contact Number(M)</p>
							<input type="text" name="edit_contact_number" class="form-control" placeholder="Mobile Number">
						</div>
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Relation</p>
							<select name="edit_relation" class="form-control">
								<option value="">Choose Relation</option>
								<option value="parents">Parents</option>
								<option value="grand_parents">Grand Parents</option>
								<option value="son">Son</option>
								<option value="daughter">Daughter</option>
								<option value="sister">Sister</option>
								<option value="husband">Husband</option>
								<option value="wife">Wife</option>
								<option value="brother">Brother</option>
								<option value="cousin">Cousin</option>
								<option value="friend">Friend</option>
								<option value="nephew">Nephew</option>
								<option value="uncle">Uncle</option>
								<option value="aunty">Aunty</option>
							</select>
						</div>
						<div class="col-md-12 col-sm-12 form-group">
							<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
							<input class="c_id" type="hidden" name="c_id" value="">
							<input class="edit_m_id" type="hidden" name="edit_m_id" value="">
							<button type="submit" class="btn btn-success form-control m-t-40">Update Member</button>
						</div>
					</div>
				</form>
			</div>
		</div>
    </div>
</div>
<div class="modal fade modal-lg" id="GiveRating" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title">Give Your Rating</h4>
				<button type="button" class="close" data-bs-dismiss="modal">&times;</button>
			</div>
			<div class="modal-body">
			<form id="RatingForm" method="post" action="<?= site_url('crm/client/rating'); ?>">
				<div class="row">
					<div class="col-md-12 col-sm-12 form-group" >
						<div class="rating">
							<span class="star"></span>
							<span class="star"></span>
							<span class="star"></span>
							<span class="star"></span>
							<span class="star"></span>
						</div>
					</div>
					<div class="m-t-20" id="selectedRating"></div>
					<div class="col-md-12 col-sm-12 form-group">
						<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?=csrf_hash(); ?>">
						<input class="c_id" type="hidden" name="c_id" value="">
						<input id="selectedRating" type="hidden" name="rating" value="">
						<button type="submit" class="btn btn-success form-control m-t-40">Submit</button>
					</div>
				</div>
			</form>
			</div>
		</div>
    </div>
</div>
<div class="alert alert-danger" id="errorContainer" role="alert">
 
</div>
<!--End Add Home Slide-->
<?php include('common/footer_script.php');?>

<script>
$(function() {
	
	 $(".select-1").select2({
	placeholder: "Select Multiple Members"
});
			$(".change-stream").on("change",function(){
				var stream = $(this).val();
				var change = $(this).data('change');
				$.ajax({
					type: "POST",
					url: "<?= site_url('crm/client/catch_rank_from_stream'); ?>",
					data: {stream:this.value,[csrf_token]:csrf_hash},
					dataType: 'json',
					cache: false,
					success: function(result){
							update_token2(result);
							$('input[name='+ csrf_token +']').attr('value',csrf_hash);
							var ranks = "<option value=''>All</option>";
							$.each(result.hos,function(key,val){
								ranks = ranks+"<option value='"+val.id+"'>"+val.name+" ("+ val.address +") </option>";
							});
							$("select[name='"+change+"']").html(ranks);
					},
					error: function (xhr, status, error) {
					console.log(error);
				}
				});
			});
			
			// total member for expense by unique queries id
			$("#unique_id").on("change",function(){
				var q_id = $(this).val();
				var change = $(this).data('change');
				$.ajax({
					type: "POST",
					url: "<?= site_url('crm/client/catch_total_members'); ?>",
					data: {q_id:this.value,[csrf_token]:csrf_hash},
					dataType: 'json',
					cache: false,
					success: function(result){
							update_token2(result);
							$('input[name='+ csrf_token +']').attr('value',csrf_hash);
							console.log(result.totalMembers);
							//var ranks = "<option value='"+result.totalMembers+"'>"+result.totalMembers+"</option>";
							//console.log(change);
							//console.log(ranks);
							// $.each(result.totalMembers,function(key,val){
								// ranks = ranks+"<option value='"+val.id+"'>"+val.name+" ("+ val.address +") </option>";
							// });
							$("input[name='"+change+"']").attr('value',result.totalMembers);
					},
					error: function (xhr, status, error) {
					console.log(error);
				}
				});
			});
			
			$("#q_unique_id").on("change",function(){
				var alert_expense = $('#expense-tbody'); // to remove exp for another client
				alert_expense.empty();
				var q_id = $(this).val();
				var change = $(this).data('change');
				$.ajax({
					type: "POST",
					url: "<?= site_url('crm/client/catch_expense_details'); ?>",
					data: {q_id:this.value,[csrf_token]:csrf_hash},
					dataType: 'json',
					cache: false,
					success: function(result){
							update_token2(result);
							$('input[name='+ csrf_token +']').attr('value',csrf_hash);
							console.log(result.expense_result);
							print_expense(result.expense_result,result.exp_type_name,result.drTotal,result.crTotal);
							$("input[name='"+change+"']").attr('value',result.totalMembers);
							
					},
					error: function (xhr, status, error) {
					console.log(error);
				}
				});
			});

	         $(".star").click(function() {
                // Deselect all stars
                $(".star").removeClass("selected");

                // Select the clicked star and all stars to its right
                $(this).addClass("selected");
                var $nextStars = $(this).nextAll(".star");
                $nextStars.addClass("selected");

                // Count and display the selected stars
                var selectedStars = $(".star.selected").length;
                // $("#selectedRating").text(selectedStars);
				$("input[name=rating]").attr("value","+"+selectedStars);
            });
			
			$('#RatingForm').submit(function (event) {
			event.preventDefault(); 
			var formData = $(this).serialize();
			$.ajax({
				type: 'POST',
				url: $(this).attr('action'),
				data: formData,
				dataType: 'json', 
				success: function (response) {
					if (response.success) {
						
						print_remarks(response.remarks_data);
						
						  $('#RatingForm')[0].reset();
						  
						  $('#GiveRating').modal('hide');
					} else {
						for (var key in response.error.message) {
						$('#errorContainer').append('<p>'+response.error.message[key]+'</p>').animate({ right: '50px' }, 300);
						}
						setTimeout(hideErrorContainer, 2000);
					}
				},
				error: function (xhr, status, error) {
					console.error(error);
				}
			});
		});
			
	// drag remarks
				
			var isDragging = false;
			var startScrollLeft = 0;
			var startScrollTop = 0;
			var startX = 0;
			var startY = 0;

			$("#alertContainer").on("mousedown", function(event) {
				isDragging = true;
				startX = event.clientX;
				startY = event.clientY;
				startScrollLeft = $(this).scrollLeft();
				startScrollTop = $(this).scrollTop();
				
				// Prevent text selection during drag
				$(this).css("user-select", "none");
			});

			$(document).on("mousemove", function(event) {
				if (isDragging) {
					var deltaX = event.clientX - startX;
					var deltaY = event.clientY - startY;

					$("#alertContainer").scrollLeft(startScrollLeft - deltaX);
					$("#alertContainer").scrollTop(startScrollTop - deltaY);
				}
			});

			$(document).on("mouseup", function() {
				if (isDragging) {
					isDragging = false;
					$("#alertContainer").css("user-select", ""); // Restore text selection
				}
			});
	// end drag remarks

	$("select[name=country]").on("change",function(){
		var id = $(this).find(":selected").data("code");
		$("input[name=country_code]").attr("value","+"+id);
	});
	$("select[name=edit_country]").on("change",function(){
		var id = $(this).find(":selected").data("code");
		$("input[name=edit_country_code]").attr("value","+"+id);
	});
	$('#search_client').autocomplete({
		source: function( request, response ) {
			$.ajax({
				type: "POST",
				url: "<?=site_url('crm/client/catch_client_info');?>",
				dataType: "json",
				data: {details:request.term,[csrf_token]:csrf_hash},
				cache: false,
				success: function( data ) {
					update_token2(data);
					$('input[name='+ csrf_token +']').attr('value',csrf_hash);
					// console.log(data);				
					response( $.map( data.result, function( item,index) {
						var r_name = data.name;
						var country = data.country_name;
						return {
							label: item.type+' | '+item.name+' | '+item.email+' | '+item.mobile_number,
							value: item.type+' | '+item.name+' | '+item.email+' | '+item.mobile_number,
							item_id: item.id,
							item_name: item.name,
							item_email: item.email,
							item_contact: item.mobile_number,
							// item_rating: item.rating,
							item_country: country[item.id],
						};
					}));
				}
			});
		},
		minLength: 3,
		select: function( event, ui ) 
		{
			var label = ui.item.label;
			var value = ui.item.value;
			var itemid = ui.item.item_id;
			var name = ui.item.item_name;
			var email = ui.item.item_email;
			var contact = ui.item.item_contact;
			var rating = ui.item.item_rating;
			var country = ui.item.item_country;
			$(".c_id").attr('value',itemid);
			//$(".change-status").attr('data-c_id',itemid);
			$("#client_id").html(itemid);
			$("#client_name").html(name);
			$("#client_email").html(email);
			$("#client_contact").html(contact);
			$("#client_country").html(country);
			// $("#client_rating").html(rating+"/10");
			$("#give_rating").html("<button type='button' class='btn btn-warning' data-bs-toggle='modal' data-bs-target='#GiveRating'><i class='fa fa-star'></i></button>");

			var alert_r = $('#alertContainer'); // to remove remark for another client
			alert_r.empty();
			var alert_doc = $('#alertDocument'); // to remove doc for another client
			alert_doc.empty();
			var alert_member = $('#member-div'); // to remove member for another client
			alert_member.empty();
			var alert_expense = $('#expense-tbody'); // to remove exp for another client
			alert_expense.empty();
			var dr_total = $('#dr-total');
			dr_total.empty();
			var cr_total = $('#cr-total');
			cr_total.empty();
			var profit_loss = $('#profit_loss');
			profit_loss.empty();
			var accordionContainer = $("#accordionExample"); // to remove queries for another client
			accordionContainer.empty();
			var memberSelect = $(".select-1"); // to remove memberSelect for another client
			memberSelect.empty();
			var unique_id = $(".unique_id"); // to remove queries unique' for another client
			unique_id.empty();

				$.ajax({
				type: "POST",
				url: "<?=site_url('crm/client/catch_client_data');?>",
				dataType: "json",			
				data: { item_id: itemid,[csrf_token]:csrf_hash },
				cache: false,
				success: function(data) {
					update_token2(data);
					$('input[name='+ csrf_token +']').attr('value',csrf_hash);
						var hospitalName = data.q_hospital;
						var hospitalAddress = data.q_hospital_add;
						var MmemberCountry = data.country_name;
						var c_AvgRating = data.average_rating;
						var Exp_type = data.exp_type_name;
						print_remarks(data.remark_result);
						print_links(data.doc_creater,data.link_result,itemid);
						query_print(data.q_result,data.q_creater,hospitalName,hospitalAddress);
						print_members(data.member_result,name,MmemberCountry);
						print_query_memberList(data.member_result);
						//print_expense(data.expense_result,Exp_type,data.drTotal,data.crTotal);
						print_query_UniqueId(data.q_result);
						$("#client_rating").html(c_AvgRating+"/10");
					// if (data.doc_result.length === 0) {
						// // console.log('empty');
						// $("#doc-show").attr("href",'#');
						// $("#doc-show").attr("target",'_self');
						$("#document-btn").attr("data-bs-target",'#addDocu');
					// } else {
						// // console.log('not empty');
						// $("#document-btn").attr("data-bs-target",'#');
						 //$("#doc-show").attr("target",'_blank');
						 //$("#doc-show").attr("href",'google.com');
					// }
				},
			});
		
		}
	});
	
	function print_query_memberList(member){
		
			$.each(member, function(index, MemberItem) { // for print all print query memberList 
			var alertHTML = '<option value="'+MemberItem.id+'">'+MemberItem.name+'</option>';
			 $(".select-1").append(alertHTML);
			});
		}
		
		function print_query_UniqueId(queries){
			var alertHTML = '<option value="">-- Select Query IDs --</option>';
			$(".unique_id").append(alertHTML);
			$.each(queries, function(index, queriesItem) { // for print all print query memberList 
			var alertHTML = '<option value="'+queriesItem.id+'">'+queriesItem.query_unique_id+'</option>';
			 $(".unique_id").append(alertHTML);
			});
		}
	
		function print_members(member,c_name,m_country){
		
			$.each(member, function(index, MemberItem) { // for print all remarks 
			var alertHTML = '<div class="alert alert-info member-alert" role="alert"><div class="row"><div class="col-md-4"><p><b>Name : </b><span class="member-name">'+MemberItem.name+'</span></p></div><div class="col-md-4"><p><b>Email : </b><span class="member-email">'+MemberItem.email+'</span></p></div><div class="col-md-4"><p><b>Contact : </b><span class="member-number">'+MemberItem.mobile_number+'</span></p></div></div><div class="row"><div class="col-md-4"><p><b>Relation : </b><span class="member-relation">'+MemberItem.relation+'</span></p></div><div class="col-md-4"><p><b>Country : </b><span class="member-country">'+m_country[MemberItem.id]+'</span></p></div><div class="col-md-4"><p><b>member of : </b><span class="">'+c_name+'</span></p></div>	</div><hr><button class="btn btn-primary edit-object" data-bs-toggle="modal" data-bs-target="#editMember" data-id="'+MemberItem.id+'" data-m_name="'+MemberItem.name+'" data-email="'+MemberItem.email+'" data-m_contact="'+MemberItem.mobile_number+'" data-m_relation="'+MemberItem.relation+'" data-m_country="'+MemberItem.country_id+'" data-country_code="'+MemberItem.country_code+'"><i class="fa fa-eye"></button></div>';
			 $("#member-div").append(alertHTML);
			});
		}
		
			function print_expense(expense,ExpName,DrTotal,CrTotal) {
				//var DrTotal = 0;
				//var CrTotal = 0;
				var profit_loss = CrTotal - DrTotal;
				var profit_loss_text = profit_loss >= 0 ? 'Profit: ' + profit_loss : 'Loss: ' + Math.abs(profit_loss);
				var profit_loss_color = profit_loss >= 0 ? 'green' : 'red';
				$.each(expense, function(index, ExpenseItem) { 
					
					if( ExpenseItem.date_of_exp ==='0000-00-00'){
						formattedDate = 'Not Found';
					}
					else{
						var insertTime = new Date(ExpenseItem.date_of_exp);
						// Get day, month, and year
						var day = insertTime.getDate();
						var month = insertTime.toLocaleString('default', { month: 'short' });
						var year = insertTime.getFullYear();
						// Construct formatted date string
						var formattedDate = day + ' ' + month + ' ' + year;
					}
					var drAmount = ExpenseItem.stage === "Dr" ? parseFloat(ExpenseItem.amount) : '';
					var crAmount = ExpenseItem.stage === "Cr" ? parseFloat(ExpenseItem.amount) : '';
					//DrTotal += drAmount;
					//CrTotal += crAmount;
					var alertHTML = '<tr><td>' + formattedDate + '</td><td>' + ExpName[ExpenseItem.type_id]+ '</td><td>' + ExpenseItem.total_member + '</td><td>' + drAmount + '</td><td>' + crAmount + '</td></tr>';
					$("#expense-tbody").append(alertHTML);
				});
				console.log(DrTotal);
				$("#dr-total").text(DrTotal);
				$("#cr-total").text(CrTotal);
				 $("#profit_loss").text(profit_loss_text).css('color', profit_loss_color);
			}

	
		function print_remarks(remark) {				
			$.each(remark, function (index, RemarkItem) {
					var alertHTML = '<div class="alert alert-info" id="alert_remark" role="alert" style="padding:8px;">' +
					'<span>' + RemarkItem.remark +
					' <small style="float:right;font-size:12px;font-weight:400;">' +
					RemarkItem.action_time + '</small>' +
					'</span>' + '</div>';
					$("#alertContainer").append(alertHTML);
			});
			// to show scroll end of remark container
			var $alertContainer = $('#alertContainer'); 
			$alertContainer.scrollTop($alertContainer[0].scrollHeight);
			// end to show scroll end of remark container	
		}
		
		function print_links(doc_creater, links, c_itemid) {        
			console.log(c_itemid);        
			$.each(links, function(index, RemarkItem) {
				var insertTime = new Date(RemarkItem.insert_time);
				// Get day, month, and year
				var day = insertTime.getDate();
				var month = insertTime.toLocaleString('default', { month: 'short' });
				var year = insertTime.getFullYear();
				// Construct formatted date string
				var formattedDate = day + ' ' + month + ' ' + year;
				var url  = "<?=site_url('crm/client/change_document_status')?>"; 
				
				// Evaluate the status and construct appropriate HTML
				var statusHTML = RemarkItem.status == 'D' ?
					'<a href="#" data-src="'+url+'" data-id="' + RemarkItem.id + '" data-c_id="'+c_itemid+'" data-status="' + RemarkItem.status + '" class="change-status badge badge-primary">ACTIVE</a>' :
					'<a href="#" data-src="'+url+'" data-id="' + RemarkItem.id + '" data-c_id="'+c_itemid+'" data-status="' + RemarkItem.status + '" class="change-status badge badge-danger">DEACTIVE</a>';
				
				var alertHTML = '<div class="row" id="alert_remark" style="padding:8px;"><div class="col-md-3">' +
					doc_creater[RemarkItem.id] + '</div> <div class="col-md-3">' + formattedDate + '</div> <div class="col-md-3"> <a id="doc-show" href="' + RemarkItem.link + '" target="_blank" class="btn btn-success"> View </a></div><div class="col-md-3">' + statusHTML + '</div></div>';
				$("#alertDocument").append(alertHTML);
			});
			// to show scroll end of remark container
			var $alertDocument = $('#alertDocument');
			$alertDocument.scrollTop($alertDocument[0].scrollHeight);
			// end to show scroll end of remark container    
			
			function update_token(result)
			{
				csrf_token = result.error_token.cname;
				csrf_hash = result.error_token.cvalue;
			}
			
			$('.change-status').on('click', function(){
				var item = $(this).data('id');
				var status = $(this).data('status');
				var url = $(this).data('src');
				var c_id = $(this).data('c_id');

				if(item != "" && status != "" && url != "")
				{
					$("#object-"+item).html("<img src='http://10.20.20.188:8080/delmak/assets/images/loader.gif' style='width: 40px;'>");
					$.ajax({
						type: "POST",
						url: url,
						data: {status:status,id:item,c_id:c_id,[csrf_token]:csrf_hash},
						dataType: 'json',
						cache: false,
						success: function(result){
							update_token(result);
							$('input[name='+ csrf_token +']').attr('value',csrf_hash);
							if(result.success == true){
								console.log(result);
								location.reload();
							}else{
								$.each(result.message, function(key,value){
									var inpt = frm.find('input[name='+key+'], textarea[name='+key+'], select[name='+key+']');
									if(value.length > 2){
										if(result.border == true){
											inpt.addClass('border-danger');
											$('#toast-erromsg').show().append(value);
										}else{
											inpt.addClass('border-danger').before(value);
										}
									}
								});
								setTimeout(function(){
									$('#toast-erromsg').fadeOut(600)
								}, 3500);
							}
							$('.preloader').hide();
						}
					});
				}
			});
		}

	
	function query_print(q_print,created_by,hospital,hospital_add){ // for print all queries 
		var accordionContainer = $("#accordionExample");
		$.each(q_print, function(index, queryItem) {
		var accordionItem = createAccordionItem(queryItem, index, created_by,hospital,hospital_add);
		accordionContainer.prepend(accordionItem);
		});
	}
	
	function createAccordionItem(queryItem,index, q_created_by, hospital_name,hospital_address) {

	  const collapseId = 'collapse'+index;
	  const accordionItem = $('<div class="accordion-item" style="margin-top:3px;"><h2 class="accordion-header"><button class="accordion-button query-accordion" type="button" data-bs-toggle="collapse" data-bs-target="#'+queryItem.id+'" aria-controls="'+queryItem.id+'" style="background: #1de9b6; border-color: #1de9b6;"><div class="col-md-3"><p>'+queryItem.query_unique_id+'</p></div><div class="col-md-3"><p>'+q_created_by[queryItem.id]+'</p></div><div class="col-md-3"><p class="status_query">'+getStatusText(queryItem.status)+'</p></div><div class="col-md-4"><p>Date:'+queryItem.create_at+'</p></div></button></h2><div class="accordion-collapse collapse" id="'+queryItem.id+'" data-bs-parent="#accordionExample"><div class="accordion-body"><div class="row"><div class="col-md-3"><p> remark : '+queryItem.remark+'</p></div><div class="col-md-6"><p>'+hospital_name[queryItem.id]+'('+hospital_address[queryItem.id]+')</p></div><div class="col-md-3"><button type="button" class="btn btn-primary form-control edit-status" data-bs-toggle="modal" data-bs-target="#statuschange" data-id="'+queryItem.id+'" data-q_status="'+queryItem.status+'">Change Status</button></div></div></div></div></div>');
	  return accordionItem;
	}
	
	const getStatusText = (status) => {
		switch(status) {
			case 'N':
				return 'New';
			case 'F':
				return 'Follow Up';
			case 'C':
				return 'Confirm';
			case 'O':
				return 'Ongoing';
			case 'S':
				return 'Success';
			case 'R':
				return 'Reject';
			default:
				return 'Unknown';
		}
	};

	
		$('.status-btn').click(function() {
		  console.log('jkshfjk');
		  // var id = $(this).data('id');
		  // console.log(id);
		});
		
		   // Handle form submission
		   
		   
		$('#RemarkForm').submit(function (event) {
			event.preventDefault(); 
			var formData = $(this).serialize();
			$.ajax({
				type: 'POST',
				url: $(this).attr('action'),
				data: formData,
				dataType: 'json', 
				success: function (response) {
					if (response.success) {
						print_remarks(response.remarks_data);
						$('#RemarkForm')[0].reset();
					} else {
						$('#errorContainer').empty();
					   for (var key in response.error.message) {
							$('#errorContainer').append('<p>'+response.error.message[key]+'</p>').animate({ right: '50px' }, 300);
						}
						setTimeout(hideErrorContainer, 2000);
					}
				},
			});
		});
		
		// $('#DocLinkForm').submit(function (event) {
			// event.preventDefault(); 
			// var formData = $(this).serialize();
			// $.ajax({
				// type: 'POST',
				// url: $(this).attr('action'),
				// data: formData,
				// dataType: 'json', 
				// success: function (response) {
					// if (response.success) {
						// print_links(response.remarks_data);
						// $('#DocLinkForm')[0].reset();
					// } else {
						// $('#errorContainer').empty();
					   // for (var key in response.error.message) {
							// $('#errorContainer').append('<p>'+response.error.message[key]+'</p>').animate({ right: '50px' }, 300);
						// }
						// setTimeout(hideErrorContainer, 2000);
					// }
				// },
			// });
		// });
		
		$('#ExpenseForm').submit(function (event) {
			event.preventDefault(); 
			var formData = $(this).serialize();
			$.ajax({
				type: 'POST',
				url: $(this).attr('action'),
				data: formData,
				dataType: 'json', 
				success: function (response) {
					if (response.success) {
						
						print_remarks(response.remarks_data);
						print_expense(response.exp_data,response.exp_type_name,response.drTotal,response.crTotal);
							
						  $('#ExpenseForm')[0].reset();
						  $('#addExpense').modal('hide');
					} else {
						$('#errorContainer').empty();
						for (var key in response.error.message) {
						$('#errorContainer').append('<p>'+response.error.message[key]+'</p>').animate({ right: '50px' }, 300);
						}
						setTimeout(hideErrorContainer, 2000);
					}
				},
				error: function (xhr, status, error) {
					console.error(error);
				}
			});
		});
		$('#MemberForm').submit(function (event) {
			event.preventDefault(); 
			var formData = $(this).serialize();
			$.ajax({
				type: 'POST',
				url: $(this).attr('action'),
				data: formData,
				dataType: 'json', 
				success: function (response) {
					if (response.success) {
						
						print_members(response.member_data,response.member_of,response.country_name);
						print_query_memberList(response.member_data);
						print_remarks(response.remarks_data);
						  $('#MemberForm')[0].reset();
						  $('#addMember').modal('hide');
					} else {
						for (var key in response.error.message) {
						$('#errorContainer').append('<p>'+response.error.message[key]+'</p>').animate({ right: '50px' }, 300);
						}
						setTimeout(hideErrorContainer, 2000);
					}
				},
				error: function (xhr, status, error) {
					console.error(error);
				}
			});
		});
			$('#QueryForm').submit(function (event) {
			event.preventDefault(); 
			var formData = $(this).serialize();
			$.ajax({
				type: 'POST',
				url: $(this).attr('action'),
				data: formData,
				dataType: 'json', 
				success: function (response) {
					if (response.success) {
						
						print_remarks(response.remarks_data);
						print_query_UniqueId(response.query_data);
						console.log(response.q_hospital);
						console.log(response.create_by);
						query_print(response.query_data,response.create_by,response.q_hospital,response.q_hospital_add);
						  $('#QueryForm')[0].reset();
						  $('#addQuery').modal('hide');
					} else {
						for (var key in response.error.message) {
						$('#errorContainer').append('<p>'+response.error.message[key]+'</p>').animate({ right: '50px' }, 300);
						}
						setTimeout(hideErrorContainer, 2000);
					}
				},
				error: function (xhr, status, error) {
					console.error(error);
				}
			});
		});
		
		$('#DocForm').submit(function (event) {
			event.preventDefault(); 
			var formData = $(this).serialize();
			$.ajax({
				type: 'POST',
				url: $(this).attr('action'),
				data: formData,
				dataType: 'json', 
				success: function (response) {
					if (response.success) {
							print_links(response.doc_creater,response.document_link_data);
							print_remarks(response.remarks_data);
							console.log(response.document_link_data);
							//console.log(response.document_link_data[0].link);
							// $("#document-btn").attr("data-bs-target",'#');
						// $("#doc-show").attr("target",'_blank');
						// $("#doc-show").attr("href",response.document_link_data[0].link);
						  $('#DocForm')[0].reset();
						  $('#addDocu').modal('hide');
					} else {
						$('#errorContainer').empty();
						for (var key in response.error.message) {
						$('#errorContainer').append('<p>'+response.error.message[key]+'</p>').animate({ right: '50px' }, 300);
						}
						setTimeout(hideErrorContainer, 2000);
					}
				},
				error: function (xhr, status, error) {
					console.error(error);
				}
			});
		});
			//error slide
			function hideErrorContainer() {
			$('#errorContainer').animate({ right: '-600px' }, 500, function () {
				$(this).empty(); // Clear error messages when sliding out
			});
			}

		// Initially, hide the error container
		$('#errorContainer').css('right', '-600px');
		
		$(document).on('click', '.edit-object', function () {
			var id = $(this).data("id");
			var m_name = $(this).data("m_name");
			var email = $(this).data("email");
			var contact = $(this).data("m_contact");
			var relation = $(this).data("m_relation");
			var country = $(this).data("m_country");
			var countryCode = $(this).data("country_code");
			console.log(relation);
			$("input[name='edit_m_id']").attr("value",id);
			$("input[name='edit_m_name']").attr("value",m_name);
			$("input[name='edit_email']").attr("value",email);
			$("input[name='edit_contact_number']").attr("value",contact);
			// $("input[name='edit_relation']").attr("value",relation);
			$("input[name='edit_country_code']").attr("value",countryCode);
			$("select[name='edit_country']").val(country);
			$("select[name='edit_relation']").val(relation);
		});
			
		$('#editMemberForm').submit(function (event) {
			event.preventDefault(); 
			var formData = $(this).serialize();
				$.ajax({
					type: 'POST',
					url: $(this).attr('action'),
					data: formData,
					dataType: 'json', 
					cache: false,
					success: function (response) {
						
						if (response.success) {
							print_remarks(response.remarks_data);
							// console.log(response.member_data[0].name);
							 
							 var id = response.member_data[0].id;
							var memberButton = $('[data-id="' + id + '"].edit-object');
							
							if (memberButton.length > 0) {
								var memberElement = memberButton.closest('.member-alert');
								var memberNameElement = memberElement.find('.member-name');
								var memberEmailElement = memberElement.find('.member-email');
								var memberNumberElement = memberElement.find('.member-number');
								var memberRelationElement = memberElement.find('.member-relation');
								var memberCountryElement = memberElement.find('.member-country');
								memberNameElement.text(response.member_data[0].name);
								memberEmailElement.text(response.member_data[0].email);
								memberNumberElement.text(response.member_data[0].mobile_number);
								memberRelationElement.text(response.member_data[0].relation);
								memberCountryElement.text(response.country_name[id]);
								
								var newName = response.member_data[0].name;
								
								$('.edit-object').data('m_name', newName);
								$('.edit-object').data('email', response.member_data[0].email);
								$('.edit-object').data('m_contact', response.member_data[0].mobile_number);
								$('.edit-object').data('m_relation', response.member_data[0].relation);
								$('.edit-object').data('m_country', response.member_data[0].country_id);
								$('.edit-object').data('country_code', response.member_data[0].country_code);
								 
							} else {
								console.log('Member button element not found for ID: ' + mid);
							}
							$('#editMemberForm')[0].reset();
							$('#editMember').modal('hide');
						} else {
							for (var key in response.error.message) {
							$('#errorContainer').append('<p>'+response.error.message[key]+'</p>').animate({ right: '50px' }, 300);
							}
							setTimeout(hideErrorContainer, 2000);
						}
					},
					error: function (xhr, status, error) {
						console.error(error);
					}
				});
			});
		
			$(document).on('click', '.edit-status', function () 
			{
				var id = $(this).data("id");
				var status = $(this).data("q_status");
			
				$("input[name='edit_q_id']").attr("value",id);
				$("select[name='edit_status']").val(status);
			 
			 
			});
			$('#ChangeStatus').submit(function (event) {
			event.preventDefault(); 
			var formData = $(this).serialize();
			$.ajax({
				type: 'POST',
				url: $(this).attr('action'),
				data: formData,
				dataType: 'json', 
				success: function (response) {
					if (response.success) {
						// console.log(response.Qstatus_data);
						print_remarks(response.remarks_data);
						var id = response.Qstatus_data.id;
						var newStatus = response.Qstatus_data.status;
						//console.log(newStatus);
						var Change_Status = getStatusText(newStatus);
						//console.log(Change_Status);
						var memberButton = $('.edit-status[data-id="' + id + '"]');
						
						if (memberButton.length > 0) {
							
						
						  
						var memberElement = memberButton.closest('.accordion-item');
						var memberNameElement = memberElement.find('.status_query');
						
						memberNameElement.text(Change_Status);
						$('.edit-status').data('q_status', newStatus);
						
						  $('#ChangeStatus')[0].reset();
						  $('#statuschange').modal('hide');
						   // $('#statuschange').on('hidden.bs.modal', function () {
								// $('#errorContainer').append('<p>The query successful.</p>').animate({ right: '50px' }, 300);
								// setTimeout(hideErrorContainer, 2000);
							// });
						} else 
						{
						  console.log('Member button element not found for ID: ' + id);
						}
					} 
					else {
						for (var key in response.error.message) {
						$('#errorContainer').append('<p>'+response.error.message[key]+'</p>').animate({ right: '50px' }, 300);
						}
						setTimeout(hideErrorContainer, 2000);
					}
				},
				error: function (xhr, status, error) {
					console.error(error);
				}
			});
		});
			
		
});
</script>
</body>
</html>