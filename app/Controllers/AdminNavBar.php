<?php 
namespace App\Controllers;
use CodeIgniter\Controller;
class AdminNavBar extends BaseController
{	
	public function action_update($action = null)
    {
        $error = array('success' => false,'error_token'=>array('cname'=>csrf_token(),'cvalue'=>csrf_hash()), 'message' =>array(),'border'=>true);
        $frmdata = $this->request->getPost();
        $session = $this->session->get('adminlogin');
        if($action == 'add_nav_bar')
        {
			$check = $this->validate([
                'name' => ['rules' =>  'required','errors' =>  ['required' => 'Name is required']],
				'parent_id' => ['rules' =>  'required','errors' =>  ['required' => 'Parent is required']],
				'sort_id' => ['rules' =>  'required','errors' =>  ['required' => 'Sort is required']],
				'page_url' => ['rules' =>  'required','errors' =>  ['required' => 'Page Url is required']],
                
                
			   ]);
			if($check)
			{
				$data = array(
					'status' => 'A',
					'last_update' => date('Y-m-d H:i:s'),
					'update_by' => $session['user_id'],
					'name' => $frmdata['name'],
					'parent_id' => $frmdata['parent_id'],
					'sort_id' => $frmdata['sort_id'],
					'page_url' => $frmdata['page_url'],
				);
				$sql = $this->curd_model->insert('nav_bar', $data);
				if($sql){
					$error['success'] = true;
				}else{
					$error['message']['refrence'] = '<p>Error in Nav Bar create please try again.</p>';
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
		else if($action == 'update_nav_bar'){
			$check = $this->validate([
                'obj_id' => ['rules' =>  'required','errors' =>  ['required' => 'ID is required']],
                'edt_name' => ['rules' =>  'required','errors' =>  ['required' => 'Name is required']],
				'edt_parent_id' => ['rules' =>  'required','errors' =>  ['required' => 'Parent is required']],
				'edt_sort_id' => ['rules' =>  'required','errors' =>  ['required' => 'Sort is required']],
				'edt_page_url' => ['rules' =>  'required','errors' =>  ['required' => 'Page Url is required']], 
			   ]);
			if($check)
			{
				$data = array(
					'last_update' => date('Y-m-d H:i:s'),
					'update_by' => $session['user_id'],
					'name' => $frmdata['edt_name'],
					'parent_id' => $frmdata['edt_parent_id'],
					'sort_id' => $frmdata['edt_sort_id'],
					'page_url' => $frmdata['edt_page_url'],
				
				);
				$sql = $this->curd_model->update_table('nav_bar', $data, array('id'=>$frmdata['obj_id']));
				//print_r($this->db->getLastQuery());
				if($sql){
					$error['success'] = true;
				}else{
					$error['message']['refrence'] = '<p>Error in Nav Bar update please try again.</p>';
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
		else if($action == 'change_nav_bar_status'){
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
					$sql = $this->curd_model->update_table('nav_bar', $data, array('id'=>$frmdata['id']));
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