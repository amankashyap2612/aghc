<?php
namespace App\Controllers;
use CodeIgniter\Controller;
class Pages extends BaseController
{
		public function view($url = "")
		{
			$url = explode('.',$url);
			$other_page = false;
			$data['visitors'] = $this->curd_model->get_all('*','visitor', array(),'id','ASC');
			if($url[0] == 'contact-us' || $url[0] == 'about-us' || $url[0] == "product_detail")
			{
				$other_page = true;
			}
			else if($url[0] == 'feedback_form'){
				$id = isset($_GET['response'])?$_GET['response']:'';    
				// $data['id']= data_decode($id); 
				$data['id']= $id; 
				$check_feedback = $this->curd_model->get_1('*','crm_feedback', array('client_id'=>$data['id'],'status'=>'A'));
				if(empty($check_feedback)){
					$data['feedback_check']='empty';
				}else{
					$data['feedback_check']='not_empty';
				}
				$other_page = true;
			}
			else if($url[0] == 'faq'){
				$data['list'] = $this->curd_model->get_all('*','faq', array('status'=>'A'),'id','ASC');
				$other_page = true;
			}
			else if($url[0] == 'members')
			{
				$other_page = true;
				$data['type_name'] = isset($_GET['member'])?$_GET['member']:'Board';
				$board_member = $this->curd_model->get_all('*','board_member', array('status'=>'A'),'sort','ASC');
				foreach($board_member as $mem)
				{
					if($mem->type == 1){
						$data['management_board_member'][$mem->id] = $mem;
					}else{
						$data['advisory_board_member'][$mem->id] = $mem;
					}
				}	
			}
			else if($url[0] == 'services-medical-treatment-in-india')
			{
				$other_page = true;
				$data['service'] = $this->curd_model->get_all('*','service', array('status'=>'A'),'id','ASC');
				$data['service_url'] = $this->curd_model->get_1('*','web_pages', array('page_url'=>'services-medical-treatment-in-india','status'=>'A'));
			}
			else if($url[0] == 'hospitals')
			{
				$other_page = true;
				$join = array(
					array('table'=>'hospitals', 'condition'=>'hospitals.main_hospital=main_hospital.id', 'type'=>'left')
				);
				$hosp = $this->curd_model->jointable('main_hospital.*,hospitals.img_id', 'main_hospital', $join, array('main_hospital.status'=>'A'),true);
				
				foreach($hosp as $hd)
				{
					$data['hospitals'][$hd->sort_count] = $hd;
				}
				
			}
			else if($url[0] == 'doctors')
			{
				$data['doctors'] = $this->curd_model->get_all('*','doctors', array('status'=>'A'),'id','ASC');
			}
			else if($url[0] == 'product')
			{
				$other_page = true;
				$data['home_slider'] = $this->curd_model->get_all('*','home_slider', array('status'=>'A'),'id','ASC');
				
				$data['produc'] = $this->curd_model->get_all('*', 'products', array('status'=>'A','category'=>'2'),'id', 'DESC');
				$data['prod'] = $this->curd_model->get_all('*', 'products', array('status'=>'A','category'=>'3'),'id', 'DESC');
				$data['products'] = $this->curd_model->get_all('*', 'products', array('status'=>'A'),'id', 'DESC');
			}
			
			$data['page_info'] = $this->curd_model->get_1('*','web_pages', array('page_url'=>$url[0],'status'=>'A'));
			
			if(isset($data['page_info']->id) && $data['page_info']->id > 0)
			{
				$data['url'] = $url[0];
				$data['visitors'] = $this->curd_model->get_all('*','visitor', array(),'id','ASC');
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
				$doctor_category = $this->curd_model->get_all('*','doctor_category', array('status'=>'A'),'id','ASC');
				foreach($doctor_category as $doc_cat)
				{
					$data['doctor_category'][$doc_cat->id] = $doc_cat;
					$data['specialties_menu'][$doc_cat->parent_id][] = $doc_cat;
				}
				if($other_page)
				{
					
					return view('front/'.$url[0],$data);
				}
				else
				{
					return view('front/default-page',$data);
				}
			}
			else
			{
				$data['message'] = "404 Page not found.";
				return view('errors/html/error_404',$data);
			}
		}
	}
?>