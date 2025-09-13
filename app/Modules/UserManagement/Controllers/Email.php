<?php

namespace App\Modules\UserManagement\Controllers;
use CodeIgniter\Controller;
use App\Modules\UserManagement\Libraries\SendMail;
class Email extends Controller
{
    public function index()
    {
        $emailLib = new SendMail();
        $emailDetails = [
            "from_email" => 'training@imaginewebtech.com',
            "from_name" => 'Training - EOU',
            "to_email" => 'project-wa@imaginewebtech.com',
            "subject" => 'Email Library Test',
            "message" => 'Testing the email library class.',
        ];

        $ccList = ['info@ezycrd.com'];
        $result = $emailLib->sendEmail($emailDetails, $ccList);

        if ($result === true) {
            echo 'Email successfully sent';
        } else {
            echo 'Email sending failed. Debug info:<br>';
            echo '<pre>' . print_r($result, true) . '</pre>';
        }
    }
}
