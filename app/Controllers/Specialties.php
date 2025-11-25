<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CurdModel;

class Specialties extends BaseController
{
	public function view($url = "") 
	{
		//echo $url;
		$url = explode('.',$url);
		$data['url'] = $url[0];
		$name = str_replace("-"," ",$url[0]);
		$data['page_info'] = $this->curd_model->get_1('*','web_pages', array('page_url'=>'doctors','status'=>'A'));
		
		$doc_cat = $this->curd_model->get_1('*', 'doctor_category', array('url'=>$data['url'])); 
		$data['doctors'] = $this->curd_model->get_all('*','doctors', array('profile'=>$doc_cat->id,'status'=>'A'),'id','DESC');
		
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
		$data['visitors'] = $this->curd_model->get_all('*','visitor', array(),'id','ASC');
		return view('front/doctors_list',$data);
	}
	
}
?>

