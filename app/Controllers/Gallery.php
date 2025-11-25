<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CurdModel;

class Gallery extends BaseController
{
	public function action_update($action = null)
	{
		$data['session'] = $this->session->get('adminlogin');
		
        $error = array('success' => false,'error_token'=>array('cname'=>csrf_token(),'cvalue'=>csrf_hash()), 'message' =>array(),'border'=>true);
        $frmdata = $this->request->getPost();
        
		if($action == "upload_gallery_images")
		{ 
			$doc =$this->request->getFile('gallery_images');
			if($doc->isValid())
			{
				$docValidationRule = [
				'gallery_images' =>[
					'label' => 'Image File',
					'rules' => 'uploaded[gallery_images]'
									. '|mime_in[gallery_images,image/png,image/jpg,image/jpeg]'
									. '|max_size[gallery_images,2000]'
									. '|max_dims[gallery_images,800,600]',
				],
				];
				
				if($this->validate($docValidationRule))
				{
					$file = $doc->getRandomName();
					if(! $doc->hasMoved())
					{
						$doc->move(ROOTPATH .'assets/images/gallery_images', $file);
						$upload = array(
							'status' => 'A',
							'upload_time' => date('Y-m-d H:i:s'),
							'upload_by'   => $data['session']['user_id'],
							'purpose'     => 'gallery_images',
							'location'     => 'gallery_images/'. $file,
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
		else if($action == "add_gallery")
		{
			$check = $this->validate([
				'image_id' =>['rules' => 'required','errors' =>['required' =>'Image is required']],
				'name' =>['rules' => 'required','errors' =>['required' =>'Name is required']],
				'alt' =>['rules' => 'required','errors' =>['required' =>'Alt is required']], 
				'title' =>['rules' => 'required','errors' =>['required' =>'Title is required']], 
				'category' =>['rules' => 'required','errors' =>['required' =>'Category is required']], 
			]);
			if($check)
				{ 
					$frmdata = mysql_clean($frmdata);
					$gallery = array(
						'status' => 'A',
						'last_update' => date('Y-m-d H:i:s'),
						'update_by'   => $data['session']['user_id'],
						'img_id'	  => $frmdata['image_id'],
						'name'	 	  => $frmdata['name'],
						'alt'	  => $frmdata['alt'], 
						'title'	  => $frmdata['title'],
                        'cat_name' =>$frmdata['category'] 
						);
					$sql = $this->curd_model->insert('gallery_images', $gallery);
					if($sql)
						{
							$error['success'] = true;
						}
					else
					{
						$error['message']['reference'] ='<p>Error in Add Gallery</p>';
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
		
		else if($action == "change_gallery_status")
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
					$change = $this->curd_model->update_table('gallery_images', $status, array('id'=>$frmdata['id']));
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
			else if($action == "update_gallery")	
				{
					$check = $this->validate([
						'edt_image_id' =>['rules' => 'required','errors' =>['required' =>'Image is required']],
						'edt_name' =>['rules' => 'required','errors' =>['required' =>'Name is required']], 
						'edt_alt' =>['rules' => 'required','errors' =>['required' =>'Alt is required']],
						'edt_category' =>['rules' => 'required','errors' =>['required' =>'Category is required']],
						'edt_title' =>['rules' => 'required','errors' =>['required' =>'Title is required']],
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
							'cat_name'	  => $frmdata['edt_category'],
							'title'	  => $frmdata['edt_title'],
						);
						$sql = $this->curd_model->update_table('gallery_images', $upload, array('id'=>$frmdata['gallery_id']));
						if($sql){
						 
							$error['success'] = true;
						}else{
							$error['message']['refrence'] = '<span class="frm-error form_err">Error in data storing please try again.</span>';
						}

					}
					else
					{ echo'kashyap';
	 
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

