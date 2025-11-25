<?php
namespace App\Controllers;
use CodeIgniter\Controller;
class Home extends BaseController
{
	public function index($url = "")
    {
		$data['url'] = "home";
	
		$settings = $this->curd_model->get_all('*', 'web_settings', array('status'=>'A'), 'id', 'ASC');
		foreach($settings as $set)
		{
			$data['settings'][$set->name] = $set->value;
		}
		$images = $this->curd_model->get_all('*', 'images', array('status'=>'A'), 'id', 'DESC');
		foreach($images as $img)
		{
			$data['image_detail'][$img->id] = $img->location;
		}
		$doctor_category = $this->curd_model->get_all('*','doctor_category', array('status'=>'A'),'id','ASC');
		foreach($doctor_category as $doc_cat)
		{
			$data['doctor_category'][$doc_cat->id] = $doc_cat;
			$data['specialties_menu'][$doc_cat->parent_id][] = $doc_cat;
		}
		$data['doctors'] = $this->curd_model->get_all('*','doctors', array('status'=>'A'),'id','DESC');
		
		$join = array(
			array('table'=>'hospitals', 'condition'=>'hospitals.main_hospital=main_hospital.id', 'type'=>'left')
		);
		$hosp = $this->curd_model->jointable('main_hospital.*,hospitals.img_id', 'main_hospital', $join, array('main_hospital.status'=>'A'),true);
		foreach($hosp as $hd)
		{
			$data['hospitals'][$hd->sort_count] = $hd;
		}
		
		$data['service'] = $this->curd_model->get_all('*','service', array('status'=>'A'),'id','ASC');
		$data['news'] = $this->curd_model->get_all('*','news_and_update', array('status'=>'A'),'id','DESC');
		
		//$board_member_type = $this->curd_model->get_1('*','member_type', array());
		$board_member = $this->curd_model->get_all('*','board_member', array('status'=>'A'),'sort','ASC');
		foreach($board_member as $mem)
		{
			if($mem->type == 1){
				$data['management_board_member'][$mem->id] = $mem;
			}else{
				$data['advisory_board_member'][$mem->id] = $mem;
			}
		}																																
		

		$data['home_slider'] = $this->curd_model->get_all('*','home_slider', array('status'=>'A'),'id','DESC');
		$data['logo_detail'] = $this->curd_model->get_all('*','logos', array('status'=>'A'),'id','ASC');
		$data['cat_gallery'] = $this->curd_model->get_all('*','event_gallery', array('status'=>'A'),'id','DESC');
		$data['gallery'] = $this->curd_model->get_all('*','gallery_images',array('status'=>'A'),'id','ASC');
		$data['page_info'] = $this->curd_model->get_1('*','web_pages', array('page_url'=>'home2','status'=>'A'));
		  
		$data['visitors'] = $this->curd_model->get_all('*','visitor', array(),'id','ASC');
		return view('front/home',$data);
	}
}

