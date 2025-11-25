<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\CurdModel;
class News_and_update extends BaseController
{
	public function action_update($action = "")
	{
		$data['session'] = $this->session->get('adminlogin');
        $error = array('success' => false,'error_token'=>array('cname'=>csrf_token(),'cvalue'=>csrf_hash()), 'message' =>array(),'border'=>true);
        $frmdata = $this->request->getPost();
		if($action == "add_news")
		{
			$check = $this->validate([
				'news' =>['rules' => 'required','errors' =>['required' =>'News is required']],
				'url' =>['rules' => 'required','errors' =>['required' =>'Url is required']]
			]);
			if($check)
			{
				$frmdata = mysql_clean($frmdata);
				$insert = array(
					'status' => 'A',
					'last_update' => date('Y-m-d H:i:s'),
					'update_by'   => $data['session']['user_id'],
					'news'	 	  => $frmdata['news'],
					'url' => $frmdata['url']
				);
				$sql = $this->curd_model->insert('news_and_update', $insert);
				if($sql)
				{
					$error['success'] = true;
				}
				else
				{
					$error['message']['reference'] ='<p>Error in Add Product</p>';
				}
			}
			else
			{
				foreach($_POST as $key =>$value)
				{
					if($this->validation->hasError($key))
					{
						$error['message'][$key] = $this->validation->getError($key);
					}
				}
			}
		}
		else if($action == "change_news_status")
		{
			$check = $this->validate([
				'status' => ['rules' =>  'required','errors' =>  ['required' => 'Status is required']],
				'id' => ['rules' =>  'required','errors' =>  ['required' => 'Object is required']]
			]);

			if($check)
			{

				$status = array(
				'last_update' => date('Y-m-d H:i:s'),
				'update_by'   => $data['session']['user_id'],
				'status'      =>(($frmdata['status']== 'D')?'A':'D')
				);
				$change = $this->curd_model->update_table('news_and_update', $status, array('id'=>$frmdata['id']));
				if($change){
					$error['success'] = true;
				}else{
					$error['message']['refrence'] = '<span class="frm-error form_err">Error in data storing please try again.</span>';
				}
			}
			else
			{
				foreach($_POST as $Key => $value)
				{
					if ($this->validation->hasError($key)) {
						$error['message'][$key] = $this->validation->getError($key);
					}
				}
			}
		}
		else if($action == "update_news")	
		{
			$check = $this->validate([
				'edt_id' =>['rules' => 'required','errors' =>['required' =>'Object is required']],
				'edt_news' =>['rules' => 'required','errors' =>['required' =>'News is required']],
				'edt_url' =>['rules' => 'required','errors' =>['required' =>'Url is required']]
			]);
			if($check)
			{
				$upload = array(
					'status' 	  => 'A',
					'last_update' => date('Y-m-d H:i:s'),
					'update_by'   => $data['session']['user_id'],
					'news'	 	  => $frmdata['edt_news'],
					'url' 		  => $frmdata['edt_url'], 
				);
				$sql = $this->curd_model->update_table('news_and_update', $upload, array('id'=>$frmdata['edt_id']));
				if($sql){
					$error['success'] = true;
				}else{
					$error['message']['refrence'] = '<span class="frm-error form_err">Error in data storing please try again.</span>';
				}
			}
			else
			{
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

