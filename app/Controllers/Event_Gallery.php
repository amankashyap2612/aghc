<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CurdModel;

class Event_Gallery extends BaseController
{
	public function action_update($action = null)
	{
		$data['session'] = $this->session->get('adminlogin');
		
        $error = array('success' => false,'error_token'=>array('cname'=>csrf_token(),'cvalue'=>csrf_hash()), 'message' =>array(),'border'=>true);
        $frmdata = $this->request->getPost();
        
		if($action == "upload_event_category_img")
		{
			$doc =$this->request->getFile('event_cat_images');
			if($doc->isValid())
			{
				$docValidationRule = [
				'event_cat_images' =>[
					'label' => 'Image File',
					'rules' => 'uploaded[event_cat_images]'
									. '|mime_in[event_cat_images,image/png,image/jpg,image/jpeg]'
									. '|max_size[event_cat_images,2000]'
									. '|max_dims[event_cat_images,800,600]',
				],
				];
				
				if($this->validate($docValidationRule))
				{
					$file = $doc->getRandomName();
					if(! $doc->hasMoved())
					{
						$doc->move(ROOTPATH .'assets/images/event_category', $file);
						$upload = array(
							'status' => 'A',
							'upload_time' => date('Y-m-d H:i:s'),
							'upload_by'   => $data['session']['user_id'],
							'purpose'     => 'event_category',
							'location'     => 'event_category/'. $file,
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
		else if($action == "add_event_category")
		{
			$check = $this->validate([
				'image_id' =>['rules' => 'required','errors' =>['required' =>'Image is required']],
				'name' =>['rules' => 'required','errors' =>['required' =>'Name is required']],
				'alt' =>['rules' => 'required','errors' =>['required' =>'Alt is required']], 
				'url' =>['rules' => 'required','errors' =>['required' =>'Url is required']], 
			]);
			if($check)
				{ 
					$frmdata = mysql_clean($frmdata);
					$event_cat = array(
						'status' => 'A',
						'last_update' => date('Y-m-d H:i:s'),
						'update_by'   => $data['session']['user_id'],
						'img_id'	  => $frmdata['image_id'],
						'name'	 	  => $frmdata['name'],
						'alt'	  => $frmdata['alt'], 
						'url'	  => $frmdata['url'], 
						);
					$sql = $this->curd_model->insert('event_gallery', $event_cat);
					if($sql)
						{
							$error['success'] = true;
						}
					else
					{
						$error['message']['reference'] ='<p>Error in Add Events</p>';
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
		
		else if($action == "change_event_category_status")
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
					$change = $this->curd_model->update_table('event_gallery', $status, array('id'=>$frmdata['id']));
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
			else if($action == "update_events_category")	
				{
					$check = $this->validate([
						'edt_image_id' =>['rules' => 'required','errors' =>['required' =>'Image is required']],
						'edt_name' =>['rules' => 'required','errors' =>['required' =>'Name is required']], 
						'edt_alt' =>['rules' => 'required','errors' =>['required' =>'Alt is required']],
						'edt_url' =>['rules' => 'required','errors' =>['required' =>'Url is required']],
					]);
					if($check)
					{
						$upload = array
						(
							'last_update' => date('Y-m-d H:i:s'),
							'update_by'   => $data['session']['user_id'],
							'img_id'	  => $frmdata['edt_image_id'],
							'name'	 	  => $frmdata['edt_name'],
							'alt'	  => $frmdata['edt_alt'],
							'url'	  => $frmdata['edt_url'],
						);
						$sql = $this->curd_model->update_table('event_gallery', $upload, array('id'=>$frmdata['event_cat_id']));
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

