<?php
namespace App\Libraries;

use CodeIgniter\Controller;
use CodeIgniter\Email\Email;
use App\Config;
use App\Libraries\ManageLog;
use CodeIgniter\HTTP\CURLRequest;

class SendViaZepto
{
    public function sendEmail(string $message, array $data, string $subject)
    {
        $emailDetails = $this->setEmail($data, $message, $subject);
        $errorMessage = $this->validateValues($emailDetails);

        if (count($errorMessage) > 0) {
            // Log email errors
            $log=new ManageLog();
            $log->emailLog($emailDetails, $errorMessage, debug_backtrace());
           
        } else {
            $this->sendZeptoEmail($emailDetails); // Implement Zepto-specific sending
           
        }
    }

    private function validateValues(array $emailDetails): array
    {
        $errorMessage = [];

        foreach (['from_name', 'to_email', 'to_name', 'subject', 'message'] as $field) {
            if (empty($emailDetails[$field])) {
                $errorMessage[$field] = ucfirst($field) . " is missing";
            } elseif ($field === 'to_email' && !$this->validateEmail($emailDetails[$field])) {
                $errorMessage[$field] = "To email id is invalid";
            }
        }

        return $errorMessage;
    }

    private function validateEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    private function setEmail(array $data, string $message, string $subject): array
    {
      helper('db');
        $config_details = GetConfigSettings();
        $fromemail = $config_details['from_email'];
        $fromname = $config_details['from_mail_name'];
        $set_email = array(
            "from_email" => $fromemail/*"admin@imaginewebtech.info"*/, 
            "from_name" => $fromname,
            "to_name" =>  $data['name'],
            "to_email" =>$data['email'],
            "subject" => $subject,
            "message" => $message
        );
        // var_dump($set_email); exit();
        return $set_email;
    }

    private function sendZeptoEmail($emailDetails)
    {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.zeptomail.in/v1.1/email",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSLVERSION => CURL_SSLVERSION_TLSv1_2,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode(array(
                "from" => array("address" => "admin@imaginewebtech.info"),
                "to" => array(array(
                    "email_address" => array(
                        "address" => $emailDetails['to_email'],
                        "name" => $emailDetails['to_name']
                    )
                )),
                // "bcc" => array(array(
                //     "email_address" => array(
                //         "address" => "info@ezycrd.com",
                //         "name" => "BCC Recipient"
                //     )
                // )),
                "subject" => $emailDetails['subject'],
                "htmlbody" => $emailDetails['message'],
            )),
            CURLOPT_HTTPHEADER => array(
                "accept: application/json",
                "authorization: Zoho-enczapikey PHtE6r0JRem+iGN68UJT7KTrFJatNoJ6qbs1LwUS4Y9CX/8CF00G/Yosmj/johp/VfEQFKGcm9pst7ybtuyFdGrlPT1JXWqyqK3sx/VYSPOZsbq6x00atV4edEPZUI/ret9t0SzeudncNA==",
                "cache-control: no-cache",
                "content-type: application/json",
            ),
        ));
    
        $response = curl_exec($curl);
        $err = curl_error($curl);


  
        curl_close($curl);
    
        if ($err) {
            echo "cURL Error #:" . $err;
        } 
    }
    
}
