<?php
namespace App\Controllers;
use CodeIgniter\Controller;
class Videos extends BaseController
{
    public function action_update($action = null)
	{
		$error = array('success' => false,'error_token'=>array('cname'=>csrf_token(),'cvalue'=>csrf_hash()), 'message' =>array(),'border'=>true);
        $frmdata = $this->request->getPost();
		$data['session'] = $this->session->get('adminlogin');
			if($action == "add_video")
			{   
				
				$check = $this->validate([
					'name' => ['rules' =>  'required','errors' =>  ['required' => 'Name is required']],
					'category' => ['rules' =>  'required','errors' =>  ['required' => 'Category is required']], 
					'alt' => ['rules' =>  'required','errors' =>  ['required' => 'Alt is required']],
					'title' => ['rules' =>  'required','errors' =>  ['required' => 'Title is required']],
					'image_id' => ['rules' =>  'required','errors' =>  ['required' => 'Image is required']]
				]); 

				if($check)
				{   
					$video_add = array(
						'status' =>'A',
						'last_update' => date('Y-m-d H:i:s'),
						'update_by' => $data['session']['user_id'],
						'name' => $frmdata['name'],
						 'cat_id' =>$frmdata['category'],
						 'img_id' =>$frmdata['image_id'],
						 'url' =>$frmdata['url']
					); 
					$add = $this->curd_model->insert('videos_detail',$video_add);
					if($add)
					{
						$error['success'] = true;
					}
					else{
						$error['message']['refrence'] = 'Error In Add data';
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
			else if($action == 'edit_video')
			{
				
				$check = $this->validate([
					'edt_name' => ['rules' =>  'required','errors' =>  ['required' => 'Name is required']],
					'edt_category' => ['rules' =>  'required','errors' =>  ['required' => 'Category is required']], 
					'edt_alt' => ['rules' =>  'required','errors' =>  ['required' => 'Alt is required']],
					'edt_title' => ['rules' =>  'required','errors' =>  ['required' => 'Title is required']],
					'edt_image_id' => ['rules' =>  'required','errors' =>  ['required' => 'Image is required']]
				]); 

				if($check)
				{  
					$video_edit = array( 
						'last_update' => date('Y-m-d H:i:s'),
						'update_by' => $data['session']['user_id'],
						'name' => $frmdata['edt_name'],
						 'cat_id' =>$frmdata['edt_category'],
						 'img_id' =>$frmdata['edt_image_id'],
						 'url' =>$frmdata['edt_url']
					);  
					$edit = $this->curd_model->update_table('videos_detail',$video_edit, array('id'=>$frmdata['edt_id']));
					if($edit)
					{
						$error['success'] = true;
					}
					else{
						$error['message']['refrence'] = 'Error In Add data';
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
			else if($action == 'add_video_image')
			{
				 
			$doc =$this->request->getFile('videos_images');
			 
			if($doc->isValid())
			{
				$docValidationRule = [
				'videos_images' =>[
					'label' => 'Image File',
					'rules' => 'uploaded[videos_images]'
									. '|mime_in[videos_images,image/png,image/jpg,image/jpeg]'
									. '|max_size[videos_images,3000]'
									. '|max_dims[videos_images,240,240]',
				], 			
				];
				
				if($this->validate($docValidationRule))
				{  
					$file = $doc->getRandomName();
					if(! $doc->hasMoved())
					{
						$doc->move(ROOTPATH .'assets/images/videos_images', $file);
						
						$upload = array(
							'status' => 'A',
							'upload_time' => date('Y-m-d H:i:s'),
							'upload_by'   => $data['session']['user_id'],
							'purpose'     => 'videos_images',
							'location'     => 'videos_images/'. $file,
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
				 else
				{
					$error['message']['refrence'] = 'Image Size Should be in 240*240';
				}
			}
		
			}
			else if($action == 'change_videos_status')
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

					$change = $this->curd_model->update_table('videos_detail', $status, array('id'=>$frmdata['id']));
					if($change){
							$error['success'] = true;
						}else{
							$error['message']['refrence'] = '<span class="frm-error form_err">Error in data Change Status Please try again.</span>';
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
