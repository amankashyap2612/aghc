<?php

namespace App\Filters;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Models\CurdModel;


class CrmAuthCheckFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('crmlogin'))
        {
            return redirect()->to('/crm-login');
        }
        else
        {
            if(session()->has('crmlogin'))
            {
                $this->curd_model = new CurdModel;
                $data['session'] = session()->get('crmlogin');
                $user = $this->curd_model->get_1('*', 'crm_login', array('id'=>$data['session']['user_id']));
                if($user->session_id ==  $data['session']['login_id'])
                {
                    $this->curd_model->crm_update_session();
                }
                else
                {
                    session()->remove('crmlogin');
                    return redirect()->to('/crm-login');
                }
                
            }
            else
            {
                return redirect()->to('/crm-login');
            }
            
        }
    }
    
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        
    }
}

?>