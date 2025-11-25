<?php 
namespace App\Controllers;
use CodeIgniter\Controller;
class CrmExpense extends BaseController
{	
	public function action_update($action = null)
    {
        $error = array('success' => false,'error_token'=>array('cname'=>csrf_token(),'cvalue'=>csrf_hash()), 'message' =>array(),'border'=>true,'result'=>false);
        $frmdata = $this->request->getPost();
        $session = $this->session->get('crmlogin');
        if($action == 'add_expensetype')
        {
			$check = $this->validate([
                'name' => ['rules' =>  'required','errors' =>  ['required' => 'Name is required']],
			]);
			if($check)
			{
				$frmdata = mysql_clean($frmdata);
				$expType_info = array(
						'status' => 'A',
						'create_at' => date('Y-m-d H:i:s'),
						'create_by' => $session['user_id'],
						'update_by' => $session['user_id'],
						'name' => $frmdata['name'],
				);
				
				$sql = $this->curd_model->insert('crm_exp_type',$expType_info);
				if($sql){
					$error['success'] = true;
				}else{
					$error['message']['refrence'] = '<p>Error in slider create please try again.</p>';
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

		else if($action == 'update')
        {
				$check = $this->validate([
					'edt_name' => ['rules' =>  'required','errors' =>  ['required' => 'type is required']],
				]);
				if($check)
				{
						$frmdata = mysql_clean($frmdata);
						$status_info = array(
							'status' => 'A',
							'update_by' => $session['user_id'],
							'name' => $frmdata['edt_name'],
						);
						$sql = $this->curd_model->update_table('crm_exp_type',$status_info,array('id' => $frmdata['edt_id']));
						if($sql){
							$error['success'] = true;
						}else{
							$error['message']['refrence'] = '<p>Error in slider create please try again.</p>';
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
	
	public function create_remarks($remark)
	{
		$remark = mysql_clean($remark);
		$data = array(
				'status' => 'A',
				'action_by' => $remark['action_by'],
				'action_time' => date('Y-m-d H:i:s'),
				'table_name' => $remark['table_name'],				
				'data_id' => $remark['data_id'],				
				'remark' => $remark['remark'],
				'client_id' => $remark['client_id'],
		);
		$insert_id = $this->curd_model->insert('crm_remark', $data);
		if($insert_id)
		{
			return true;
		}else
		{
			return false;
		}
	}
 
}

?>