<?php
//defined('BASEPATH') OR exit('No direct script access allowed');
	
if(!function_exists('contact_form_check'))
{
    function contact_form_check($consultant)
    {
        $msg = '
        <html>
            <head></head>
            <body>
                <div style="background: #efefef; padding: 0 15%;">
                    <div style="background: #fff; padding: 5px 3%;">
                        <div>
                        <div style="display: inline;text-align:center;">
                            <h3 style="margin: 10px 0;font-size: 35px;">AGHC</h3>
                        </div>
                        </div>
                        <hr style="height: 10px;background-color: black;border: none;">
                        <div>
                            <h3 style="text-align: center;">AGHC</h3>
                            <h3 style="text-align: center;">Consultation Enquiry</h3>
                            <p>Dear  '.$consultant['name'].'</p>
                            <p>we identified you are trying to Consultate with us on our website</p>
                            <p style="text-align:center;font-size:32px;"><b></b></p>
                            <br>
                            <br>
                            <p style="margin: 2px 0;">AGHC Delhi</p>
                            <p><BR></p>
                        </div>
                    </div>
                    
                    <div style="text-align: center; padding: 3%; font-family: monospace;">
                        <p style="font-size: 10px; margin: 0px;">© '.date('Y').' AGHC. All right reserved. Developed by PCTIL.</p>
                        <p style="font-size: 10px; margin: 0px;">PLEASE DO NOT PRINT THIS EMAIL TO SAVE ENVVIRONMENT</p>
                    </div>
                </div>
            </body>
        </html>
            
        ';
        
        return $msg;
    }
}



if(!function_exists('contact_us_form_check'))
{
    function contact_us_form_check($contact)
    {
        $msg_contact = '
        <html>
            <head></head>
            <body>
                <div style="background: #efefef; padding: 0 15%;">
                    <div style="background: #fff; padding: 5px 3%;">
                        <div>
                        <div style="display: inline;text-align:center;">
                            <h3 style="margin: 10px 0;font-size: 35px;">AGHC</h3>
                        </div>
                        </div>
                        <hr style="height: 10px;background-color: black;border: none;">
                        <div>
                            <h3 style="text-align: center;">Consultation Enquiry</h3>
                            <p>Dear '.$contact['f_name'].'  </p>
                            <p>we identified you are trying to Consultate with us on our website</p>
                            <p style="text-align:center;font-size:32px;"><b></b></p>
                            <br>
                            <br>
                            <p style="margin: 2px 0;">AGHC Delhi</p>
                            <p><BR></p>
                        </div>
                    </div>
                    
                    <div style="text-align: center; padding: 3%; font-family: monospace;">
                        <p style="font-size: 10px; margin: 0px;">© '.date('Y').' AGHC. All right reserved. Developed by PCTIL.</p>
                        <p style="font-size: 10px; margin: 0px;">PLEASE DO NOT PRINT THIS EMAIL TO SAVE ENVVIRONMENT</p>
                    </div>
                </div>
            </body>
        </html>
            
        ';
        
        return $msg_contact;
    }
}

if(!function_exists("call_schedule_form"))
{
	function call_schedule_form($contact)
	{
		$msg_contact = '
		<html>
            <head></head>
            <body>
                <div style="background: #efefef; padding: 0 15%;">
                    <div style="background: #fff; padding: 5px 3%;">
                        <div>
                        <div style="display: inline;text-align:center;">
                            <h3 style="margin: 10px 0;font-size: 35px;">AGHC</h3>
                        </div>
                        </div>
                        <hr style="height: 10px;background-color: black;border: none;">
                        <div>
                            <h3 style="text-align: center;">Video Call Schedule Appointment</h3>
                            <p>Dear '.$contact['name'].'  </p>
                            <p>We are happy to connect with you for Consultate with us via Video call. please use the below link for video call according to given schedule.</p>
							<p><a href="https://meet.google.com/wiq-ykao-eqn">https://meet.google.com/wiq-ykao-eqn</a></p>
						</div>
                    </div>
                    
                    <div style="text-align: center; padding: 3%; font-family: monospace;">
                        <p style="font-size: 10px; margin: 0px;">© '.date('Y').' AGHC. All right reserved. Developed by PCTIL.</p>
                        <p style="font-size: 10px; margin: 0px;">PLEASE DO NOT PRINT THIS EMAIL TO SAVE ENVVIRONMENT</p>
                    </div>
                </div>
            </body>
        </html>
		';
		return $msg_contact;
	}
}

