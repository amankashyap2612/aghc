<?php
namespace App\Controllers;
use CodeIgniter\Controller;

class CrmMail extends BaseController
{
    public function crm_event()
    { 
        $this->birthday();
        $this->marriage_anniversary();
    }

    public function birthday()
    { 
        $birthdays = $this->curd_model->customquery1("SELECT * FROM `crm_client` WHERE `dob` LIKE '%" . date('-m-d') . "' AND `status` = 'A' ORDER BY `dob` ASC", array());

        if (count($birthdays) > 0) {
            foreach ($birthdays as $birth) { 
                $mail_settings = $this->curd_model->get_1('*', 'mail_settings', array('mail_owner' => 'website', 'template' => 'contact_form'));
                $subject = 'Happy Birthday ' . ucwords($birth->name);
                $mail_body = crm_birthday($birth->name, $birth->dob);
                $mail_response = send_mail($mail_settings, $birth->email, $subject, $mail_body); 
                if ($mail_response['success']) {
                    $error['success'] = true;
                } else {
                    $error['message']['refrence'] = $mail_response['message'];
                }
            }
        }
    }

    public function marriage_anniversary()
    { 
        $marriages = $this->curd_model->customquery1("SELECT * FROM `crm_client` WHERE `marriage_anniversary` LIKE '%" . date('-m-d') . "' AND `status` = 'A' ORDER BY `marriage_anniversary` ASC", array());

        if (count($marriages) > 0) {
            foreach ($marriages as $marriage) {
                $mail_settings = $this->curd_model->get_1('*', 'mail_settings', array('mail_owner' => 'website', 'template' => 'contact_form'));
                $subject = 'Congratulations  ' . ucwords($marriage->name);
                $mail_body = crm_anniversary(ucwords($marriage->name), $marriage->marriage_anniversary);
                $mail_response = send_mail($mail_settings, $marriage->email, $subject, $mail_body); 
                if ($mail_response['success']) {
                    $error['success'] = true;
                } else {
                    $error['message']['refrence'] = $mail_response['message'];
                }
            }
        }
    }
}
?>
