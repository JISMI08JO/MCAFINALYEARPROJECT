<?php
namespace App\Libraries;

use CodeIgniter\Email\Email;
use CodeIgniter\Config\Services;
/**
 * Exenstion File Email Class
 */
		
class MA_Email extends Email {
    private $from_email;
    private $from_name;
    private $to_email;
    private $config;
    
    public function __construct(array $config = array())
    {
        parent::__construct($config);
       
    }
    
    private function set_from_email() {
        helper('db');
        $config_details = get_config_settings();
        $this->from_email = $config_details['from_email'];
        $this->from_name = $config_details['from_mail_name'];
    }
    
    private function set_to_email($to_email) {
        /*$this->CI->config->item('email');
        if(ENVIRONMENT === "development") {
            $this->to_email = "mahesh@technoforce.net";//$this->CI->config->item("developer_email");
        } else if (ENVIRONMENT === "production"){
            $this->to_email = $to_email;
        }*/
        $this->to_email = $to_email;
    }
    
    public function send_email(array $email_details = array()) {
        if(config('send_email')) {
            if(count($email_details) > 0) {
                $this->set_from_email();
                $this->set_to_email($email_details['to_email']);

                $this->initialize($this->config); 
                $this->from($this->from_email, $this->from_name);
                $this->to($this->to_email);
                $this->subject($email_details['subject']);
                $this->message($email_details['message']);
                return $this->send();
            } else {
                $this->_set_error_message('email details must be an array');
            }
        }
    }
}