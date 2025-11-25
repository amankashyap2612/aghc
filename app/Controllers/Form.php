<?php
namespace App\Controllers;
use CodeIgniter\Controller;
class Form extends BaseController
{
	public function action_update($action = null)
	{
		$error = array('success' => false,'error_token'=>array('cname'=>csrf_token(),'cvalue'=>csrf_hash()), 'message' =>array(),'border'=>true);
		$frmdata = $this->request->getPost();
		$session = $this->session->get('adminlogin');
		$agent = $this->request->getUserAgent();
		if($action == 'subscribe')
		{
			$subscribe = $this->curd_model->get_1('*', 'frm_subscribe',array('email'=>$frmdata['email']));
			if(!isset($subscribe))
			{
				$check = $this->validate([
					'email' =>['rules'=>'required', 'error'=> ['required'=>'Email is reqired']],
				]);
				if($check)
				{
					
					$form = array(
						'ip_address'  =>  $_SERVER['REMOTE_ADDR'],
						'system_info' =>  json_encode(array('browser'=>$agent->getBrowser(),'browser_ver'=>$agent->getVersion(),
						'platform'    =>  $agent->getPlatform())),
						'insert_time' => date('Y-m-d H:i:s'),
						'status'	  => 'A',
						'email'		  => $frmdata['email']
					);
					$sql = $this->curd_model->insert('frm_subscribe',$form);
					if($sql)
					{
						$error['success'] = true;
						$error['alert1'] ='Thank You for Subscribe Us';
					}
					else
					{
						$error['message']['reference'] ='<p>Error in Subscribe </p>';
					}
				}
				else
				{
					foreach ($_POST as $key => $value)
						{
							if($this->validation->hasError($key))
							{
								$error['message'][$key] =$this->validation->getError($key);
							}
						}
				}
					
					
			}
			else
			{
				 $error['message']['refrence'] = 'You Are Already Subscribe Us';
			}
		}
		else if($action == "consultant")
		{
			$check = $this->validate([
				'name' => ['rules' => 'required','errors'=>['required' => 'Name is required']],
				'email' => ['rules' => 'required','errors'=>['required' => 'Email is required']],
				'mobile' => ['rules' => 'required','errors'=>['required' => 'Mobile is required']],
				'message' => ['rules' => 'required','errors'=>['required' => 'Message is required']],
				'purpose' => ['rules' => 'required','errors'=>['required' => 'Purpose is required']],
				'country' => ['rules' => 'required','errors'=>['required' => 'Country is required']],
				'city' => ['rules' => 'required','errors'=>['required' => 'City is required']],
				'captcha_code' => ['rules' =>  'required','errors' =>  ['required' => 'Captcha is required']]
			]);
			if($check)
			{
				$captcha_code = $this->session->get('catcha_code');
				if($frmdata['captcha_code'] === $captcha_code)
				{
					$frmdata = mysql_clean($frmdata);
					$consultant = array
					(
						'ip_address'=>$_SERVER['REMOTE_ADDR'],
						'system_info'=>json_encode(array('browser'=>$agent->getBrowser(),'browser_ver'=>$agent->getVersion(),'platform'=>$agent->getPlatform())),
						'insert_time'=>date('Y-m-d H:i:s'),
						'name'=>$frmdata['name'],
						'contact'=>$frmdata['mobile'],
						'email_id'=>$frmdata['email'], 
						'purpose'=>$frmdata['purpose'], 
						'message'=>$frmdata['message'],
						'country'=>$frmdata['country'],
						'city'=>$frmdata['city'],
						'status' => 'A'
					);
					$sql = $this->curd_model->insert('frm_query',$consultant);
					if($sql)
					{
						
						$mail_settings = $this->curd_model->get_1('*','mail_settings',array('mail_owner'=>'website','template'=>'contact_form'));
						$subject = 'Check Mail Work';
						$mail_body =  contact_form_check($consultant); 
						$mail_response = send_mail($mail_settings, $frmdata['email'], $subject, $mail_body);
						if($mail_response['success'])
						{
							$error['success'] = true;
							$error['alert1'] = 'Thank you for Contacting with us. We will be contact you soon.  Please check your email address.';
						}
						else
						{
							$error['message']['refrence'] = $mail_response['message'];
						}  
							
					}
					else
					{
						$error['message']['reference'] = '<p>Error In Add Data</p>';
					}
				}
				else
				{
					$error['message']['refrence'] = 'Captcha is not verified properly please try again.';
				}
				
			}
			else
			{ 
				foreach($_POST as $key => $value)
				{
					if($this->validation->hasError($key))
					{
						$error['message'][$key] = $this->validation->getError($key);
					}
				}
			}
		}
		else if($action == "contact_us")
		{ 
			$check = $this->validate([
				'fname' => ['rules' => 'required','errors'=>['required' => 'First Name is required']],
				'lname' => ['rules' => 'required','errors'=>['required' => 'Last Name is required']],
				'email' => ['rules' => 'required','errors'=>['required' => 'Email is required']],
				'mobile' => ['rules' => 'required','errors'=>['required' => 'Mobile is required']],
				'message' => ['rules' => 'required','errors'=>['required' => 'Message is required']],
				'subject' => ['rules' => 'required','errors'=>['required' => 'Subject is required']],
			
			]);
			if($check)
			{
				$frmdata = mysql_clean($frmdata);
				$contact = array
				(
					'ip_address'=>$_SERVER['REMOTE_ADDR'],
					'system_info'=>json_encode(array('browser'=>$agent->getBrowser(),'browser_ver'=>$agent->getVersion(),'platform'=>$agent->getPlatform())),
					'insert_time'=>date('Y-m-d H:i:s'),
					'f_name'=>$frmdata['fname'],
					'l_name'=>$frmdata['lname'],
					'mobile'=>$frmdata['mobile'],
					'email'=>$frmdata['email'], 
					'subject'=>$frmdata['subject'], 
					'message'=>$frmdata['message'],
					'status' => 'A',
				);
				$sql = $this->curd_model->insert('frm_contact',$contact);
					if($sql)
					{
							$mail_settings = $this->curd_model->get_1('*','mail_settings',array('mail_owner'=>'website','template'=>'contact_form'));
							$subject = 'Check Mail Work';
							$mail_body =  contact_us_form_check($contact); 
							$mail_response = send_mail($mail_settings, $frmdata['email'], $subject, $mail_body);
							if($mail_response['success'])
							{
								 
								$error['success'] = true;
								// $error['message']['alert1'] = "Successfully registred, Please check your email address.";
								$error['alert1'] = 'Thank you for Contacting with us. We will be contact you soon.  Please check your email address.';
						 
							}
							else
							{
								$error['message']['refrence'] = $mail_response['message'];
							} 
					}
					else
					{
						$error['message']['reference'] = '<p>Error In Add Data</p>';
					}
			}
			else
			{ 
				foreach($_POST as $key => $value)
				{
					if($this->validation->hasError($key))
					{
						$error['message'][$key] = $this->validation->getError($key);
					}
				}
			}
		}
		else if($action == "call-schedule")
		{  
			$check = $this->validate([
				'name' => ['rules' => 'required','errors'=>['required' => 'Name is required']],
				'email' => ['rules' => 'required','errors'=>['required' => 'Email is required']],
				'mobile' => ['rules' => 'required','errors'=>['required' => 'Mobile is required']],
				'schd_date' => ['rules' => 'required','errors'=>['required' => 'Schedule Date is required']],
				'message' => ['rules' => 'required','errors'=>['required' => 'Message is required']],
				'captcha_code' => ['rules' =>  'required','errors' =>  ['required' => 'Captcha is required']]
			]);
			if($check)
			{
				$captcha_code = $this->session->get('catcha_code');
				if($frmdata['captcha_code'] === $captcha_code)
				{
					$frmdata = mysql_clean($frmdata);
					$contact = array
					(
						'ip_address'=>$_SERVER['REMOTE_ADDR'],
						'system_info'=>json_encode(array('browser'=>$agent->getBrowser(),'browser_ver'=>$agent->getVersion(),'platform'=>$agent->getPlatform())),
						'insert_time'=>date('Y-m-d H:i:s'),
						'name'=>$frmdata['name'],
						'mobile'=>$frmdata['mobile'],
						'email'=>$frmdata['email'], 
						'message'=>$frmdata['message'],
						'schd_date'=>date('Y-m-d',strtotime($frmdata['schd_date'])),
						'schd_time_slot'=>date('H:i:s',strtotime($frmdata['schd_date'])),
						'status' => 'A',
					);
					$sql = $this->curd_model->insert('frm_call_schedule',$contact);
						if($sql)
						{
							$mail_settings = $this->curd_model->get_1('*','mail_settings',array('mail_owner'=>'website','template'=>'call_schedule_form'));
							$subject = 'Video Call Schedule with AGHC consultant';
							$mail_body =  call_schedule_form($contact); 
							$mail_response = send_mail($mail_settings, $frmdata['email'], $subject, $mail_body);
							if($mail_response['success'])
							{
								 
								$error['success'] = true;
								//$error['message']['alert1'] = "Thank you for Contacting with us. We will be contact you soon.  Please check your email for video call.";
								$error['alert1'] = 'Thank you for Contacting with us. We will be contact you soon.  Please check your email for video call.';
						 
							}
							else
							{
								$error['message']['refrence'] = $mail_response['message'];
							} 
					}
					else
					{
						$error['message']['reference'] = '<p>Error In Add Data</p>';
					}
				}
				else
				{
					$error['message']['refrence'] = 'Captcha is not verified properly please try again.';
				}
			}
			else
			{ 
				foreach($_POST as $key => $value)
				{
					if($this->validation->hasError($key))
					{
						$error['message'][$key] = $this->validation->getError($key);
					}
				}
			}
		}
		echo json_encode($error);
	}
}











?>