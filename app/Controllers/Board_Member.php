<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CurdModel;

class Board_Member extends BaseController
{
	public function action_update($action = null)
	{
		$data['session'] = $this->session->get('adminlogin');
		
        $error = array('success' => false,'error_token'=>array('cname'=>csrf_token(),'cvalue'=>csrf_hash()), 'message' =>array(),'border'=>true);
        $frmdata = $this->request->getPost();
        
		if($action == "upload_member_img")
		{
			$doc =$this->request->getFile('member_images');
			if($doc->isValid())
			{
				$docValidationRule = [
				'member_images' =>[
					'label' => 'Image File',
					'rules' => 'uploaded[member_images]'
									. '|mime_in[member_images,image/png,image/jpg,image/jpeg]'
									. '|max_size[member_images,2000]'
									. '|max_dims[member_images,240,240]',
				],
				];
				
				if($this->validate($docValidationRule))
				{
					$file = $doc->getRandomName();
					if(! $doc->hasMoved())
					{
						$doc->move(ROOTPATH .'assets/images/board_member', $file);
						$upload = array(
							'status' => 'A',
							'upload_time' => date('Y-m-d H:i:s'),
							'upload_by'   => $data['session']['user_id'],
							'purpose'     => 'board_member',
							'location'     => 'board_member/'. $file,
						);
						$sql = $this->curd_model->insert('images', $upload);
						if ($sql) {
							$error['success'] = true;
						} else {
							$error['message']['refrence'] = '<p >Error in storing Image please try again.</p>';
						}
					}
					else
					{
						$upload_file = false;
						$error['message']['fileerrors'] = $this->validator->getErrors();
					}
				}
			}
		}
		else if($action == "add_member")
		{
			$check = $this->validate([
				'image_id' =>['rules' => 'required','errors' =>['required' =>'Image is required']],
				'name' =>['rules' => 'required','errors' =>['required' =>'Name is required']],
				'position' =>['rules' => 'required','errors' =>['required' =>'Position is required']],
				'description' =>['rules' => 'required','errors' =>['required' =>'Description is required']],
				'alt' =>['rules' => 'required','errors' =>['required' =>'Alt is required']],
				'title' =>['rules' => 'required','errors' =>['required' =>'Title is required']],
				'type' =>['rules' => 'required','errors' =>['required' =>'Type is required']],
			]);
			if($check)
				{
					$frmdata = mysql_clean($frmdata);
					$member = array(
						'status' => 'A',
						'last_update' => date('Y-m-d H:i:s'),
						'update_by'   => $data['session']['user_id'],
						'img_id'	  => $frmdata['image_id'],
						'name'	 	  => $frmdata['name'],
						'description' => $frmdata['description'],
						'position'	  => $frmdata['position'],
						'type'        => $frmdata['type'],
						'alt'	  => $frmdata['alt'],
						'title'	  => $frmdata['title'],
						);
					$sql = $this->curd_model->insert('board_member', $member);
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
		
		else if($action == "change_member_status")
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
					$change = $this->curd_model->update_table('board_member', $status, array('id'=>$frmdata['id']));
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
			else if($action == "update_member")	
				{
					$check = $this->validate([
						'edt_image_id' =>['rules' => 'required','errors' =>['required' =>'Image is required']],
						'edt_name' =>['rules' => 'required','errors' =>['required' =>'Name is required']],
						'edt_position' =>['rules' => 'required','errors' =>['required' =>'Position is required']],
						'edt_description' =>['rules' => 'required','errors' =>['required' =>'Description is required']],
						'edt_alt' =>['rules' => 'required','errors' =>['required' =>'Alt is required']],
						'edt_title' =>['rules' => 'required','errors' =>['required' =>'Title is required']],
						'edt_type' =>['rules' => 'required','errors' =>['required' =>'Type is required']],
					]);
					if($check)
					{
						$upload = array
						(
							'last_update' => date('Y-m-d H:i:s'),
							'update_by'   => $data['session']['user_id'],
							'img_id'	  => $frmdata['edt_image_id'],
							'name'	 	  => $frmdata['edt_name'],
							'description' => $frmdata['edt_description'],
							'position'	 => $frmdata['edt_position'],
							'type'       => $frmdata['edt_type'],
							'alt'	  => $frmdata['edt_alt'],
							'title'	  => $frmdata['edt_title'],
						);
						$sql = $this->curd_model->update_table('board_member', $upload, array('id'=>$frmdata['doctor_id']));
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

