<?php 


use CodeIgniter\Database\Query;
use Config\Services;
use CodeIgniter\Encryption\Encryption;
use CodeIgniter\Session\Session;
use CodeIgniter\Settings\Settings;
/*
 * this helper contains functions for set encrypted session data, get decrypted session data, delete session etc. 
 */



/**
* set encrypted session data
*
*
* @param	string	$sess_name                  name of the session data stored in session
* @param	array	$sess_data                  data stored in session
* @return	void
*/

if ( ! function_exists('SetSession')){
    function SetSession($sess_name, $sess_data){
        VfSessData($sess_name, $sess_data); 
        $session = \Config\Services::session();
        $encrypter = \Config\Services::encrypter();// load session, encryption libraries
        $json_data = json_encode($sess_data);
        $encrypted_data = $encrypter->encrypt($json_data);
        $session->set($sess_name,$encrypted_data);
    }
}

/**
* get decrypted session data
*
*
* @param	string	$sess_name                  name of the session data stored in session
* @return	array   $sess_data                  data stored in session
*/
// if ( ! function_exists('GetSession')){
//     function GetSession($sess_name){
        
//         $sess_data = [];
//         $session = \Config\Services::session(); 
      
//         $encrypter = \Config\Services::encrypter();
//         if ($session->has($sess_name)) {
//             $session_data = $session->get($sess_name);
//             $decrypted_data = $encrypter->decrypt($session_data);
//             $sess_data=json_decode($decrypted_data, TRUE);
//         } //echo"<pre>";
//         // print_r($sess_data);
//         // exit();
      
//         return $sess_data;
       
    
//     }
// }
// latest code 
if (! function_exists('Getsession')) {
    function GetSession($sess_name) {
        $sess_data = array();
        $session = \Config\Services::session();
        $encrypter = \Config\Services::encrypter();
        if ($session->get($sess_name) !== null) {
            $session_data = $session->get($sess_name);

            // Assuming you've set the encryption key in app/config/App.php
            $key = config('Encryption')->key;
            //  $key = $encrypter->key; // in app/Config/Encryption.php
            
             if (is_array($session_data)) {
                $sess_data = $session_data;
            } else {
            $decrypted_data = $encrypter->decrypt($session_data);
            
            $sess_data = json_decode($decrypted_data, TRUE);
        }
    } 
    //          echo"<pre>";
    //         print_r($sess_data);
    //         exit();
          

      
        return $sess_data;
    }
}

/**
* unsetting a value in session
*
*
* @param	string/array	$sess_name                  name of the session data stored in session
* @return	void
*/
if ( ! function_exists('UnsetSession')){
    function UnsetSession($sess_name){
        $session = \Config\Services::session();
        $session->remove($sess_name);
    }
}

/**
* Delete session record from database
*
*
* @param	string	$session_id                  current session id
* @return	void
*/
// if ( ! function_exists('remove_session')){
//     function remove_session($session_id){        
//         $db = \Config\Database::connect();
//         $session_table_name =  config(App::class)->sess_save_path;
//         $db->delete($session_table_name, "id='".$session_id."'");
//     }
// }
// Assuming this function is inside a model class


// if ( ! function_exists('remove_session')){
// function remove_session($session_id) 
//     {
//         $db = \Config\Database::connect();
//         $session_table_name = config(App::class)->sess_save_path; 
//         $builder = $db->table($session_table_name);
//         $builder->where('id', $session_id);
//         $builder->delete();
//     }
// }





if (!function_exists('RemoveSession')) {
    function RemoveSession($session_id)
    {
        $db = \Config\Database::connect();

        $sessionTableName = config('Session')->savePath;

        $builder = $db->table($sessionTableName);
        $builder->where('id', $session_id);
        $builder->delete();
    }
}

/**
* Validates the $sess_data parameter of set_common_views() function
* Generate proper error messages according to ENVIRONMENT
*
* @param	array	$common_views_conf	common view files name
* @return	void
*/
if (!function_exists('VfSessData')) {
    function VfSessData($sess_name, $sess_data) {
        $msg_sess_name = ""; // initialize $error_msg_arr by empty array
        $msg_sess_data = ""; // initialize $error_msg_arr by empty array
        // $CI = & get_instance();  // get access to codeigniter object
        /*
         * load function_verification library to handle verification errors
         * give parameter to constructor as array(error_code, file_path, function_name)
         * 
         */
        $function_verification = new \App\Libraries\Function_verification([
            'error_code' => 'UD_102',
            'file_path' => '/app/Helpers/session_helper.php',
            'function_name' => 'SetSession'
        ]);
        /*
         *  Verify variable $sess_data
         */
        /* check variable type is array or not */
        if ($sess_data == "") {
            $msg_sess_data .= 'should not be empty';
            $function_verification->setParaList(array('var_name' => 'sess_data', "value" => $sess_data, "error_message" => $msg_sess_data));
        }
        /*
         *  Verify variable $sess_name
         */
        if ($sess_name == "") {
            $msg_sess_name = 'String is empty';
            $function_verification->setParaList(array('var_name' => 'sess_name', 'value' => $sess_name, "error_message" => $msg_sess_name));
        }
            
        if($msg_sess_name != "" || $msg_sess_data != ""){
            $function_verification->errorHandler();
        }
    }
}