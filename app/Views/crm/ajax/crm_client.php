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
								<div class="col-md-8 border-end border-info">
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
									</ul>
									
									<div class="tab-content bg-white" id="myTabContent">
										<div class="tab-pane fade show active p-2" id="profile" role="tabpanel" aria-labelledby="profile-tab">
											<p>Name <span class="float-end" id="client_name"></span></p>
											<p>Email <span class="float-end" id="client_email"></span></p>
											<p>Contact <span class="float-end" id="client_contact"></span></p>
											<p>Country <span class="float-end" id="client_country"></span></p>
											<p>Rating <span class="float-end" id="client_rating"></span></p>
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
											<button type="button" class="btn btn-warning form-control" data-bs-toggle="modal" data-bs-target="#addDocu">Upload Doc.</button>
										</div>
									</div>
										</div>
										<div class="tab-pane fade" id="query" role="tabpanel" aria-labelledby="query-tab">
										<div class="accordion" id="accordionExample"></div>
												<!-- FOR QUERY -->
										</div>
										<div class="tab-pane fade" id="member" role="tabpanel" aria-labelledby="member-tab">...</div>
									</div>
						
								</div>
								<div class="col-md-4">
									<h3 class="fs-6">Last Activity</h3>
									<div class="bg-white logs-details" id="alertContainer" style="overflow:scroll;">
										<!-- FOR REMARK -->
									</div>
									<form class="form-submit" method="post" action="<?= site_url('crm/client/add_remark')?>">
										<div class="row">
											<div class="col-md-10 p-0 p-l-6">
												<input type="text" class="form-control" placeholder="remark" name="send_remark">
											</div>
											<div class="col-md-2 p-0 p-r-6">
											<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
												<button type="submit" class="form-control btn btn-primary"><i class="fa fa-paper-plane" aria-hidden="true"></i></button>
											</div>
										</div>
									</form>
								</div>
							</div>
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