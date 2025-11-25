<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CurdModel;


class Product_detail extends BaseController
{
    
    public function index($id)
    {
		
		$data['page_info'] = $this->curd_model->get_1('*', 'web_pages', array('page_url'=>'product_detail','status'=>'A'));
		// $settings = $this->curd_model->get_all('*', 'web_settings', array('status'=>'A'), 'id', 'ASC');
		  // foreach($settings as $set)
		  // {
			// $data['settings'][$set->name] = $set->value;
		  // }
		  
		  $images = $this->curd_model->get_all('*', 'images', array('status'=>'A'), 'id', 'DESC');
		  foreach($images as $img)
		  {
			$data['image_detail'][$img->id] = $img->location;
		  } 
		 
		 //$data['event_cat'] = $this->curd_model->get_1('*', 'event_cat', array('category'=>$category,'status'=>'A'));
		
		$data['detail'] = $this->curd_model->get_all('*', 'products', array('status'=>'A','id' => $id ), 'id', 'DESC');
		$data['visitors'] = $this->curd_model->get_all('*','visitor', array(),'id','ASC');
		print_r($data['detail']);
		 return view('front/product_detail',$data);
          
		
        //echo json_encode($error);

    }
}   
?>

