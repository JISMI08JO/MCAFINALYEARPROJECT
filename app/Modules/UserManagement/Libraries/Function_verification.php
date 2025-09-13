<?php
// defined('BASEPATH') OR exit('No direct script access allowed');
/*
 * Handles the user validated functions errors.
 * Send emails of error and save errors into database if ENVIRONMENT is production .
 * Show proper error information according to ENVIRONMENT.
 *   
 */
namespace App\Libraries;

use CodeIgniter\Config\Services;
use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Email\Email;
class Function_verification {
    /*
     * Declaring member variables
     */
    private $error_code;
    private $file_path;
    private $function_name;
    private $para_list = [];


    /*
    * Initialization of member variables
    * 
    * @param	array	$error_info	error information array
    * @return	void
    */
    // function __construct($error_info) {
    //     // $this->CI =& get_instance();
    //     $this->error_code = $error_info['error_code'];
    //     $this->file_path = $error_info['file_path'];
    //     $this->function_name = $error_info['function_name'];
    // }
    public function __construct(array $error_info)
    {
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
   
    
    public function setParaList(array $param_list): void
    {
        $this->para_list[$param_list['var_name']]['value'] = $param_list['value'];
        $this->para_list[$param_list['var_name']]['message'] = $param_list['error_message'];
    }
    
    /*
    * Handle errors according to the ENVIRONMENT
    * 
    * @param	void
    * @return	void
    */
 
    public function errorHandler(): void
    {
        switch (ENVIRONMENT) {
            case 'production':
                $this->sendErrorInfoToDeveloper();
                $this->showProductionModeErrorMessages();
                //$this->saveErrors();
                break;
            case 'development':
                $this->showDevelopmentModeErrorMessages();
                break;
        }
    }
    
    /*
    * Sends error information to the system developer if ENVIRONMRNT is production 
    * 
    * @param	void
    * @return	void
    */

    private function sendErrorInfoToDeveloper(): void
    {
        $email = Services::email();
        $email->setMailType('html');
        $email->setFrom('fromemail@imaginewebtech.com', 'imaginewebtech.com');
        $email->setTo(config('App')->developerEmail);
        $email->setSubject('Error/Exception occurred at ' . base_url());
        $email->setMessage($this->generateErrorInfoMsg());

        $email->send();
    }
    
    /*
    * If the value is an array, generate string of array;
    * 
    * @param	array    $var_value         variables value array
    * @return	string   $var_value_str     variables value string
    */
  
    private function getArrayValueToString(array $var_value): string
    {
        $varValueStr = "<p style='margin-left:70px;'> Array { <br>";
        foreach ($var_value as $key => $value) {
            $varValueStr .= "<span style='margin-left:40px;'>" . $key . " => " . $value . "<span><br>";
        }
        $varValueStr .= "}</p>";
        return $varValueStr;
    }
    /*
    * Generates Html error message
    * 
    * @param	void
    * @return	string   $error_message     Html error message string
    */

    private function generateErrorInfoMsg(): string
    {
        $error_message = '<p>Error Code: ' . $this->error_code . '</p>
                        <p>Filename: ' . $this->file_path . '</p>
                        <p>Function Name: ' . $this->function_name . '</p>';
        foreach ($this->para_list as $var_name => $details) {
            $var_value = (is_array($details['value'])) ? $this->getArrayValueToString($details['value']) : $details['value'];
            $error_message .= ' <p>Variable Name: ' . $var_name . '</p>
                                <p>Variable Value: ' . $var_value . '</p>
                                <p>Message:  ' . $details['message'] . '</p>';
        }
        return $error_message;
    }
    
    /*
    * Show the error message according to development mode
    * 
    * @param	void
    * @return	void
    */
 
    
    
    private function showDevelopmentModeErrorMessages(): void
    {
        echo '<div style="border:1px solid #990000;padding-left:20px;margin:0 0 10px 0;">' . "\n";
        echo '<h4>An Error was encountered</h4>' . "\n";
        $error_message = $this->generateErrorInfoMsg();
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
   
    private function showProductionModeErrorMessages(): void
    {
        echo '<div style="border:1px solid #990000;padding-left:20px;margin:0 0 10px 0;">' . "\n";
        echo '<h4>An Error was encountered</h4>' . "\n";
        $error_message = '<p>Error Code : ' . $this->error_code . '</p>
        <p>Message:  Unfortunately some error was encountered while loading the page. Kindly contact the admin.</p>';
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
    private function saveErrors(ConnectionInterface $db): void
    {
        $error_array = [
            "error_code" => $this->error_code,
            "file_name" => $this->file_path,
            "function_name" => $this->function_name,
        ];
        foreach ($this->para_list as $var_name => $details) {
            $error_array[$var_name] = $details;
        }
        $json_error_str = json_encode($error_array);

        $db->table('error_log')->insert([
            'date_time' => date('Y-m-d H:i:s'),
            'error_json' => $json_error_str,
            'created_by' => "",
            'created_at' => date('Y-m-d H:i:s'),
            'last_modified_by' => "",
            'last_modified_at' => date('Y-m-d H:i:s'),
            'ip_address' => $_SERVER["REMOTE_ADDR"]
        ]);
    }
}

