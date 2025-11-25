<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CurdModel;

class Slider extends BaseController
{
	public function action_update($action = null)
	{
		$data['session'] = $this->session->get('adminlogin');
		
        $error = array('success' => false,'error_token'=>array('cname'=>csrf_token(),'cvalue'=>csrf_hash()), 'message' =>array(),'border'=>true);
        $frmdata = $this->request->getPost();
        
		if($action == "upload_slider_img")
		{ 
			$doc =$this->request->getFile('slider_images');
			if($doc->isValid())
			{
				$docValidationRule = [
				'slider_images' =>[
					'label' => 'Image File',
					'rules' => 'uploaded[slider_images]'
									. '|mime_in[slider_images,image/png,image/jpg,image/jpeg]'
									. '|max_size[slider_images,3000]'
									. '|max_dims[slider_images,1920,1080]',
				],
				];
				
				if($this->validate($docValidationRule))
				{
					$file = $doc->getRandomName();
					if(! $doc->hasMoved())
					{
						$doc->move(ROOTPATH .'assets/images/homeslider', $file);
						$upload = array(
							'status' => 'A',
							'upload_time' => date('Y-m-d H:i:s'),
							'upload_by'   => $data['session']['user_id'],
							'purpose'     => 'homeslider',
							'location'     => 'homeslider/'. $file,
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
		else if($action == "add_slider")
		{
			$check = $this->validate([
				'image_id' =>['rules' => 'required','errors' =>['required' =>'Image is required']],
			]);
			if($check)
				{ 
					$frmdata = mysql_clean($frmdata);
					$product = array(
						'status' => 'A',
						'last_update' => date('Y-m-d H:i:s'),
						'update_by'   => $data['session']['user_id'],
						'img'	  => $frmdata['image_id'],
						'top_line'	 	  => $frmdata['top'],
						'bottom_text' => $frmdata['bottom'], 
						'form_button' => isset($frmdata['form_button'])?'Y':'',
						'link_button' => isset($frmdata['link_button'])?'Y':'',
						'form_type' => $frmdata['form_type'], 
						'url_ref' => $frmdata['form_type'], 
						);
					$sql = $this->curd_model->insert('home_slider', $product);
					if($sql)
						{
							$error['success'] = true;
						}
					else
					{
						$error['message']['reference'] ='<p>Error in Add Slider</p>';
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
		
		else if($action == "change_slider_status")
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
					$change = $this->curd_model->update_table('home_slider', $status, array('id'=>$frmdata['id']));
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
			else if($action == "update_slider")	
				{
					$check = $this->validate([
						'edt_image_id' =>['rules' => 'required','errors' =>['required' =>'Image is required']],
					]);
					if($check)
					{
						$upload = array
						(
							'last_update' => date('Y-m-d H:i:s'),
							'update_by'   => $data['session']['user_id'],
							'img'	  => $frmdata['edt_image_id'],
							'top_line'	 	  => $frmdata['edt_top'],
							'bottom_text' => $frmdata['edt_bottom'], 
							'form_button' => isset($frmdata['edt_form_button'])?'Y':'',
							'link_button' => isset($frmdata['edt_link_button'])?'Y':'',
							'form_type' => $frmdata['edt_form_type'], 
							'url_ref' => $frmdata['edt_form_type'], 
							);
						$sql = $this->curd_model->update_table('home_slider', $upload, array('id'=>$frmdata['slider_id']));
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
				

		echo json_encode($error);
	}
}
?>

