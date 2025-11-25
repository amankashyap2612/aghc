<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CurdModel;

class Service extends BaseController
{
	public function action_update($action = null)
	{
		$data['session'] = $this->session->get('adminlogin');
		
        $error = array('success' => false,'error_token'=>array('cname'=>csrf_token(),'cvalue'=>csrf_hash()), 'message' =>array(),'border'=>true);
        $frmdata = $this->request->getPost();
        
		if($action == "upload_service_img")
		{ 
			$doc =$this->request->getFile('service_images');
			if($doc->isValid())
			{
				$docValidationRule = [
				'service_images' =>[
					'label' => 'Image File',
					'rules' => 'uploaded[service_images]'
									. '|mime_in[service_images,image/png,image/jpg,image/jpeg]'
									. '|max_size[service_images,2000]'
									. '|max_dims[service_images,240,240]',
				],
				];
				
				if($this->validate($docValidationRule))
				{
					$file = $doc->getRandomName();
					if(! $doc->hasMoved())
					{
						$doc->move(ROOTPATH .'assets/images/service', $file);
						$upload = array(
							'status' => 'A',
							'upload_time' => date('Y-m-d H:i:s'),
							'upload_by'   => $data['session']['user_id'],
							'purpose'     => 'service',
							'location'     => 'service/'. $file,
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
		else if($action == "add_service")
		{
			 
			$check = $this->validate([
				'image_id' =>['rules' => 'required','errors' =>['required' =>'Image is required']],
				'name' =>['rules' => 'required','errors' =>['required' =>'Name is required']],
				//'description' =>['rules' => 'required','errors' =>['required' =>'Description is required']],
				'title' =>['rules' => 'required','errors' =>['required' =>'Title is required']],
				'alt' =>['rules' => 'required','errors' =>['required' =>'Alt is required']],
			]);
			if($check)
				{ 
					
					 
					$service = array(
						'status' => 'A',
						'last_update' => date('Y-m-d H:i:s'),
						'update_by'   => $data['session']['user_id'],
						'img_id'	  => $frmdata['image_id'],
						'name'	 	  => $frmdata['name'],
						'description' => $frmdata['description'],
					    'alt' => $frmdata['alt'], 
						'title' => $frmdata['title'], 
						);
						  
					$sql = $this->curd_model->insert('service', $service);
					if($sql)
						{
							$error['success'] = true;
						}
					else
					{
						$error['message']['reference'] ='<p>Error in Add service</p>';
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
		
		else if($action == "change_service_status")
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
					$change = $this->curd_model->update_table('service', $status, array('id'=>$frmdata['id']));
					if($change){
						 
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
			else if($action == "update_service")	
				{
					$check = $this->validate([
						'edt_image_id' =>['rules' => 'required','errors' =>['required' =>'Image is required']],
						'edt_name' =>['rules' => 'required','errors' =>['required' =>'Name is required']], 
						//'edt_description' =>['rules' => 'required','errors' =>['required' =>'Description is required']],
						'edt_title' =>['rules' => 'required','errors' =>['required' =>'Title is required']],
						'edt_alt' =>['rules' => 'required','errors' =>['required' =>'Alt is required']],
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
							'alt' => $frmdata['edt_alt'], 
							'title' => $frmdata['edt_title'], 
						);
							 
						$sql = $this->curd_model->update_table('service', $upload, array('id'=>$frmdata['service_id']));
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
				  

		echo json_encode($error);
	}
}
?>

