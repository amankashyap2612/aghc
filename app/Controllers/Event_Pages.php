<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use	App\Models\CurdModel;

class Event_pages extends BaseController
{
	public function view($url = "")
	{
		//echo $url;
		$url = explode('.',$url);
		$data['url'] = $url[0];
		
		$event_cat = $this->curd_model->get_1('*', 'event_gallery', array('url'=>$url[0]));	
		$data['gallery'] = $this->curd_model->get_all('*','gallery_images', array('cat_name'=>$event_cat->id,'status'=>'A'),'id','ASC');
		$data['videos_detail'] = $this->curd_model->get_all('*','videos_detail', array('status'=>'A','cat_id'=>$event_cat->id),'id','ASC');
		$gallery_videos = $this->curd_model->get_all('*', 'videos', array('purpose'=>'videos'), 'id','DESC');
		foreach($gallery_videos as $vid)
		{
			$data['gallery_videos'][$vid->id] = $vid;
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
		return view('front/event_page',$data);
	}
}




?>
