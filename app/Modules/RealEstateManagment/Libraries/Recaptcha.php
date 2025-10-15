<?php
namespace App\Modules\RealEstateManagment\Libraries;
use CodeIgniter\Config\Services;
class Recaptcha
{
    public function handleResponse($recaptchaToken)
        {
            $url = 'https://www.google.com/recaptcha/api/siteverify';
            $data = [
                'secret'   => SECRETKEY,
                'response' => $recaptchaToken
            ];
    
            $options = [
                'http' => [
                    'header'  => 'Content-type: application/x-www-form-urlencoded',
                    'method'  => 'POST',
                    'content' => http_build_query($data)
                ]
            ];
    
            $context  = stream_context_create($options);
            $result = file_get_contents($url, false, $context);
            $resultJson = json_decode($result);
            return $resultJson;
        }
    
    }

