<?php 
namespace App\Controllers;
use CodeIgniter\Controller;
class AdminFaq extends BaseController
{	
	public function action_update($action = null)
    {
        $error = array('success' => false,'error_token'=>array('cname'=>csrf_token(),'cvalue'=>csrf_hash()), 'message' =>array(),'border'=>true);
        $frmdata = $this->request->getPost();
        $session = $this->session->get('adminlogin');
        if($action == 'add_faq')
        {
			$check = $this->validate([
                'title' => ['rules' =>  'required','errors' =>  ['required' => 'Title is required']],
				'description' => ['rules' =>  'required','errors' =>  ['required' => 'Description is required']],
                
                
			   ]);
			if($check)
			{
				$data = array(
					'status' => 'A',
					'last_update' => date('Y-m-d H:i:s'),
					'update_by' => $session['user_id'],
					'title' => $frmdata['title'],
					'description' => $frmdata['description'],
				);
				$sql = $this->curd_model->insert('faq', $data);
				if($sql){
					$error['success'] = true;
				}else{
					$error['message']['refrence'] = '<p>Error in Faq create please try again.</p>';
				}
			}else{
				foreach($_POST as $key =>$value)
                {
                    if ($this->validation->hasError($key)) {
                        $error['message'][$key] = $this->validation->getError($key);
                    }
                }
			}
		}
		else if($action == 'update_faq'){
			$check = $this->validate([
                'obj_id' => ['rules' =>  'required','errors' =>  ['required' => 'ID is required']],
                'edt_title' => ['rules' =>  'required','errors' =>  ['required' => 'Title is required']],
				'edt_description' => ['rules' =>  'required','errors' =>  ['required' => 'Description is required']],
                
			   ]);
			if($check)
			{
				$data = array(
				'last_update' => date('Y-m-d H:i:s'),
				'update_by' => $session['user_id'],
				'title' => $frmdata['edt_title'],
				'description' => $frmdata['edt_description'],
				
				);
				$sql = $this->curd_model->update_table('faq', $data, array('id'=>$frmdata['obj_id']));
				if($sql){
					$error['success'] = true;
				}else{
					$error['message']['refrence'] = '<p>Error in Faq update please try again.</p>';
				}
			}else{
				foreach($_POST as $key =>$value)
                {
                    if ($this->validation->hasError($key)) {
                        $error['message'][$key] = $this->validation->getError($key);
                    }
                }
			}
	
		}
		else if($action == 'change_faq_status'){
			$check = $this->validate([
					'status' => ['rules' =>  'required','errors' =>  ['required' => 'status is required']],
					'id' => ['rules' =>  'required','errors' =>  ['required' => 'Slider is required']],
			   ]);
				if($check)
				{
					$data = array(
						'last_update' => date('Y-m-d H:i:s'),
						'update_by' => $session['user_id'],
						'status' => (($frmdata['status']=='D')?'A':'D')
					);
					$sql = $this->curd_model->update_table('faq', $data, array('id'=>$frmdata['id']));
					if($sql){
					   $error['success'] = true;
					}else{
						$error['message']['refrence'] = '<span class="frm-error form_err">Error in data storing please try again.</span>';
					}
				}else{
					foreach($_POST as $key =>$value)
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