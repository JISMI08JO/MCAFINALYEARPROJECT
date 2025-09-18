<?php
// defined('BASEPATH') OR exit('No direct script access allowed');
/*
 * Handles the user validated functions errors.
 * Send emails of error and save errors into database if ENVIRONMENT is production .
 * Show proper error information according to ENVIRONMENT.
 *   
 */
namespace App\Libraries;
class Function_verification {
    /*
     * Declaring member variables
     */
    private $CI;
    private $error_code;
    private $file_path;
    private $function_name;
    private $para_list = array();


    /*
    * Initialization of member variables
    * 
    * @param	array	$error_info	error information array
    * @return	void
    */
    function __construct($error_info) {
        // $this->CI =& get_instance();
        $this->error_code = $error_info['error_code'];
        $this->file_path = $error_info['file_path'];
        $this->function_name = $error_info['function_name'];
    }
    
    /*
    * Sets the parameters and error messages
    * 
    * @param	array	$param_list	Parameter liat array
    * @return	void
    */
    public function set_para_list($param_list) {
            $this->para_list[$param_list['var_name']]['value'] = $param_list['value'];
            $this->para_list[$param_list['var_name']]['message'] = $param_list['error_message'];
    }
    
    /*
    * Handle errors according to the ENVIRONMENT
    * 
    * @param	void
    * @return	void
    */
    public function error_handler() {
        switch (ENVIRONMENT) {
            case "production":
                $this->send_error_info_to_developer();
                $this->show_production_mode_error_msgs();
                //$this->save_errors();
                    break;
            case "":
                $this->show_development_mode_error_msgs();
                    break;
        }
    }
    
    /*
    * Sends error information to the system developer if ENVIRONMRNT is production 
    * 
    * @param	void
    * @return	void
    */
    private function send_error_info_to_developer(){
        $email_message = "<b>Error occured while execution.</b><br>";
        $email_message .= "Error informaition listed below.<br>";
        $email_message .= $this->generate_error_info_msg();
        $mail_config['mailtype'] = 'html';
        $this->CI->load->library('email');
        $this->CI->email->initialize($mail_config);
        $this->CI->email->from('fromemail@imaginewebtech.com', 'imaginewebtech.com');
        $this->CI->email->to($this->CI->config->item('developer_email'));
        //$this->CI->email->cc('another@another-example.com');
        //$this->CI->email->bcc('them@their-example.com');
        $this->CI->email->subject('Error/Exception occured at '.  base_url());
        $this->CI->email->message($email_message);
        $this->CI->email->send();
    }
    
    /*
    * If the value is an array, generate string of array;
    * 
    * @param	array    $var_value         variables value array
    * @return	string   $var_value_str     variables value string
    */
    private function get_array_value_to_str($var_value){
            $var_value_str = "<p style='margin-left:70px;'> Array { <br>";
            foreach ($var_value as $key=>$value){
                $var_value_str .= "<span style='margin-left:40px;'>".$key." => ".$value."<span><br>";
            }
            $var_value_str .= "}</p>";
            return $var_value_str;
    }
    
    /*
    * Generates Html error message
    * 
    * @param	void
    * @return	string   $error_message     Html error message string
    */
    private function generate_error_info_msg(){
        $error_message ='<p>Error Code: '.$this->error_code.'</p>
                        <p>Filename: '.$this->file_path.'</p>
                        <p>Function Name: '.$this->function_name.'</p>';
        foreach($this->para_list as $var_name => $details){
            $var_value = (is_array($details['value'])) ? $this->get_array_value_to_str($details['value']) : $details['value'];
            $error_message .= ' <p>Variable Name: '.$var_name.'</p>
                                <p>Variable Value: '.$var_value.'</p>
                                <p>Message:  '.$details['message'].'</p>';
        }   
        return $error_message;
    }
    
    /*
    * Show the error message according to development mode
    * 
    * @param	void
    * @return	void
    */
    private function show_development_mode_error_msgs(){
        echo '<div style="border:1px solid #990000;padding-left:20px;margin:0 0 10px 0;">'."\n";
        echo '<h4>An Error was encountered</h4>'."\n";
        $error_message = $this->generate_error_info_msg();
        echo $error_message;
        echo '</div>';
        exit();
    }
    
    /*
    * Show the error message according to production mode
    * 
    * @param	void
    * @return	void
    */
    private function show_production_mode_error_msgs(){
        echo '<div style="border:1px solid #990000;padding-left:20px;margin:0 0 10px 0;">'."\n";
        echo '<h4>An Error was encountered</h4>'."\n";
        $error_message ='<p>Error Code : '.  $this->error_code.'</p>
        <p>Message:  Unfortunatly some error was encountered while loading the page. Kindly contact to the admin.</p>';
        echo $error_message;
        echo '</div>';
        exit();
    }
    
    /*
    * Save the error messages into database if ENVIRONMENT is production
    * 
    * @param	void
    * @return	void
    */
    private function save_errors(){
        $error_array = array(   "error_code"       => $this->error_code,
                                "file_name"        => $this->file_path,
                                "function_name"    => $this->function_name,
                                "function_name"    => $this->function_name,
            );
            foreach ($this->para_list as $var_name => $details){
                $error_array[$var_name] = $details;
            }
        $json_error_str = json_encode($error_array);
        $this->CI->db->set('date_time',  date('Y-m-d H:i:s'));
        $this->CI->db->set('error_json', $json_error_str);
        $this->CI->db->set('created_by', "");
        $this->CI->db->set('created_at', date('Y-m-d H:i:s'));
        $this->CI->db->set('last_modified_by', "");
        $this->CI->db->set('last_modified_at', date('Y-m-d H:i:s'));
        $this->CI->db->set('ip_address',  $_SERVER["REMOTE_ADDR"]);
        /* logs values are remaining to set */
        $this->CI->db->insert("error_log");
    }
}
