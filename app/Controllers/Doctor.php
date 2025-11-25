<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CurdModel;

class Doctor extends BaseController
{
	public function action_update($action = null)
	{
		$data['session'] = $this->session->get('adminlogin');
		
        $error = array('success' => false,'error_token'=>array('cname'=>csrf_token(),'cvalue'=>csrf_hash()), 'message' =>array(),'border'=>true);
        $frmdata = $this->request->getPost();
        
		if($action == "upload_doctors_img")
		{
			$doc =$this->request->getFile('doctor_images');
			if($doc->isValid())
			{
				$docValidationRule = [
				'doctor_images' =>[
					'label' => 'Image File',
					'rules' => 'uploaded[doctor_images]'
									. '|mime_in[doctor_images,image/png,image/jpg,image/jpeg]'
									. '|max_size[doctor_images,2000]'
									. '|max_dims[doctor_images,240,240]',
				],
				];
				
				if($this->validate($docValidationRule))
				{
					$file = $doc->getRandomName();
					if(! $doc->hasMoved())
					{
						$doc->move(ROOTPATH .'assets/images/doctor', $file);
						$upload = array(
							'status' => 'A',
							'upload_time' => date('Y-m-d H:i:s'),
							'upload_by'   => $data['session']['user_id'],
							'purpose'     => 'doctor',
							'location'     => 'doctor/'. $file,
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
		else if($action == "add_doctors")
		{
			$check = $this->validate([
				'name' =>['rules' => 'required','errors' =>['required' =>'Name is required']],
				'category' =>['rules' => 'required','errors' =>['required' =>'Category is required']],
				'description' =>['rules' => 'required','errors' =>['required' =>'Description is required']],
				'alt' =>['rules' => 'required','errors' =>['required' =>'Alt is required']],
				'title' =>['rules' => 'required','errors' =>['required' =>'Title is required']],
				'hospital' =>['rules' => 'required','errors' =>['required' =>'Title is required']]
			]);
			if($check)
			{
				$doc =$this->request->getFile('doctor_images');
				if($doc->isValid())
				{
					$docValidationRule = [
					'doctor_images' =>[
						'label' => 'Image File',
						'rules' => 'uploaded[doctor_images]'
										. '|mime_in[doctor_images,image/png,image/jpg,image/jpeg]'
										. '|max_size[doctor_images,2000]'
										. '|max_dims[doctor_images,150,150]',
					],
					];
					
					if($this->validate($docValidationRule))
					{
						$file = $doc->getRandomName();
						if(! $doc->hasMoved())
						{
							$doc->move(ROOTPATH .'assets/images/doctor', $file);
							$upload = array(
								'status' => 'A',
								'upload_time' => date('Y-m-d H:i:s'),
								'upload_by'   => $data['session']['user_id'],
								'purpose'     => 'doctor',
								'location'     => 'doctor/'. $file,
							);
							$image_id = $this->curd_model->insert('images', $upload);
							if ($image_id) {
								$frmdata = mysql_clean($frmdata);
								$product = array(
									'status' => 'A',
									'last_update' => date('Y-m-d H:i:s'),
									'update_by'   => $data['session']['user_id'],
									'img_id'	  => $image_id,
									'name'	 	  => $frmdata['name'],
									'description' => $frmdata['description'],
									'profile'	  => $frmdata['category'],
									'alt'	  => $frmdata['alt'],
									'title'	  => $frmdata['title'],
									'main_hospital'	  => $frmdata['hospital']
								);
								$sql = $this->curd_model->insert('doctors', $product);
								if($sql)
								{
									$error['success'] = true;
								}
								else
								{
									$error['message']['reference'] ='<p>Error in Add Product</p>';
								}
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
		else if($action == "change_doctor_status")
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
				$change = $this->curd_model->update_table('doctors', $status, array('id'=>$frmdata['id']));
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
		else if($action == "update_doctor")	
		{
			$check = $this->validate([
				'edt_image_id' =>['rules' => 'required','errors' =>['required' =>'Image is required']],
				'edt_name' =>['rules' => 'required','errors' =>['required' =>'Name is required']],
				'edt_category' =>['rules' => 'required','errors' =>['required' =>'Category is required']],
				'edt_description' =>['rules' => 'required','errors' =>['required' =>'Description is required']],
				'edt_alt' =>['rules' => 'required','errors' =>['required' =>'Alt is required']],
				'edt_title' =>['rules' => 'required','errors' =>['required' =>'Title is required']],
				'doctor_id' =>['rules' => 'required','errors' =>['required' =>'Object is required']],
				'edt_hospital' =>['rules' => 'required','errors' =>['required' =>'Object is required']]
			]);
			if($check)
			{
				$image_id = $frmdata['edt_image_id'];
				$doc =$this->request->getFile('edit_doctor_images');
				if($doc->isValid())
				{
					$docValidationRule = [
					'edit_doctor_images' =>[
						'label' => 'Image File',
						'rules' => 'uploaded[edit_doctor_images]'
										. '|mime_in[edit_doctor_images,image/png,image/jpg,image/jpeg]'
										. '|max_size[edit_doctor_images,2000]'
										. '|max_dims[edit_doctor_images,150,150]',
					],
					];
					
					if($this->validate($docValidationRule))
					{
						$file = $doc->getRandomName();
						if(! $doc->hasMoved())
						{
							$doc->move(ROOTPATH .'assets/images/doctor', $file);
							$upload = array(
								'status' => 'A',
								'upload_time' => date('Y-m-d H:i:s'),
								'upload_by'   => $data['session']['user_id'],
								'purpose'     => 'doctor',
								'location'     => 'doctor/'. $file,
							);
							$image_id = $this->curd_model->insert('images', $upload);
							if ($image_id) {
								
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
				
				$upload = array
				(
					'last_update' => date('Y-m-d H:i:s'),
					'update_by'   => $data['session']['user_id'],
					'img_id'	  => $image_id,
					'name'	 	  => $frmdata['edt_name'],
					'description' => $frmdata['edt_description'],
					'profile'	 => $frmdata['edt_category'],
					'alt'	  => $frmdata['edt_alt'],
					'title'	  => $frmdata['edt_title'],
					'main_hospital'	  => $frmdata['edt_hospital']
				);
				$sql = $this->curd_model->update_table('doctors', $upload, array('id'=>$frmdata['doctor_id']));
				if($sql){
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
				'url' =>['rules' => 'required','errors' =>['required' =>'URL Name is required']],
				'parent_id' =>['rules' => 'required','errors' =>['required' =>'Parent is required']]
			]);
			if($check)
			{
				$doc =$this->request->getFile('icon_file');
				if($doc->isValid())
				{
					$docValidationRule = [
					'icon_file' =>[
						'label' => 'Image File',
						'rules' => 'uploaded[icon_file]'
										. '|mime_in[icon_file,image/png,image/svg+xml]'
										. '|max_size[icon_file,200]'
					],
					];
					
					if($this->validate($docValidationRule))
					{
						$file = $doc->getRandomName();
						if(! $doc->hasMoved())
						{
							$doc->move(ROOTPATH .'assets/images/doctor_category', $file);
							$upload = array(
								'status' => 'A',
								'upload_time' => date('Y-m-d H:i:s'),
								'upload_by'   => $data['session']['user_id'],
								'purpose'     => 'doctor_category',
								'location'     => 'doctor_category/'. $file,
							);
							$image_id = $this->curd_model->insert('images', $upload);
							if ($image_id) {
								$frmdata = mysql_clean($frmdata);
								$add = array(
									'status'      => 'A',
									'last_update' =>date('Y-m-d H:i:s'),
									'update_by'	  =>$data['session']['user_id'],
									'parent_id'   =>$frmdata['parent_id'],
									'name'        =>$frmdata['name'],
									'url'        =>$frmdata['url'],
									'img_id'        =>$image_id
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
				else if($frmdata['parent_id'] != 0)
				{
					$frmdata = mysql_clean($frmdata);
					$add = array(
						'status'      => 'A',
						'last_update' =>date('Y-m-d H:i:s'),
						'update_by'	  =>$data['session']['user_id'],
						'parent_id'   =>$frmdata['parent_id'],
						'name'        =>$frmdata['name'],
						'url'         =>$frmdata['url'],
						'img_id'      =>0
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
				'edt_url' =>['rules' => 'required','errors' =>['required' =>'URL is required']],
				'edt_parent_id' =>['rules' => 'required','errors' =>['required' =>'Parent is required']],
				'doctor_id' =>['rules' => 'required','errors' =>['required' =>'Doctor is required']]
			]);
			if($check)
			{
				$image_id = $frmdata['img_id'];
				$doc =$this->request->getFile('icon_file');
				if($doc->isValid())
				{
					$docValidationRule = [
					'icon_file' =>[
						'label' => 'Image File',
						'rules' => 'uploaded[icon_file]'
										. '|mime_in[icon_file,image/png,image/svg+xml]'
										. '|max_size[icon_file,200]'
					],
					];
					
					if($this->validate($docValidationRule))
					{
						$file = $doc->getRandomName();
						if(! $doc->hasMoved())
						{
							$doc->move(ROOTPATH .'assets/images/doctor_category', $file);
							$upload = array(
								'status' => 'A',
								'upload_time' => date('Y-m-d H:i:s'),
								'upload_by'   => $data['session']['user_id'],
								'purpose'     => 'doctor_category',
								'location'     => 'doctor_category/'. $file,
							);
							$image_id = $this->curd_model->insert('images', $upload);
							if ($image_id) {
								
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
				
				$add = array(
					'status'      => 'A',
					'last_update' =>date('Y-m-d H:i:s'),
					'update_by'	  =>$data['session']['user_id'],
					'parent_id' =>$frmdata['edt_parent_id'],
					'name'        =>$frmdata['edt_name'],
					'url'        =>$frmdata['edt_url'],
					'img_id'        =>$image_id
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

