<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CurdModel;

class HospitalCategory extends BaseController
{
	
	public function action_update($action = null)
	{
		$data['session'] = $this->session->get('adminlogin');
        $error = array('success' => false,'error_token'=>array('cname'=>csrf_token(),'cvalue'=>csrf_hash()), 'message' =>array(),'border'=>true);
        $frmdata = $this->request->getPost();
		if($action == "add")
		{
			$check = $this->validate([
				'name' =>['rules' => 'required','errors' =>['required' =>'Name is required']],
				'sort_count' =>['rules' => 'required','errors' =>['required' =>'Name is required']],
			]);
			if($check)
				{ 
					$frmdata = mysql_clean($frmdata);
					$product = array(
						'status' => 'A',
						'last_update' => date('Y-m-d H:i:s'),
						'update_by'   => $data['session']['user_id'],
						'name'	 	  => $frmdata['name'],
						'sort_count'	 	  => $frmdata['sort_count'],
						);
					$sql = $this->curd_model->insert('main_hospital', $product);
					if($sql)
						{
							$error['success'] = true;
						}
					else
					{
						$error['message']['reference'] ='<p>Error in Add Product</p>';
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
		else if($action == "change_hospitals_status")
		{
			$check = $this->validate([
					'status' => ['rules' =>  'required','errors' =>  ['required' => 'Status is required']],
					'id' => ['rules' =>  'required','errors' =>  ['required' => 'Object is required']]
				]);

			if($check)
			{

				$status = array(
				'last_update' => date('Y-m-d H:i:s'),
				'update_by'   => $data['session']['user_id'],
				'status'      =>(($frmdata['status']== 'D')?'A':'D')
				);
				$change = $this->curd_model->update_table('hospitals', $status, array('id'=>$frmdata['id']));
				if($change){
					// $this->visitor_history($frmdata['v_id'], 'Candidate updated', $frmdata['remarks']);
						$error['success'] = true;
					}else{
						$error['message']['refrence'] = '<span class="frm-error form_err">Error in data storing please try again.</span>';
					}
			}
			else
			{

				foreach($_POST as $Key => $value)
				{
					if ($this->validation->hasError($key)) {
							$error['message'][$key] = $this->validation->getError($key);
						}
				}
			}
				
		}
		else if($action == "update_hospitals")	
		{
			$check = $this->validate([
				'edt_image_id' =>['rules' => 'required','errors' =>['required' =>'Image is required']],
				'edt_name' =>['rules' => 'required','errors' =>['required' =>'Name is required']], 
				'edt_address' =>['rules' => 'required','errors' =>['required' =>'Address is required']],
				'edt_title' =>['rules' => 'required','errors' =>['required' =>'Title is required']],
				'edt_alt' =>['rules' => 'required','errors' =>['required' =>'Alt is required']],
				'edt_main_hospital' =>['rules' => 'required','errors' =>['required' =>'Hospital is required']],
			]);
			if($check)
			{
				$upload = array
				(
					'last_update' => date('Y-m-d H:i:s'),
					'update_by'   => $data['session']['user_id'],
					'img_id'	  => $frmdata['edt_image_id'],
					'name'	 	  => $frmdata['edt_name'],
					'main_hospital'	 	  => $frmdata['edt_main_hospital'],
					'address' => $frmdata['edt_address'], 
					'alt' => $frmdata['edt_alt'], 
					'title' => $frmdata['edt_title'], 
				);
				$sql = $this->curd_model->update_table('hospitals', $upload, array('id'=>$frmdata['hospital_id']));
				if($sql){
				// $this->visitor_history($frmdata['v_id'], 'Candidate updated', $frmdata['remarks']);
					$error['success'] = true;
				}else{
					$error['message']['refrence'] = '<span class="frm-error form_err">Error in data storing please try again.</span>';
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
		else if($action == "add_doctors_category")
		{
			$check = $this->validate([
				'name' =>['rules' => 'required','errors' =>['required' =>'Category Name is required']],
				
			]);
			if($check)
			{
				$add = array(
					'status'      => 'A',
					'last_update' =>date('Y-m-d H:i:s'),
					'update_by'	  =>$data['session']['user_id'],
					'name'        =>$frmdata['name']
				);
				$sql = $this->curd_model->insert('doctor_category', $add);
				if($sql)
				{
					$error['success'] = true;
				}
				else
				{
					$error['message']['refernece'] = '<p>Error In Add Category</p>';
				}
			}
			else
			{
				foreach($_POST as $key =>$value)
				{
					if($this->validation-hasError($key))
					{
						$error['message'][$key] = $this->validation->getError($key);
					}
				}
			}
		}
		else if($action == "update_doctors_category")
		{
			$check = $this->validate([
				'edt_name' =>['rules' => 'required','errors' =>['required' =>'Category Name is required']],
			]);
			if($check)
			{
				$add = array(
					'status'      => 'A',
					'last_update' =>date('Y-m-d H:i:s'),
					'update_by'	  =>$data['session']['user_id'],
					'name'        =>$frmdata['edt_name']
				);
				$sql = $this->curd_model->update_table('doctor_category', $add, array('id'=>$frmdata['doctor_id']));
				if($sql)
				{
					$error['success'] = true;
				}
				else
				{
					$error['message']['refernece'] = '<p>Error In Update Category</p>';
				}
			}
			else
			{
				foreach($_POST as $key =>$value)
				{
					if($this->validation-hasError($key))
					{
						$error['message'][$key] = $this->validation->getError($key);
					}
				}
			}
		}
		else if($action == "change_doctor_category_status")
		{
			$check = $this->validate([
					'status' => ['rules' =>  'required','errors' =>  ['required' => 'Status is required']],
					'id' => ['rules' =>  'required','errors' =>  ['required' => 'Object is required']]
				]);

			if($check)
			{

				$status = array(
				'last_update' => date('Y-m-d H:i:s'),
				'update_by'   => $data['session']['user_id'],
				'status'      =>(($frmdata['status']== 'D')?'A':'D')
				);
				$change = $this->curd_model->update_table('doctor_category', $status, array('id'=>$frmdata['id']));
				if($change){
					// $this->visitor_history($frmdata['v_id'], 'Candidate updated', $frmdata['remarks']);
						$error['success'] = true;
					}else{
						$error['message']['refrence'] = '<span class="frm-error form_err">Error in data storing please try again.</span>';
					}
			}
			else
			{

				foreach($_POST as $Key => $value)
				{
					if ($this->validation->hasError($key)) {
							$error['message'][$key] = $this->validation->getError($key);
						}
				}
			}
				
		}

		echo json_encode($error);
	}
}
?>

