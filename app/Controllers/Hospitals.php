<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CurdModel;

class Hospitals extends BaseController
{
	public function view($url = "")
	{
		//echo $url;
		$url = explode('.',$url);
		$data['url'] = $url[0];
		$name = str_replace("-"," ",$url[0]);
		$data['visitors'] = $this->curd_model->get_all('*','visitor', array(),'id','ASC');
		$data['page_info'] = $this->curd_model->get_1('*','web_pages', array('page_url'=>'hospitals','status'=>'A'));
		$hospital = $this->curd_model->get_1('*', 'main_hospital', array('name'=>$name)); 
		$data['hospitals'] = $this->curd_model->get_all('*','hospitals', array('main_hospital'=>$hospital->id,'status'=>'A'),'id','DESC');
		$data['hospital_name'] = $hospital->name;
		$data['main_hospital'] = $this->curd_model->get_all('*', 'main_hospital', array('status'=>'A'),'id','DESC'); 
		$doctor_category = $this->curd_model->get_all('*','doctor_category', array('status'=>'A'),'id','ASC');
		foreach($doctor_category as $doc_cat)
		{
			$data['doctor_category'][$doc_cat->id] = $doc_cat;
			$data['specialties_menu'][$doc_cat->parent_id][] = $doc_cat;
		}
		$images = $this->curd_model->get_all('*', 'images', array('status'=>'A'), 'id', 'DESC');
		foreach($images as $img)
		{
			$data['image_detail'][$img->id] = $img->location;
		}
		$settings = $this->curd_model->get_all('*', 'web_settings', array('status'=>'A'), 'id', 'ASC');
		foreach($settings as $set)
		{
			$data['settings'][$set->name] = $set->value;
		}
		$data['logo_detail'] = $this->curd_model->get_all('*','logos', array('status'=>'A'),'id','ASC');
		return view('front/hospital_list',$data);
	}
	
	public function action_update($action = null)
	{
		$data['session'] = $this->session->get('adminlogin');
        $error = array('success' => false,'error_token'=>array('cname'=>csrf_token(),'cvalue'=>csrf_hash()), 'message' =>array(),'border'=>true);
        $frmdata = $this->request->getPost();
		if($action == "upload_hospitals_img")
		{ 
			$doc =$this->request->getFile('hospitals_images');
			if($doc->isValid())
			{
				
				$docValidationRule = [
				'hospitals_images' =>[
					'label' => 'Image File',
					'rules' => 'uploaded[hospitals_images]'
									. '|mime_in[hospitals_images,image/png,image/jpg,image/jpeg]'
									. '|max_size[hospitals_images,5000]'
									. '|max_dims[hospitals_images,1024,768]',
				],
				];
				
				if($this->validate($docValidationRule))
				{
				
					$file = $doc->getRandomName();
					if(! $doc->hasMoved())
					{
						$doc->move(ROOTPATH .'assets/images/hospitals', $file);
						$imgInfo  = getimagesize(ROOTPATH .'assets/images/hospitals'. '/' . $file);
						$width = $imgInfo[0];
						$height = $imgInfo[1];
						if ($width === 1024 && $height === 768) {
		
							$upload = array(
								'status' => 'A',
								'upload_time' => date('Y-m-d H:i:s'),
								'upload_by'   => $data['session']['user_id'],
								'purpose'     => 'hospitals',
								'location'     => 'hospitals/'. $file,
							);
							
							$sql = $this->curd_model->insert('images', $upload);
							if ($sql) {
								$error['success'] = true;
							} else {
								$error['message']['refrence'] = '<p >Error in storing Image please try again.</p>';
							}
						}
						else{

							$error['message']['refrence'] = '<p >Error in Image Size please try again.</p>';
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
		else if($action == "add_hospitals")
		{
			$check = $this->validate([
				'image_id' =>['rules' => 'required','errors' =>['required' =>'Image is required']],
				'name' =>['rules' => 'required','errors' =>['required' =>'Name is required']],
				'address' =>['rules' => 'required','errors' =>['required' =>'Address is required']],
				'title' =>['rules' => 'required','errors' =>['required' =>'Title is required']],
				'alt' =>['rules' => 'required','errors' =>['required' =>'Alt is required']],
				'main_hospital' =>['rules' => 'required','errors' =>['required' =>'Hospital is required']],
			]);
			if($check)
				{ 
					$frmdata = mysql_clean($frmdata);
					$product = array(
						'status' => 'A',
						'last_update' => date('Y-m-d H:i:s'),
						'update_by'   => $data['session']['user_id'],
						'img_id'	  => $frmdata['image_id'],
						'name'	 	  => $frmdata['name'],
						'main_hospital'	 	  => $frmdata['main_hospital'],
						'address' => $frmdata['address'],
					    'alt' => $frmdata['alt'], 
						'title' => $frmdata['title'], 
						);
					$sql = $this->curd_model->insert('hospitals', $product);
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

