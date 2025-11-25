<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CurdModel;

class Setting extends BaseController
{

		public function action_update($action = null)
	    {
				$data['session'] = $this->session->get('adminlogin');
				$data['session'] = $this->session->get('adminlogin');
				 $error = array('success' => false,'error_token'=>array('cname'=>csrf_token(),'cvalue'=>csrf_hash()), 'message' =>array(),'border'=>true);
				$frmdata = $this->request->getPost();
				if($action == 'change_setting_status')
				{
					$check = $this->validate([
						'status' => ['rules' =>  'required','errors' =>  ['required' => 'Status is required']],
						'id' => ['rules' =>  'required','errors' =>  ['required' => 'Slider is required']]
					]);
					if($check)
					{
						$frmdata = mysql_clean($frmdata);
						$upload_data = array(
							'last_update' => date('Y-m-d H:i:s'),
							'update_by' => $data['session']['user_id'],
							'status' => (($frmdata['status']=='D')?'A':'D')
						);
						$sql = $this->curd_model->update_table('web_settings', $upload_data, array('id'=>$frmdata['id']));
						if($sql){
							$error['success'] = true;
						}else{
							$error['message']['refrence'] = '<span class="frm-error form_err">Error in data storing please try again.</span>';
						}
					}else{
						foreach($_POST as $key=>$value){
							$error['message'][$key] = form_error($key);
						}
					}
				}
				
				

				else if($action == "add_setting")
				{
					$check = $this->validate([
						'name' => ['rules' =>  'required','errors' =>  ['required' => ' Name is required']],
						'value' => ['rules' =>  'required','errors' =>  ['required' => 'Value  is required']]
					]);
					if($check)
					{
						$frmdata = mysql_clean($frmdata);
						$upload_data = array(
							'status' => 'A',
							'last_update' => date('Y-m-d H:i:s'),
							'update_by' => $data['session']['user_id'],
							'name' => $frmdata['name'],
							'value' => $frmdata['value'],
						);
						$sql = $this->curd_model->insert('web_settings', $upload_data);
						if($sql){
							$error['success'] = true;
						}else{
							$error['message']['refrence'] = '<p>Error in slider create please try again.</p>';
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
				else if($action == "update_setting")
				{ 
					$check = $this->validate([
						'edt_id' => ['rules' =>  'required','errors' =>  ['required' => 'Slide is required']],
						'edt_name' => ['rules' =>  'required','errors' =>  ['required' => ' Name is required']],
						'edt_value' => ['rules' =>  'required','errors' =>  ['required' => 'Value is required']]
					]);
					if($check)
					{
						$frmdata = mysql_clean($frmdata);
						$upload_data = array(
							'last_update' => date('Y-m-d H:i:s'),
							'update_by' => $data['session']['user_id'],
							'name' => $frmdata['edt_name'],
							'value' => $frmdata['edt_value'],
						);
						$sql = $this->curd_model->update_table('web_settings', $upload_data, array('id'=>$frmdata['edt_id']));
						if($sql){
							$error['success'] = true;
						}else{
							$error['message']['refrence'] = '<p>Error in slider update please try again.</p>';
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
				else if('upload_maps_img')
				{
				//------------------------------
					$doc1 = $this->request->getFile('maps_images');
					if($doc1->isValid())
					{
						$doc1validationRule = [
							'maps_images' => [
								'label' => 'Image File',
								'rules' => 'uploaded[maps_images]'
									. '|mime_in[maps_images,image/png,image/jpg,image/jpeg]'
									. '|max_size[maps_images,2000]'
									. '|max_dims[maps_images,400,250]',
							],
						];
						if ($this->validate($doc1validationRule)) {
							if (! $doc1->hasMoved()) {
								$file1 = $doc1->getRandomName();
								$doc1->move(ROOTPATH . 'public/client/images/maps', $file1);
								$upload = array(
									'status' => 'A',
									'upload_time' => date('Y-m-d H:i:s'),
									'upload_by' => $data['session']['user_id'],
									'purpose' => 'maps',
									'location' => 'maps/' . $file1,
								); 
								$sql = $this->curd_model->insert('images', $upload);
								if ($sql) {
									$error['success'] = true;
								} else {
									$error['message']['refrence'] = '<p >Error in storing Image please try again.</p>';
								}
							}
						}
						else
						{
							$upload_file = false;
							$error['message']['fileerrors'] = $this->validator->getErrors();
						}
					}
				}
					
				
				
				echo json_encode($error);
				
				
}
	   }
		
		?>




