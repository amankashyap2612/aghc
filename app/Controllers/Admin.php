<?php
namespace App\Controllers;
use CodeIgniter\Controller;
class Admin extends BaseController
{
    public function view($url = "")
    {
        $data['session'] = $this->session->get('adminlogin');
        $data = get_menu();
        $url = explode('.',$url);
		
        if($url[0] == 'dashboard')
        {
            $data['count']['student'] = $this->curd_model->count_where('frm_student_registration',array());
            $data['count']['contact'] = $this->curd_model->count_where('frm_query',array());
        }
		else if($url[0] == "web_setting")
        {
            $data['status'] = isset($_POST['status'])?$_POST['status']:'A';
            $data['settings'] = $this->curd_model->get_all('*','web_settings',array('status'=>$data['status']),'id','ASC');
        }
        else if($url[0] == "user")
        {
            $data['status'] = isset($_POST['status'])?$_POST['status']:'A';
            $data['user_ty'] = $this->curd_model->get_all('*', 'user_type', array(), 'name', 'ASC');
            foreach($data['user_ty'] as $ut)
            {
                $data['user_type'][$ut->user_key] = $ut;
            }
            $data['emp'] = $this->curd_model->get_all('*', 'login', array('status'=>$data['status']), 'f_name', 'ASC');
        }
        else if($url[0] =='logo')
		{
			$data['status'] = isset($_POST['status'])?$_POST['status']:'A';
			$images = $this->curd_model->get_all('*','images', array('purpose'=>'logo'),'id','DESC');
			foreach($images as $img)
			{
				$data['images'][$img->id] = $img;
			}
			$data['logo'] =  $this->curd_model->get_all('*', 'logos', array('status'=>$data['status']), 'id', 'DESC');
		}
		else if($url[0] == 'event_gallery')
		{
			$data['status'] = isset($_POST['status'])?$_POST['status']:'A';
			$images = $this->curd_model->get_all('*','images',array('purpose'=>'event_category','status'=>'A'),'id','DESC');
			foreach($images as $img)
			{
				$data['images'][$img->id] = $img;
			}
			$data['event_gallery'] = $this->curd_model->get_all('*','event_gallery',array('status'=>$data['status']),'id','ASC');
		}
		else if($url[0] == 'gallery_images')
		{
			$data['status'] = isset($_POST['status'])?$_POST['status']:'A';
			$data['cat_name'] = isset($_POST['cat_name'])?$_POST['cat_name']:'';
			$images = $this->curd_model->get_all('*','images',array('status'=>'A','purpose'=>'gallery_images'),'id','DESC');
			foreach($images as $img)
			{
				$data['images'][$img->id] = $img;
			}
			$category = $this->curd_model->get_all('*','event_gallery',array('status'=>'A'),'id','ASC');
			foreach($category as $cat)
			{
				$data['category'][$cat->id] = $cat;
			}
			
			if($data['status'] !== "" && $data['cat_name'] !="")
			{
				
				$data['gallery_images'] = $this->curd_model->get_all('*','gallery_images',array('status'=>$data['status'],'cat_name'=>$data['cat_name']),'id','ASC'); 

			}
			else{
				 
				$data['gallery_images'] = $this->curd_model->get_all('*','gallery_images',array('status'=>$data['status']),'id','ASC');
			}
		}
		else if($url[0] == 'gallery_videos')
		{
			$data['status'] = isset($_POST['status'])?$_POST['status']:'A';
			$gallery_videos = $this->curd_model->get_all('*', 'videos', array('purpose'=>'videos'), 'id','DESC');
			foreach($gallery_videos as $vid)
			{
				$data['gallery_videos'][$vid->id] = $vid;
			}
			$category = $this->curd_model->get_all('*','event_gallery',array('status'=>'A'),'id','ASC');
			foreach($category as $cat)
			{
				$data['category'][$cat->id] = $cat;
			}
			$images = $this->curd_model->get_all('*','images',array('status'=>'A','purpose'=>'videos_images'),'id','DESC');
			foreach($images as $img)
			{
				$data['images'][$img->id] = $img;
			}
			$data['videos_detail'] = $this->curd_model->get_all('*','videos_detail',array('status'=>$data['status']),'id','ASC');
			// $images = $this->curd_model->get_all('*','images',array('purpose'=>'event_category','status'=>'A'),'id','ASC');
			// foreach($images as $img)
			// {
				// $data['images'][$img->id] = $img;
			// }
		}
		else if($url[0] == 'service')
		{
			$data['status'] = isset($_POST['status'])?$_POST['status']:'A';
			$images = $this->curd_model->get_all('*','images', array('purpose'=>'service','status'=>'A'),'id','DESC');
			foreach($images as $img)
			{
				$data['images'][$img->id] = $img;
			}
			$data['service'] = $this->curd_model->get_all('*','service',array('status'=>$data['status']),'id','ASC');
		}
		else if($url[0] == "doctor")
		{
			$data['status'] =isset($_POST['status'])?$_POST['status']:'A';
			$data['hospital'] =isset($_POST['hospital'])?$_POST['hospital']:'';
			$data['doc_pro'] =isset($_POST['doc_pro'])?$_POST['doc_pro']:'';
			$images = $this->curd_model->get_all('*', 'images', array('purpose'=>'doctor'), 'id','DESC');
			foreach($images as $img)
			{
				$data['images'][$img->id] = $img;
			}
			$doctor_category = $this->curd_model->get_all('*','doctor_category', array(),'id','DESC');
			foreach($doctor_category as $doc_cat)
			{
				$data['doctor_category'][$doc_cat->id] = $doc_cat;
			}
			$main_hospital = $this->curd_model->get_all('*','main_hospital', array(),'id','DESC');
			foreach($main_hospital as $hosp)
			{
				$data['main_hospital'][$hosp->id] = $hosp;
			}
			$data['doctors'] = $this->curd_model->get_all('*','doctors', array('status'=>$data['status'],'main_hospital'=>$data['hospital'],'profile'=>$data['doc_pro']),'id','DESC');
		}
		else if($url[0] == "doctor_category")
		{
			$data['status'] = isset($_POST['status'])?$_POST['status']:'A';
			$data['category'] = isset($_POST['category'])?$_POST['category']:'0';
			$images = $this->curd_model->get_all('*', 'images', array('purpose'=>'doctor_category'), 'id','DESC');
			foreach($images as $img)
			{
				$data['images'][$img->id] = $img;
			}
			$doc_cat = $this->curd_model->get_all('*', 'doctor_category', array('status'=>$data['status']),'id', 'ASC');
			foreach($doc_cat as $obj)
			{
				$data['doctor_category'][$obj->id] = $obj;
				if($obj->parent_id == 0)
				{
					$data['parent_cat'][$obj->id] = $obj;
				}
			}
		}
		
		else if($url[0] == "board_member")
		{
			$data['status'] = isset($_POST['status'])?$_POST['status']:'A';
			$images = $this->curd_model->get_all('*', 'images', array('purpose'=>'board_member'), 'id','DESC');
			foreach($images as $img)
			{
				$data['images'][$img->id] = $img;
			}
			$data['member_type'] = $this->curd_model->get_all('*','member_type', array('status'=>'A'),'id','ASC');
			foreach($data['member_type'] as $type)
			{
				$data['mem_ty'][$type->id] = $type;
			}

			$data['member'] = $this->curd_model->get_all('*','board_member', array('status'=>$data['status']),'id','ASC');
		}
		else if($url[0] == "faq")
		{
			$data['status'] = isset($_POST['status'])?$_POST['status']:'A';
			$data['list'] = $this->curd_model->get_all('*','faq', array('status'=>$data['status']),'id','DESC');
		}
		else if($url[0] == "nav_bar")
		{
			
			//if($_POST){
			//	$search_data = array('status' => $_POST['status']);
			//}else{
			//	$search_data = array();
			//}
			$data['status'] = isset($_POST['status'])?$_POST['status']:'A';
			
			$list = $this->curd_model->get_all('*','nav_bar', array('status' => $data['status']),'id','DESC');
			foreach($list as $li){
					$data['list'][$li->id] = $li;
			}
		}
		else if($url[0] == "hospitals")
		{
			$data['status'] = isset($_POST['status'])?$_POST['status']:'A';
			$images = $this->curd_model->get_all('*', 'images', array('purpose'=>'hospitals'), 'id','DESC');
			foreach($images as $img)
			{
				$data['images'][$img->id] = $img;
			}
			$hospitals = $this->curd_model->get_all('*', 'main_hospital', array(), 'name','ASC');
			foreach($hospitals as $hos)
			{
				$data['main_hospital'][$hos->id] = $hos->name;
			}
			$data['hospitals'] = $this->curd_model->get_all('*','hospitals', array('status'=>$data['status']),'id','DESC');
		}
		else if($url[0] == "hospital_category")
		{
			$data['status'] = isset($_POST['status'])?$_POST['status']:'A';
			// $hospitals = $this->curd_model->get_all('*', 'main_hospital', array(), 'name','ASC');
			// foreach($hospitals as $hos)
			// {
				// $data['main_hospital'][$hos->id] = $hos->name;
			// }
			$data['main_hospital'] = $this->curd_model->get_all('*','main_hospital', array('status'=>$data['status']),'id','DESC');
		}
		else if($url[0] == "web_pages" )
		{
			$data['status'] = isset($_POST['status'])?$_POST['status']:'A';
			$data['pages'] = $this->curd_model->get_all('*','web_pages',array('status'=>$data['status']),'id','ASC');
		}
		else if($url[0] == "slider")
		{
			$data['status'] = isset($_POST['status'])?$_POST['status']:'A';
			//convert in wcpa
			$images = $this->curd_model->get_all('*', 'images', array('purpose'=>'homeslider','status'=>'A'), 'id', 'DESC');
			foreach($images as $img)
			{
				$data['images'][$img->id] = $img;
			}
			$data['slider'] = $this->curd_model->get_all('*', 'home_slider', array('status'=>$data['status']), 'id', 'DESC');
		}
		else if($url[0] == "products")
		{
			$data['status'] =isset($_POST['status'])?$_POST['status']:'A';
			$images = $this->curd_model->get_all('*', 'images', array('purpose'=>'products'), 'id','DESC');
			foreach($images as $img)
			{
				$data['images'][$img->id] = $img;
			}
			$data['products'] = $this->curd_model->get_all('*','products',array('status'=>$data['status']),'id','DESC');
		}
		else if($url[0] == "images")
		{
			$data['status'] = isset($_POST['status'])?$_POST['status']:'A';
			$data['images'] = $this->curd_model->get_all('*','images', array('status'=>$data['status']),'id','DESC');
		}
		else if($url[0] == "news_and_update")
		{
			$data['status'] = isset($_POST['status'])?$_POST['status']:'A';
			$data['news'] = $this->curd_model->get_all("*","news_and_update",array('status'=>$data['status']),'id','ASC');
		}
		else if($url[0] == "logout")
        {
            $this->session->remove('adminlogin');
            return redirect()->to('/web-admin');
        }
		
        if(in_array($url[0],$data['url']) || $url[0] == "dashboard")
        {
            if($url[0] != "dashboard")
            {
                $data['other_action'] = explode(" ",$data['action_access'][$url[0]]);
            }
			 $data['category_name'] = $this->curd_model->get_all('*','event_gallery',array('status'=>'A'),'id','ASC');
            $emp = $this->curd_model->get_all('*', 'login', array(), 'f_name', 'ASC');
            foreach($emp as $em)
            {
                $data['user_info'][$em->id] = $em;
            }
            return view('admin/'.$url[0],$data);
        }
    }
}
?>