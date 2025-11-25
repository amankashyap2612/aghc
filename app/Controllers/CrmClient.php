<?php 
namespace App\Controllers;
use CodeIgniter\Controller;
class CrmClient extends BaseController
{	
	public function action_update($action = null)
    {
        $error = array('success' => false,'error_token'=>array('cname'=>csrf_token(),'cvalue'=>csrf_hash()), 'message' =>array(),'border'=>true,'result'=>false);
        $frmdata = $this->request->getPost();
        $session = $this->session->get('crmlogin');
        if($action == 'add_client')
        {
			$check = $this->validate([
                'c_name' => ['rules' =>  'required','errors' =>  ['required' => 'Name is required']],
                // 'email' => ['rules' =>  'required','errors' =>  ['required' => 'Email Address is required']],
                'country_code' => ['rules' =>  'required','errors' =>  ['required' => 'Code is required']],
                'contact_number' => ['rules' =>  'required','errors' =>  ['required' => 'Contact Number is required']]
			]);
			if($check)
			{

				$client_exits = $this->curd_model->get_1("*","crm_client",array('name'=>$frmdata['c_name'],'mobile_number'=>$frmdata['contact_number']));
				if(empty($client_exits))
				{
					$frmdata = mysql_clean($frmdata);
					$client_info = array(
						'create_by' => $session['user_id'],
						'country_id' => $frmdata['country'],
						'name' => $frmdata['c_name'],
						'email' => $frmdata['email'],
						'country_code' => $frmdata['country_code'],
						'mobile_number' => $frmdata['contact_number'],
						'dob' => $frmdata['dob'],
						'marriage_anniversary' => $frmdata['marriage'],
						'rating' => 0
					);
					// print_r($client_info);
					// exit;
					$sql = $this->create_client($client_info);
					if($sql){
						$error['success'] = true;
					}else{
						$error['message']['refrence'] = '<p>Error in slider create please try again.</p>';
					}
				}
				else{
					$error['message']['refrence'] = '<p>Client Already Register.</p>';
				}
				
			}else{
				foreach($_POST as $key =>$value)
                {
                    if ($this->validation->hasError($key)) {
                        $error['message'][$key] = $this->validation->getError($key);
                    }
                }
			}
		}
		else if($action == 'catch_client_info')
		{
			$check = $this->validate([
                'details' => ['rules' =>  'required','errors' =>  ['required' => 'value is required']]
			]);
			if($check)
			{
				$search_members = $this->curd_model->customquery1("select * from `crm_client_info` where `info_value` LIKE '%".$frmdata['details']."%' ORDER BY `info_value` ASC LIMIT 0,10",array());
				if(count($search_members) > 0)
				{
					foreach($search_members as $obj)
					{
						if(!isset($client[$obj->client_id]))
						{
							$error['result'][$obj->client_id] = $this->curd_model->get_1("*","crm_client",array('id'=>$obj->client_id));
							$error['result'][$obj->client_id]->type = 'client';		
							
							$countries = $this->curd_model->get_all('*', 'crm_countries', array(), 'name', 'ASC');
							foreach ($countries as $cnt) {
								$data['user_info'][$cnt->id] = $cnt; 
							}
							
							foreach ($error['result'] as $q) {
								$c_country_name =$data['user_info'][$q->country_id]->name;
								$error['country_name'][$q->id] =$c_country_name;
							}

						}
					}
				}
				
			}
			else
			{
				foreach($_POST as $key =>$value)
                {
                    if ($this->validation->hasError($key)) {
                        $error['message'][$key] = $this->validation->getError($key);
                    }
                }
			}
		}
		else if($action == 'catch_client_data')
		{
			
			$error['member_result'] = $this->curd_model->get_all("*", "crm_member", array('client_id' => $frmdata['item_id']),'id','ASC');
			$error['member_result'];
			
			
			$countries = $this->curd_model->get_all('*', 'crm_countries', array(), 'name', 'ASC');
			foreach ($countries as $cnt) {
				$data['country_info'][$cnt->id] = $cnt; 
			}
							
			foreach ($error['member_result'] as $q) {
				$m_country_name = $data['country_info'][$q->country_id]->name;
				$error['country_name'][$q->id] =$m_country_name;
			}
			
			$error['expense_result'] = $this->curd_model->get_all("*", "crm_expense", array('client_id' => $frmdata['item_id']),'id','ASC');
			$error['expense_result'];
			
			$error['drTotal'] = 0;
			$error['crTotal'] = 0;
			
			$expense = $this->curd_model->get_all('*', 'crm_exp_type', array(), 'id', 'ASC');
			foreach ($expense as $exp) {
				$data['exp_type'][$exp->id] = $exp; 
			}
			foreach ($error['expense_result'] as $e) {
				 if ($e->stage === 'Dr') {
					$error['drTotal'] += $e->amount;
				} elseif ($e->stage === 'Cr') {
					$error['crTotal'] += $e->amount;
				}
				$type_name = $data['exp_type'][$e->type_id]->name;
				$error['exp_type_name'][$e->type_id] =$type_name;
			}
			
			$error['q_result'] = $this->curd_model->get_all("*", "crm_client_query", array('client_id' =>$frmdata['item_id']),'id','ASC');
			$error['q_result'];
			
			$error['remark_result'] = $this->curd_model->get_all("*", "crm_remark", array('client_id' => $frmdata['item_id'],'status' => 'A'),'id','ASC');
			$error['remark_result'];
			
			$error['link_result'] = $this->curd_model->get_all("*", "crm_client_document", array('client_id' => $frmdata['item_id'],'status' => 'A'),'id','ASC');
			$error['link_result'];
			
			$data['user_info'] = array();

			$emp = $this->curd_model->get_all('*', 'crm_login', array(), 'f_name', 'ASC');
			foreach ($emp as $em) {
				$data['user_info'][$em->id] = $em;
			}
			
			
			$hospital = $this->curd_model->get_all("*","hospitals",array('status'=>'A'),"name","ASC");
			foreach ($hospital as $cnt) {
				$data['hos_info'][$cnt->id] = $cnt; 
			}
			
			
			foreach ($error['q_result'] as $q) {
				$q_creater = isset($data['user_info'][$q->created_by]) ? $data['user_info'][$q->created_by]->f_name : 'User Not Found';
				$error['q_creater'][$q->id] = $q_creater;

				$q_hospital_name = isset($data['hos_info'][$q->hospital_id]) ? $data['hos_info'][$q->hospital_id]->name : 'Hospital Not Found';
				$error['q_hospital'][$q->id] = $q_hospital_name;
				
				$q_hospital_add = isset($data['hos_info'][$q->hospital_id]) ? $data['hos_info'][$q->hospital_id]->address : 'Hospital Address Not Found';
				$error['q_hospital_add'][$q->id] = $q_hospital_add;
			}
			
			$error['doc_result'] = $this->curd_model->get_all("*", "crm_client_document", array('client_id' => $frmdata['item_id'],'status' => 'A'),'id','ASC');
			$error['doc_result'];
			
			$error['doc_creater'] = array();

			if (!empty($error['doc_result'])) {
				foreach ($error['doc_result'] as $d) {
					$doc_creater = isset($data['user_info'][$d->upload_by]) ? $data['user_info'][$d->upload_by]->f_name : 'User Not Found';
					$error['doc_creater'][$d->id] = $doc_creater;
				}
			}
			
			$all_ratings = $this->curd_model->get_all("*", "crm_rating", array('client_id' =>$frmdata['item_id']), 'id', 'ASC');
			
			if (!empty($all_ratings)) {
				$totalRatings = count($all_ratings);
				$sumRatings = 0;

				foreach ($all_ratings as $rating) {
					$sumRatings += $rating->ratings;
				}

				$averageRating = $totalRatings > 0 ? $sumRatings / $totalRatings : 0;

				$error['average_rating'] = $averageRating;
				
			} else 
			{
				$error['average_rating'] = 0; 
			}
			
		}
		else if($action == 'add_query')
        {
			if (!empty($frmdata['c_id'])) 
			{
				$check = $this->validate([
					'hospital' => ['rules' =>  'required','errors' =>  ['required' => 'hospital is required']],
					'remark' => ['rules' =>  'required','errors' =>  ['required' => 'remark is required']],
					//'members' => ['rules' =>  'required','errors' =>  ['required' => 'members is required']],
				]);
				if($check)
				{
					$client_name = $this->curd_model->get_1("*","crm_client",array('id'=>$frmdata['c_id']));
					$query = $this->curd_model->customquery1("select * from `crm_client_query` where `client_id` = ".$frmdata['c_id']." ORDER BY `id` DESC LIMIT 1",array());

					$q_status = '';
					foreach($query as $q){
						$q_status = $q->status;
					}
					if($q_status== '' || $q_status == 'R' || $q_status == 'S'){
					$frmdata = mysql_clean($frmdata);
					$query_info = array(
						'status' => 'N',
						'create_at' => date('Y-m-d H:i:s'),
						'created_by' => $session['user_id'],
						'last_update' => date('Y-m-d H:i:s'),
						'update_by' => $session['user_id'],
						'operated_by' => $session['user_id'],					
						'client_id' => $frmdata['c_id'],
						'hospital_id' => $frmdata['hospital'],
						'hospital_cat' => $frmdata['hospital_cat'],
						'remark' => $frmdata['remark'],
					);
					
					$sql = $this->curd_model->insert('crm_client_query',$query_info);
					if($sql){
						
						$last_query = $this->curd_model->get_1("*","crm_client_query",array('id'=>$sql));
						$formatted_date = date('Ymd', strtotime($last_query->create_at));
						$query_unique_id = $formatted_date.$sql;
						$update_data = array(
							'query_unique_id' => $query_unique_id,
						);
						$update_query_id = $this->curd_model->update_table('crm_client_query',$update_data,array('id'=>$sql));
						
						$query_member = array(
							'status' => 'A',
							'insert_time' => date('Y-m-d H:i:s'),
							'insert_by' => $session['user_id'],
							'query_id' => $sql,
							'member_id' => $frmdata['c_id'],
							'type' => 'client',
						);
						$qm = $this->curd_model->insert('crm_query_member_table', $query_member);

						// Insert other members
						if(!empty($frmdata['members'])){
							foreach ($frmdata['members'] as $member_id) {
								$query_member['member_id'] = $member_id;
								$query_member['type'] = 'member';
								$qm = $this->curd_model->insert('crm_query_member_table', $query_member);
							}
						}

						$client_updated_stage = array(
							'insert_time' => date('Y-m-d H:i:s'),
							'update_by' => $session['user_id'],
							'client_id' => $frmdata['c_id'],	
							'query_id' => $sql,						
							'stage' => 'N',
						);
						$stage = $this->curd_model->insert('crm_client_updated_stage',$client_updated_stage);
						
						$remarks = array(
							'status' => 'A',
							'action_by' => $session['user_id'],
							'action_time' => date('Y-m-d H:i:s'),
							'table_name' => 'crm_client_query',	
							'data_id' => $sql,							
							'remark' => ' New query added of '.$client_name->name.' Remark :- '.$frmdata['remark'],
							'client_id' => $frmdata['c_id'],
						);
						 $insert_remark = $this->create_remarks($remarks);
						 if($insert_remark)
							{
							 $remarks_data = $this->curd_model->customquery1("select * from `crm_remark` where `client_id` = ".$frmdata['c_id']." ORDER BY `id` DESC LIMIT 1",array());
								$query_data = $this->curd_model->customquery1("select * from `crm_client_query` where `client_id` = ".$frmdata['c_id']." ORDER BY `id` DESC LIMIT 1",array());
								$emp = $this->curd_model->get_all('*', 'crm_login', array(), 'f_name', 'ASC');
								foreach ($emp as $em) {
									$data['user_info'][$em->id] = $em; 
								}
								
								// Fetch hospitals
								$hospital = $this->curd_model->get_all("*", "hospitals", array('status' => 'A'), "name", "ASC");
								$data['hos_info'] = array();

								foreach ($hospital as $cnt) {
									$data['hos_info'][$cnt->id] = $cnt;
								}

								// Initialize arrays
								$create_by = array();
								$q_hospital = array();
								$q_hospital_add = array();
								foreach ($query_data as $q) {
									// Fetch user info and hospital name
									$q_creater = isset($data['user_info'][$q->created_by]) ? $data['user_info'][$q->created_by]->f_name : 'User Not Found';
									$q_hospital_name = isset($data['hos_info'][$q->hospital_id]) ? $data['hos_info'][$q->hospital_id]->name : 'Hospital Not Found';
									$q_hospital_address  = isset($data['hos_info'][$q->hospital_id]) ? $data['hos_info'][$q->hospital_id]->address : 'Address Not Found';
									
									// Store hospital name in the q_hospital array
									$create_by[$q->id] = $q_creater;
									$q_hospital[$q->id] = $q_hospital_name;
									$q_hospital_add[$q->id] = $q_hospital_address;
								}

								$response = [
									'success' => true,
									'query_data' => $query_data,
									'remarks_data' => $remarks_data,
									'create_by' => $create_by,
									'q_hospital' => $q_hospital,
									'q_hospital_add' => $q_hospital_add,
								];

								echo json_encode($response); 
								exit;
							}
							else{
								$error['message']['refrence'] = '<p>Error in remark create please try again.</p>';
							$response = [
							'success' => false,
							'error' => $error
							];
							echo json_encode($response);
							exit;
							}
						
					}else{
						$error['message']['refrence'] = '<p>Error in slider create please try again.</p>';
							$response = [
						'success' => false,
						'error' => $error
					];
					echo json_encode($response);
					exit;
					}
					}
					else{
						$error['message']['refrence'] = '<p>Already Have Query.</p>';
							$response = [
						'success' => false,
						'error' => $error
					];
					echo json_encode($response);
					exit;
						
					}
				}
				else{
					foreach($_POST as $key =>$value)
					{
						if ($this->validation->hasError($key)) {
							$error['message'][$key] = $this->validation->getError($key);
						}
					}
						$response = [
						'success' => false,
						'error' => $error
					];
					echo json_encode($response);
					exit;
				}
			}
			else {
				$error['message']['refrence'] = '<p>Select Client For Add Query.</p>';
					$response = [
					'success' => false,
					'error' => $error
					];
					echo json_encode($response);
					exit;
			}
		}
			else if ($action == 'add_remark') 
			{
				if (!empty($frmdata['c_id'])) {
					$check = $this->validate([
						'send_remark' => ['rules' => 'required', 'errors' => ['required' => 'remark is required']],
					]);
					if ($check) {
						$frmdata = mysql_clean($frmdata);
						$remarks = array(
							'status' => 'A',
							'action_by' => $session['user_id'],
							'action_time' => date('Y-m-d H:i:s'),
							'table_name' => 'crm_remark',
							'remark' => $frmdata['send_remark'],
							'client_id' => $frmdata['c_id'],
							'query_id' => $frmdata['q_id'],
						);

						$sql = $this->curd_model->insert('crm_remark', $remarks);
						if ($sql) {
							$remarks_data = $this->curd_model->customquery1("select * from `crm_remark` where `client_id` = ".$frmdata['c_id']." ORDER BY `id` DESC LIMIT 1",array());
							$response = [
								'success' => true,
								'remarks_data' => $remarks_data
							];
							echo json_encode($response); 
							exit;
						} else {
							$error['message']['refrence'] = '<p>Error in remarks add please try again.</p>';
							$response = [
							'success' => false,
							'error' => $error
							];
					echo json_encode($response);
					exit;
						}
					} else {
						foreach ($_POST as $key => $value) {
							if ($this->validation->hasError($key)) {
								$error['message'][$key] = $this->validation->getError($key);
							}
						}
						$response = [
						'success' => false,
						'error' => $error
					];
					echo json_encode($response);
					exit;
					}
				} else {
					$error['message']['refrence'] = '<p>Select Client For Add Remarks.</p>';
					$response = [
						'success' => false,
						'error' => $error
					];
					echo json_encode($response);
					exit;
				}
			}

		else if($action == 'add_member')
        {
			if (!empty($frmdata['c_id'])) 
			{
				$check = $this->validate([
					'm_name' => ['rules' =>  'required','errors' =>  ['required' => 'Name is required']],
					'country' => ['rules' =>  'required','errors' =>  ['required' => 'country is required']],
					// 'email' => ['rules' =>  'required','errors' =>  ['required' => 'Email Address is required']],
					'country_code' => ['rules' =>  'required','errors' =>  ['required' => 'Code is required']],
					'contact_number' => ['rules' =>  'required','errors' =>  ['required' => 'Contact Number is required']]
				]);
				if($check)
				{
					$client_name = $this->curd_model->get_1("*","crm_client",array('id'=>$frmdata['c_id']));
					$frmdata = mysql_clean($frmdata);
					$member_info = array(
						'status' => 'A',
						'create_at' => date('Y-m-d H:i:s'),
						'create_by' => $session['user_id'],
						'update_by' => $session['user_id'],
						'name' => $frmdata['m_name'],
						'email' => $frmdata['email'],
						'client_id' => $frmdata['c_id'],
						'relation' => $frmdata['relation'],
						'country_id' => $frmdata['country'],
						'country_code' => $frmdata['country_code'],
						'mobile_number' => $frmdata['contact_number'],
					);
					
					$sql = $this->curd_model->insert('crm_member',$member_info);
					if($sql){
						$remarks = array(
							'status' => 'A',
							'action_by' => $session['user_id'],
							'action_time' => date('Y-m-d H:i:s'),
							'table_name' => 'crm_member',	
							'data_id' => $sql,							
							'remark' => 'Added Member of '.$client_name->name.' name is '.$frmdata['m_name'],
							'client_id' => $frmdata['c_id'],
						);
						$this->create_remarks($remarks);
						$remarks_data = $this->curd_model->customquery1("select * from `crm_remark` where `client_id` = ".$frmdata['c_id']." ORDER BY `id` DESC LIMIT 1",array());
						$member_data = $this->curd_model->customquery1("select * from `crm_member` where `client_id` = ".$frmdata['c_id']." ORDER BY `id` DESC LIMIT 1",array());
						
						// Fetch countries
						$countries = $this->curd_model->get_all('*', 'crm_countries', array(), 'name', 'ASC');
						$data['country_info'] = array();

						foreach ($countries as $cnt) {
							$data['country_info'][$cnt->id] = $cnt;
						}

						$country_name = array();

						foreach ($member_data as $q) {
							$m_country_name = isset($data['country_info'][$q->country_id]) ? $data['country_info'][$q->country_id]->name : '';
							$country_name[$q->id] = $m_country_name;
						}

						$response = [
							'success' => true,
							'remarks_data' => $remarks_data,
							'member_data' => $member_data,
							'member_of' => $client_name->name,
							'country_name' => $country_name,
						];

						echo json_encode($response); 
						exit;
					}else{
						$error['message']['refrence'] = '<p>Error in slider create please try again.</p>';

					}
				}else
				{
					foreach($_POST as $key =>$value)
					{
						if ($this->validation->hasError($key)) {
							$error['message'][$key] = $this->validation->getError($key);
						}
					}
						$response = [
						'success' => false,
						'error' => $error
						];
						echo json_encode($response);
						exit;
				}
			}
			else
			{
				$error['message']['refrence'] = '<p>Select Client For Add Member.</p>';
					$response = [
						'success' => false,
						'error' => $error
					];
					echo json_encode($response);
					exit;
				
			}
		}
		else if($action == 'add_expense')
        {
			if (!empty($frmdata['c_id'])) 
			{
				$check = $this->validate([
					'expense_type' => ['rules' =>  'required','errors' =>  ['required' => 'Expense type is required']],
					'stage' => ['rules' =>  'required','errors' =>  ['required' => 'Stage type is required']],
					'amt' => ['rules' =>  'required','errors' =>  ['required' => 'Amount is required']],
					'doe' => ['rules' =>  'required','errors' =>  ['required' => 'Date of Expense is required']],
					'q_id' => ['rules' =>  'required','errors' =>  ['required' => 'Query IDs of Expense is required']],
					'total_member' => ['rules' =>  'required','errors' =>  ['required' => 'total member IDs of Expense is required']],
				]);
				if($check)
				{
					$client_name = $this->curd_model->get_1("*","crm_client",array('id'=>$frmdata['c_id']));
					$exp_type = $this->curd_model->get_1("*","crm_exp_type",array('id'=>$frmdata['expense_type']));
					$frmdata = mysql_clean($frmdata);
					$expense_info = array(
						'status' => 'A',
						'create_at' => date('Y-m-d H:i:s'),
						'create_by' => $session['user_id'],
						'update_by' => $session['user_id'],
						'stage' => $frmdata['stage'],
						'date_of_exp' => $frmdata['doe'],
						'type_id' => $frmdata['expense_type'],
						'amount' => $frmdata['amt'],
						'client_id' => $frmdata['c_id'],
						'query_id' => $frmdata['q_id'],
						'total_member' => $frmdata['total_member'],
					);
					
					$sql = $this->curd_model->insert('crm_expense',$expense_info);
					if($sql){
						$remarks = array(
							'status' => 'A',
							'action_by' => $session['user_id'],
							'action_time' => date('Y-m-d H:i:s'),
							'table_name' => 'crm_expense',	
							'data_id' => $sql,							
							'remark' => 'Added '.' '.$frmdata['stage'].'. '.$exp_type->name.' expense of '.$client_name->name.' amount is '.$frmdata['amt'].' date of expense '.$frmdata['doe'],
							'client_id' => $frmdata['c_id'],
						);
						$this->create_remarks($remarks);
						
						$remarks_data = $this->curd_model->customquery1("select * from `crm_remark` where `client_id` = ".$frmdata['c_id']." ORDER BY `id` DESC LIMIT 1",array());
						
						$drTotal = 0;
						$crTotal = 0;
						
						$exp_data = $this->curd_model->customquery1("select * from `crm_expense` where `client_id` = ".$frmdata['c_id']." ORDER BY `id` DESC LIMIT 1",array());
						
						$exp_amount = $this->curd_model->get_all('*', 'crm_expense', array('client_id'=>$frmdata['c_id']), 'id', 'ASC');
						foreach ($exp_amount as $ea) {
							if ($ea->stage === 'Dr') {
								$drTotal += $ea->amount;
							} elseif ($ea->stage === 'Cr') {
								$crTotal += $ea->amount;
							}
						}
						
						$expense = $this->curd_model->get_all('*', 'crm_exp_type', array(), 'id', 'ASC');
						foreach ($expense as $exp) {
							$data['exp_type'][$exp->id] = $exp; 
						}
						foreach ($exp_data as $e) {
							$type_name = $data['exp_type'][$e->type_id]->name;
							$exp_type_name[$e->type_id] =$type_name;
						}
						
						$response = [
							'success' => true,
							'remarks_data' => $remarks_data,
							'exp_data' => $exp_data,
							'exp_type_name' => $exp_type_name,
							'drTotal' => $drTotal,
							'crTotal' => $crTotal,
						];
						echo json_encode($response); 
						exit;
						
					}else{
						$error['message']['refrence'] = '<p>Error in slider create please try again.</p>';
					}
				}else{
					foreach($_POST as $key =>$value)
					{
						if ($this->validation->hasError($key)) {
							$error['message'][$key] = $this->validation->getError($key);
						}
					}
						$response = [
						'success' => false,
						'error' => $error
						];
						echo json_encode($response);
						exit;
				}
			}
			else
			{
				$error['message']['refrence'] = '<p>Select Client For Add Expense.</p>';
				$response = [
					'success' => false,
					'error' => $error
					];
					echo json_encode($response);
					exit;
				
			}
		}
		else if($action == 'add_view_document')
        {
			if (!empty($frmdata['c_id'])) 
			{
				$check = $this->validate([
					'link' => ['rules' =>  'required','errors' =>  ['required' => 'Link is required']],
				]);
				if($check)
				{
					$client_name = $this->curd_model->get_1("*","crm_client",array('id'=>$frmdata['c_id']));
					$frmdata = mysql_clean($frmdata);
					$doc_info = array(
						'status' => 'A',
						'insert_time' => date('Y-m-d H:i:s'),
						'last_update' => date('Y-m-d H:i:s'),
						'upload_by' => $session['user_id'],
						'update_by' => $session['user_id'],
						'link' => $frmdata['link'],
						'client_id' => $frmdata['c_id'],
						'query_id' => $frmdata['q_id'],
					);
				
					$sql = $this->curd_model->insert('crm_client_document',$doc_info);
					if($sql){
						$remarks = array(
							'status' => 'A',
							'action_by' => $session['user_id'],
							'action_time' => date('Y-m-d H:i:s'),
							'table_name' => 'crm_client_document',	
							'data_id' => $sql,							
							'remark' => 'Added Document Link of '.$client_name->name,
							'client_id' => $frmdata['c_id'],
						);
						$this->create_remarks($remarks);
						
						$remarks_data = $this->curd_model->customquery1("select * from `crm_remark` where `client_id` = ".$frmdata['c_id']." ORDER BY `id` DESC LIMIT 1",array());
						
						$document_data = $this->curd_model->customquery1("select * from `crm_client_document` where `client_id` = ".$frmdata['c_id']." ORDER BY `id` DESC LIMIT 1",array());
						
						$emp = $this->curd_model->get_all('*', 'crm_login', array(), 'f_name', 'ASC');
						foreach ($emp as $em) {
							$data['user_info'][$em->id] = $em; 
						}

						if (!empty($document_data)) {
							foreach ($document_data as $d) {
								$doc_creater = isset($data['user_info'][$d->upload_by]) ? $data['user_info'][$d->upload_by]->f_name : 'User Not Found';
								$d_creater[$d->id] = $doc_creater;
							}
						}
						
						$response = [
							'success' => true,
							'remarks_data' => $remarks_data,
							'doc_creater' => $d_creater,
							'document_link_data' => $document_data,
						];
					
						
						echo json_encode($response); 
						exit;
						
					}else{
						$error['message']['refrence'] = '<p>Error in slider create please try again.</p>';
					}
				}else{
					foreach($_POST as $key =>$value)
					{
						if ($this->validation->hasError($key)) {
							$error['message'][$key] = $this->validation->getError($key);
						}
					}
						$response = [
						'success' => false,
						'error' => $error
						];
						echo json_encode($response);
						exit;
				}
			}
			else
			{
				$error['message']['refrence'] = '<p>Select Client For Add Expense.</p>';
				$response = [
					'success' => false,
					'error' => $error
					];
					echo json_encode($response);
					exit;
				
			}
		}
		else if($action == 'change_document_status')
		{
			$check = $this->validate([
				'status' => ['rules' =>  'required','errors' =>  ['required' => 'status is required']],
				'id' => ['rules' =>  'required','errors' =>  ['required' => 'Slider is required']],
			]);
			if($check)
			{
				$data = array(
					'last_update' => date('Y-m-d H:i:s'),
					'update_by' => $session['user_id'],
					'status' => (($frmdata['status']=='D')?'A':'D')
				);
				$sql = $this->curd_model->update_table('crm_client_document', $data, array('id'=>$frmdata['id']));
				if($sql){
				   $error['success'] = true;
				   
				   // $emp = $this->curd_model->get_all('*', 'crm_login', array(), 'f_name', 'ASC');
					// foreach ($emp as $em) {
						// $data['user_info'][$em->id] = $em; 
					// }
				  // print_r($frmdata['c_id']);
				   // $remarks = array(
						// 'status' => 'A',
						// 'action_by' => $session['user_id'],
						// 'action_time' => date('Y-m-d H:i:s'),
						// 'table_name' => 'crm_client_document',	
						// 'data_id' => $sql,							
						// 'remark' => 'Deactivate Document Link of '.$client_name->name.' by '.$data['user_info'][$session['user_id']]->f_name,
						// 'client_id' => $frmdata['c_id'],
					// );
					
					//print_r( $remarks);
					//die();
					//$this->create_remarks($remarks);
					
					//$remarks_data = $this->curd_model->customquery1("select * from `crm_remark` where `client_id` = ".$frmdata['c_id']." ORDER BY `id` DESC LIMIT 1",array());
					
					//$error['remark_link'] = $remarks_data;
					
				}else{
					$error['message']['refrence'] = '<span class="frm-error form_err">Error in data storing please try again.</span>';
				}
			}else{
				foreach($_POST as $key =>$value)
				{
					if ($this->validation->hasError($key)) {
						$error['message'][$key] = $this->validation->getError($key);
					}
				}
			}
		}
		else if($action == 'change_Status')
        {
			
			if (!empty($frmdata['c_id'])) 
			{
				$check = $this->validate([
					'edit_status' => ['rules' =>  'required','errors' =>  ['required' => 'Status type is required']],
				]);
				if($check)
				{
					$query = $this->curd_model->customquery1("select * from `crm_client_query` where `client_id` = ".$frmdata['c_id']." ORDER BY `id` DESC LIMIT 1",array());

					$q_status = '';
					foreach($query as $q){
						$q_status = $q->status;
					}
					if($q_status == 'S' || $q_status == 'R'){
						$error['message']['refrence'] = '<p>Query success or reject so it will not change the status.</p>';
						$response = [
							'success' => false,
							'error' => $error
							];
							echo json_encode($response);
							exit;
					}
					else
					{
						$doc_info = $this->curd_model->get_1("link","crm_client_document",array('client_id'=>$frmdata['c_id']));
						// print_r($doc_info);
						
						if (empty($doc_info) && ($frmdata['edit_status'] == 'C' || $frmdata['edit_status'] == 'S')) {
							$error['message']['refrence'] = '<p>Document Link Is Required.</p>';
							$response = [
							'success' => false,
							'error' => $error
							];
							echo json_encode($response);
							exit;
						} else 
						{
							$client_name = $this->curd_model->get_1("*","crm_client",array('id'=>$frmdata['c_id']));
							$frmdata = mysql_clean($frmdata);
							$status_info = array(
								'status' => 'A',
								'update_by' => $session['user_id'],
								'status' => $frmdata['edit_status'],
							);
							$sql = $this->curd_model->update_table('crm_client_query',$status_info,array('id' => $frmdata['edit_q_id']));
							if($sql){
								$client_updated_stage = array(
									'insert_time' => date('Y-m-d H:i:s'),
									'update_by' => $session['user_id'],
									'client_id' => $frmdata['c_id'],	
									'query_id' =>$frmdata['edit_q_id'],						
									'stage' => $frmdata['edit_status'],
								);
								$stage = $this->curd_model->insert('crm_client_updated_stage',$client_updated_stage);
								
								if($frmdata['edit_status']=='S'){
									$email = $client_name->email;
									$client = $client_name->name;
									$mail_settings = $this->curd_model->get_1('*','mail_settings',array('mail_owner'=>'website','template'=>'rating_from'));
									$subject = 'Feedback Form';
									$client_id = data_encode($frmdata['c_id']);  
									$mail_body =  feedback_form($client,$client_id);  
									$mail_response = send_mail($mail_settings, $email, $subject, $mail_body);
								}
							
								$emp = $this->curd_model->get_all('*', 'crm_login', array(), 'f_name', 'ASC');
								foreach ($emp as $em) {
									$data['user_info'][$em->id] = $em; 
								}
								$remarks = array(
									'status' => 'A',
									'action_by' => $session['user_id'],
									'action_time' => date('Y-m-d H:i:s'),
									'table_name' => 'crm_client_query',	
									'data_id' => $sql,							
									'remark' => 'Updated Status of  query by '.$data['user_info'][$session['user_id']]->f_name,
									'client_id' => $frmdata['c_id'],
								);
								$this->create_remarks($remarks);
								$remarks_data = $this->curd_model->customquery1("select * from `crm_remark` where `client_id` = ".$frmdata['c_id']." ORDER BY `id` DESC LIMIT 1",array());
								$Qstatus_data = $this->curd_model->get_1("*","crm_client_query",array('id'=>$frmdata['edit_q_id']));
									$response = [
									'success' => true,
									'remarks_data' => $remarks_data,
									'Qstatus_data' => $Qstatus_data,
								];
								echo json_encode($response); 
								exit;
							}else{
								$error['message']['refrence'] = '<p>Error in slider create please try again.</p>';
							}
						}
					}
				
				}else{
					foreach($_POST as $key =>$value)
					{
						if ($this->validation->hasError($key)) {
							$error['message'][$key] = $this->validation->getError($key);
						}
					}
				}
			}
			else
			{
				$error['message']['refrence'] = '<p>Select Client For Add Expense.</p>';
				
			}
		}
		else if($action == 'update_member')
        {
			if (!empty($frmdata['c_id'])) 
			{
				$check = $this->validate([
					'edit_m_name' => ['rules' =>  'required','errors' =>  ['required' => 'Name is required']],
					'edit_country' => ['rules' =>  'required','errors' =>  ['required' => 'country is required']],
					'edit_email' => ['rules' =>  'required','errors' =>  ['required' => 'Email Address is required']],
					'edit_country_code' => ['rules' =>  'required','errors' =>  ['required' => 'Code is required']],
					'edit_contact_number' => ['rules' =>  'required','errors' =>  ['required' => 'Contact Number is required']],
					'edit_relation' => ['rules' =>  'required','errors' =>  ['required' => 'Relation is required']],
				]);
				if($check)
				{
					$client_name = $this->curd_model->get_1("*","crm_client",array('id'=>$frmdata['c_id']));
					$frmdata = mysql_clean($frmdata);
					
					$member_info = array(
						'status' => 'A',
						'update_by' => $session['user_id'],
						'name' => $frmdata['edit_m_name'],
						'email' => $frmdata['edit_email'],
						'client_id' => $frmdata['c_id'],
						'relation' => $frmdata['edit_relation'],
						'country_id' => $frmdata['edit_country'],
						'country_code' => $frmdata['edit_country_code'],
						'mobile_number' => $frmdata['edit_contact_number'],
					);
					$sql = $this->curd_model->update_table('crm_member',$member_info,array('id' => $frmdata['edit_m_id']));
					if($sql){
						$emp = $this->curd_model->get_all('*', 'crm_login', array(), 'f_name', 'ASC');
						foreach ($emp as $em) {
							$data['user_info'][$em->id] = $em; 
						}
						$remarks = array(
							'status' => 'A',
							'action_by' => $session['user_id'],
							'action_time' => date('Y-m-d H:i:s'),
							'table_name' => 'crm_member',	
							'data_id' => $sql,							
							'remark' => 'Updated Member information of '.$client_name->name.' by '.$data['user_info'][$session['user_id']]->f_name,
							'client_id' => $frmdata['c_id'],
						);
						$this->create_remarks($remarks);
						$remarks_data = $this->curd_model->customquery1("select * from `crm_remark` where `client_id` = ".$frmdata['c_id']." ORDER BY `id` DESC LIMIT 1",array());
						$member_data = $this->curd_model->customquery1("select * from `crm_member` where `id` = ".$frmdata['edit_m_id']." ORDER BY `id` DESC LIMIT 1",array());
						
						$countries = $this->curd_model->get_all('*', 'crm_countries', array(), 'name', 'ASC');
						$data['country_info'] = array();

						foreach ($countries as $cnt) {
							$data['country_info'][$cnt->id] = $cnt;
						}

						$country_name = array();

						foreach ($member_data as $q) {
							$m_country_name = isset($data['country_info'][$q->country_id]) ? $data['country_info'][$q->country_id]->name : '';
							$country_name[$q->id] = $m_country_name;
						}

						
						$response = [
							'success' => true,
							'remarks_data' => $remarks_data,
							'member_data' => $member_data,
							'member_of' => $client_name->name,
							'country_name'=>$country_name,
						];
						echo json_encode($response); 
						exit;
					}else{
						$error['message']['refrence'] = '<p>Error in slider create please try again.</p>';
						$response = [
						'success' => false,
						'error' => $error
						];
						echo json_encode($response);
						exit;
					}
				}else
				{
					foreach($_POST as $key =>$value)
					{
						if ($this->validation->hasError($key)) {
							$error['message'][$key] = $this->validation->getError($key);
						}
					}
						$response = [
						'success' => false,
						'error' => $error
						];
						echo json_encode($response);
						exit;
				}
			}
			else
			{
				$error['message']['refrence'] = '<p>Select Client For Add Member.</p>';
					$response = [
						'success' => false,
						'error' => $error
					];
					echo json_encode($response);
					exit;
				
			}
		}
		
		else if ($action == 'rating') 
		{
				if (!empty($frmdata['c_id'])) {
					$check = $this->validate([
						'rating' => ['rules' => 'required', 'errors' => ['required' => 'rating is required']],
					]);
					if ($check) 
					{
						$checkPrevRating = $this->curd_model->get_1("*","crm_rating",array('rating_by'=>$session['user_id'],'client_id'=>$frmdata['c_id']));
						
						if(empty($checkPrevRating))
						{	
							$frmdata = mysql_clean($frmdata);
							$ratings_info = array(
								'status' => 'A',
								'action_time' => date('Y-m-d H:i:s'),
								'rating_by' => $session['user_id'],
								'ratings' => $frmdata['rating'],
								'client_id' => $frmdata['c_id'],
							);

							$sql = $this->curd_model->insert('crm_rating', $ratings_info);
							if ($sql) {
								$client_name = $this->curd_model->get_1("*","crm_client",array('id'=>$frmdata['c_id']));
								$emp = $this->curd_model->get_all('*', 'crm_login', array(), 'f_name', 'ASC');
								foreach ($emp as $em) {
									$data['user_info'][$em->id] = $em; 
								}
								$remarks = array(
								'status' => 'A',
								'action_by' => $session['user_id'],
								'action_time' => date('Y-m-d H:i:s'),
								'table_name' => 'crm_rating',	
								'data_id' => $sql,							
								'remark' => 'You have given '.$frmdata['rating'].' stars rating to '.$client_name->name.' by '.$data['user_info'][$session['user_id']]->f_name,
								'client_id' => $frmdata['c_id'],
							);
							$this->create_remarks($remarks);
								$remarks_data = $this->curd_model->customquery1("select * from `crm_remark` where `client_id` = ".$frmdata['c_id']." ORDER BY `id` DESC LIMIT 1",array());
								$response = [
									'success' => true,
									'remarks_data' => $remarks_data
								];
								echo json_encode($response); 
								exit;
							} else {
								$error['message']['refrence'] = '<p>Error in remarks add please try again.</p>';
								$response = [
								'success' => false,
								'error' => $error
								];
								echo json_encode($response);
								exit;
							}	
						}else{
							$error['message']['refrence'] = '<p>You have already given rating to this client.</p>';
								$response = [
								'success' => false,
								'error' => $error
								];
								echo json_encode($response);
								exit;
						}
					}
					else {
						foreach ($_POST as $key => $value) {
							if ($this->validation->hasError($key)) {
								$error['message'][$key] = $this->validation->getError($key);
							}
						}
						$response = [
						'success' => false,
						'error' => $error
					];
					echo json_encode($response);
					exit;
					}
				} else {
					$error['message']['refrence'] = '<p>Select Client For Add Remarks.</p>';
					$response = [
						'success' => false,
						'error' => $error
					];
					echo json_encode($response);
					exit;
				}
		}
		else if ($action == 'catch_rank_from_stream') 
		{
			// print_r($frmdata);
			$hos = $this->curd_model->get_all('*', 'hospitals', array('main_hospital'=>$frmdata['stream']), 'name', 'ASC');
			foreach($hos as $hs){
				$error['hos'][] = array('name'=>$hs->name,'id'=>$hs->id,'address'=>$hs->address);
			}
		}
		else if ($action == 'catch_total_members') 
		{
			//print_r($frmdata);
			$q = $this->curd_model->get_all('*', 'crm_query_member_table', array('query_id'=>$frmdata['q_id']), 'id', 'ASC');
			// foreach($hos as $hs){
				// $error['hos'][] = array('name'=>$hs->name,'id'=>$hs->id,'address'=>$hs->address);
			// }
			$error['totalMembers'] = count($q);
		}
		else if ($action == 'catch_expense_details') 
		{
			$error['expense_result'] = $this->curd_model->get_all("*", "crm_expense", array('query_id' => $frmdata['q_id']),'id','ASC');
			$error['expense_result'];
			
			$error['drTotal'] = 0;
			$error['crTotal'] = 0;
			
			$expense = $this->curd_model->get_all('*', 'crm_exp_type', array(), 'id', 'ASC');
			foreach ($expense as $exp) {
				$data['exp_type'][$exp->id] = $exp; 
			}
			foreach ($error['expense_result'] as $e) {
				 if ($e->stage === 'Dr') {
					$error['drTotal'] += $e->amount;
				} elseif ($e->stage === 'Cr') {
					$error['crTotal'] += $e->amount;
				}
				$type_name = $data['exp_type'][$e->type_id]->name;
				$error['exp_type_name'][$e->type_id] =$type_name;
			}
		}
		echo json_encode($error);
	}
	public function create_client($client_info)
	{
		$client_info = mysql_clean($client_info);
		$data = array(
			'status' => 'A',
			'create_at' => date('Y-m-d H:i:s'),
			'create_by' => $client_info['create_by'],
			'country_id' => $client_info['country_id'],
			'name' => $client_info['name'],
			'email' => $client_info['email'],
			'country_code' => $client_info['country_code'],
			'mobile_number' => $client_info['mobile_number'],
			'dob' => $client_info['dob'],
			'marriage_anniversary' => $client_info['marriage_anniversary'],
			'rating' => $client_info['rating']
		);
		$insert_id = $this->curd_model->insert('crm_client', $data);
		if($insert_id){
				
			$info[] = array(
				'status' => 'A',
				'last_update' => date('Y-m-d H:i:s'),
				'update_by' => $client_info['create_by'],
				'client_id' => $insert_id,
				'type' => 'client',
				'info_type' => 'mobile',
				'info_value' => $client_info['mobile_number'],
				'is_patient' => 0,
			);
			$info[] = array(
				'status' => 'A',
				'last_update' => date('Y-m-d H:i:s'),
				'update_by' => $client_info['create_by'],
				'client_id' => $insert_id,
				'type' => 'client',
				'info_type' => 'email',
				'info_value' => $client_info['email'],
				'is_patient' => 0,
			);
			$info[] = array(
				'status' => 'A',
				'last_update' => date('Y-m-d H:i:s'),
				'update_by' => $client_info['create_by'],
				'client_id' => $insert_id,
				'type' => 'client',
				'info_type' => 'name',
				'info_value' => $client_info['name'],
				'is_patient' => 0,
			);
			$query = $this->curd_model->insert_batch_data('crm_client_info',$info);
			if($query)
			{
				return true;
			}
			else
			{
				return false;
			}
		}else{
			return false;
		}
	}
	
	public function create_remarks($remark)
	{
		$remark = mysql_clean($remark);
		$data = array(
				'status' => 'A',
				'action_by' => $remark['action_by'],
				'action_time' => date('Y-m-d H:i:s'),
				'table_name' => $remark['table_name'],				
				'data_id' => $remark['data_id'],				
				'remark' => $remark['remark'],
				'client_id' => $remark['client_id'],
		);
		$insert_id = $this->curd_model->insert('crm_remark', $data);
		if($insert_id)
		{
			return true;
		}else
		{
			return false;
		}
	}
 
}

?>