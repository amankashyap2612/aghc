<?php
namespace App\Controllers;
use CodeIgniter\Controller;
class Crm extends BaseController
{
    public function view($url = "")
    {
        $data['session'] = $this->session->get('crmlogin');
        $data = crm_get_menu();
        $url = explode('.',$url);
		
        if($url[0] == 'dashboard')
        {
            $data['count']['client'] = $this->curd_model->count_where('crm_client',array());		
            $data['count']['queries'] = $this->curd_model->count_where('crm_client_query',array());
			
			$data['last_ten_queries'] = $this->curd_model->customquery1("select * from `crm_client_query` where `created_by` = ".$data['session']['user_id']." ORDER BY `id` DESC LIMIT 10",array());
		
			
			$clients = $this->curd_model->get_all("*","crm_client",array(),'name','ASC');
			foreach($clients as $c){
				$data['clients_info'][$c->id] = $c;
			}
			$data['hospitals'] = $this->curd_model->get_all("*","hospitals",array(),"name","ASC");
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
            $data['emp'] = $this->curd_model->get_all('*', 'crm_login', array('status'=>$data['status']), 'f_name', 'ASC');
        }
        else if($url[0] == "crm_client")
		{
			$data['countries'] = $this->curd_model->get_all("*","crm_countries",array(),"name","ASC");
			$data['exp_type'] = $this->curd_model->get_all("*","crm_exp_type",array(),"id","ASC");
			$data['hospitals'] = $this->curd_model->get_all("*","main_hospital",array('status'=>'A'),"name","ASC");
			$data['remarks'] = $this->curd_model->get_all("*", "crm_remark", array('action_by'=>$data['session']['user_id'],'status' => 'A'),'id','ASC');
			
		}  
		else if($url[0] == "crm_expense")
		{
			$data['status'] = isset($_POST['status'])?$_POST['status']:'A';
			$data['expense_type'] = $this->curd_model->get_all('*','crm_exp_type',array('status'=>$data['status']),'id','DESC');
			
		}
		else if($url[0] == "client_report")
		{
			$data['status'] = isset($_POST['status'])?$_POST['status']:'A';
			$data['from_date'] = isset($_POST['from_date'])?$_POST['from_date']:date('Y-m-d');
			$data['to_date'] = isset($_POST['to_date'])?$_POST['to_date']:date('Y-m-d');
			
			$f_date = ($data['from_date'] != "" && $data['to_date'] != "" )?' AND `create_at` BETWEEN "'.$data['from_date'].'" AND "'.$data['to_date'].'" ':'';
			
			$data['client'] = $this->curd_model->customquery1('select * from crm_client where `id` >=0  AND `create_at` BETWEEN "'.$data['from_date'].'" AND "'.$data['to_date'].'"',array());
			
			$emp = $this->curd_model->get_all('*', 'crm_login', array(), 'f_name', 'ASC');
			foreach ($emp as $em) {
				$data['user_info'][$em->id] = $em; 
			}
			$data['countries'] = $this->curd_model->get_all('*', 'crm_countries', array(), 'name', 'ASC');
			$data['country_info'] = array();

			foreach ($data['countries'] as $cnt) {
				$data['country_info'][$cnt->id] = $cnt;
			}
		}
		else if($url[0] == "logout")
        {
            $this->session->remove('crmlogin');
            return redirect()->to('/crm-login');
        }
		
        if(in_array($url[0],$data['url']) || $url[0] == "dashboard")
        {
            if($url[0] != "dashboard")
            {
                $data['other_action'] = explode(" ",$data['action_access'][$url[0]]);
            }
			 $data['category_name'] = $this->curd_model->get_all('*','event_gallery',array('status'=>'A'),'id','ASC');
            $emp = $this->curd_model->get_all('*', 'crm_login', array(), 'f_name', 'ASC');
            foreach($emp as $em)
            {
                $data['user_info'][$em->id] = $em;
            }
			
			
			
            return view('crm/'.$url[0],$data);
        }
		else{
			
		}
    }
}
?>