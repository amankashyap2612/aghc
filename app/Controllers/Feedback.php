<?php
namespace App\Controllers;
use CodeIgniter\Controller;
class Feedback extends BaseController
{
	public function action_update($action = null)
	{
		$error = array('success' => false,'error_token'=>array('cname'=>csrf_token(),'cvalue'=>csrf_hash()), 'message' =>array(),'border'=>true);
		$frmdata = $this->request->getPost();
		$session = $this->session->get('adminlogin');
		$agent = $this->request->getUserAgent();
		if($action == 'form')
		{
			$client_id = data_decode($frmdata['client_id']);
		
			if (!empty($client_id)) 
			{
				$check = $this->validate([
					'feedback' => ['rules' =>  'required','errors' =>  ['required' => 'Feedback is required']],
				]);
				if($check)
				{
					$frmdata = mysql_clean($frmdata);
					$feedback_info = array(
						'status' => 'A',
						'action_time' => date('Y-m-d H:i:s'),
						'client_id' => $client_id,
						'travel_experience' => $frmdata['feedback'][0],
						'accommodation' => $frmdata['feedback'][1],
						'management' => $frmdata['feedback'][2],
						'food_service' => $frmdata['feedback'][3],
						'agent_communication' => $frmdata['feedback'][4],
					);
					
					$sql = $this->curd_model->insert('crm_feedback',$feedback_info);
					if($sql){
							$response = [
								'success' => true,
							];
							echo json_encode($response); 
							exit;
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
						$response = [
						'success' => false,
						'error' => $error
						];
						echo json_encode($response);
						exit;
				}
			}
			else
			{
				$error['message']['refrence'] = '<p>There is problem try again later !.</p>';
				$response = [
					'success' => false,
					'error' => $error
					];
					echo json_encode($response);
					exit;
				
			}
		
			
		}
		echo json_encode($error);
	}
}











?>