if(!function_exists("feedback_form"))
{
	function feedback_form($client,$client_id)
	{
		$msg_contact = '
		<html>
            <head></head>
            <body>
                <div style="background: #efefef; padding: 0 15%;">
                    <div style="background: #fff; padding: 5px 3%;">
                        <div>
                        <div style="display: inline;text-align:center;">
                            <h3 style="margin: 10px 0;font-size: 35px;">AGHC</h3>
                        </div>
                        </div>
                        <hr style="height: 10px;background-color: black;border: none;">
                        <div>
                            <h3 style="text-align: center;">Feedback Form</h3>
                            <p>Dear '.$client.'  </p>
                            <p>We are happy to connect with you Please give us your feedback it will be help us to improve our organiztion.</p>
							<p><a href="'.site_url('feedback_form?response='.$client_id).'">click here</a></p>
						</div>
                    </div>
                    
                    <div style="text-align: center; padding: 3%; font-family: monospace;">
                        <p style="font-size: 10px; margin: 0px;">© '.date('Y').' AGHC. All right reserved. Developed by PCTIL.</p>
                        <p style="font-size: 10px; margin: 0px;">PLEASE DO NOT PRINT THIS EMAIL TO SAVE ENVVIRONMENT</p>
                    </div>
                </div>
            </body>
        </html>
		';
		return $msg_contact;
	}
}
if ( ! function_exists('crm_birthday'))
    {
        function crm_birthday($name,$date){
            $msg = '
            <!DOCTYPE html>
<html>
    <head>
		<title>Birthday</title>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
	</head>
	<body style=" margin:0 0; padding:0 0;">
		<table border="0" cellspacing="0" cellpadding="10" style="max-width:620px; margin:auto; box-shadow: 1px 15px 40px -5px rgba(0, 0, 0, 0.3); -webkit-box-shadow: 1px 15px 40px -5px rgba(0, 0, 0, 0.3);-moz-box-shadow: 1px 15px 40px -5px rgba(0, 0, 0, 0.3);-ms-box-shadow: 1px 15px 40px -5px rgba(0, 0, 0, 0.3);">
		<tr>
			<td colspan="3" style="padding:0 0;"><img src="https://www.pctiltd.com/images/birthdaycandle.gif" style="margin-top:0px; width:100%; display:block;"></td>
		</tr>
		<tr style="background-color:#fff;">
            <td style="padding:31px 35px 20px; font-family:arial; text-align:center;" colspan="3">
			   <p style="font-size:24px; line-height:24px; margin:0 0; padding-bottom:0px; color:#000; text-transform:uppercase;"><b style="border-bottom:1px solid #989898; padding:4px 18px;">'.$name.'</b></p>
			   <p style="font-size:12px; line-height:40px; margin:0 0; padding-bottom:0px; color:#000; text-transform:uppercase;"><b style="border-bottom:1px solid #989898; padding:4px 18px;">'.date('d',strtotime($date)).'<sup>'.date('S',strtotime($date)).'</sup> '.date('F',strtotime($date)).'</b></p>
               <p style="font-size:16px; line-height:26px; margin:0 0; padding-bottom:0px; padding-top:35px; color:#000;">
			   A wish for you on your birthday, whatever you ask may you receive, whatever you seek may you find, whatever you wish may it be fulfilled on your birthday and always. Happy birthday!
			   
               <p style="font-size:16px; line-height:24px; margin:0 0; padding-bottom:0px; color:#000; padding-top:30px;">Regards</p>
               <p style="font-size:16px; line-height:24px; margin:0 0; padding-bottom:0px; color:#000; font-weight:bold;">AGHC</p>
            </td>
        </tr>
		<tr>
            <td style="background-color:#fff; padding:0 0;" colspan="3" >
               <img src="https://www.pctiltd.com/images/birthdayfooter.png" style="width:100%; margin-top:15px; display:block;">
            </td>
        </tr>
		</table>
    </body>
</html> ';
            
            return $msg;
        } 
    }
if ( ! function_exists('crm_anniversary'))
    {
        function crm_anniversary($name,$year){
             $msg = '
<!DOCTYPE html>
<html>
    <head>
		<title>Anniversary</title>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
	</head>
	<body style=" margin:0 0; padding:0 0;">
		<table border="0" cellspacing="0" cellpadding="10" style="max-width:620px; margin:auto; box-shadow: 1px 15px 40px -5px rgba(0, 0, 	0, 	0.3); -webkit-box-shadow: 1px 15px 40px -5px rgba(0, 0, 0, 0.3);-moz-box-shadow: 1px 15px 40px -5px rgba(0, 0, 0, 0.3);-ms-box-shadow: 1px 15px 40px -5px rgba(0, 0, 0, 0.3);">
			<tr>
				<td colspan="3" style="padding:0 0;"><img src="https://www.pctiltd.com/images/wedding_anniversary.jpg" style="margin-top:0px; width:100%; display:block;"></td>
			</tr>
			<tr>
				<td style="padding:25px 50px 30px; font-family:arial; text-align:center; border-bottom:2px solid #810106;" colspan="3">
					<p style="font-size:24px; line-height:24px; margin:0 0; padding-bottom:0px; color:#000;"><b>'.$name.',</b> </p>
					<p style="font-size:16px; line-height:27px; margin:0 0; padding-bottom:0px; color:#000; padding-top:20px;">
						 Wishing you the best anniversary ever on this special day. May you have an inseparable bond of love throughout your marriage. Wishing you a very 
				    </p>
					<p style="text-align:center;"><b>Happy Wedding Anniversary!</b></p>
				</td>
			</tr>
		</table>
    </body>
</html>';
            
            return $msg;
        } 
    }

?>