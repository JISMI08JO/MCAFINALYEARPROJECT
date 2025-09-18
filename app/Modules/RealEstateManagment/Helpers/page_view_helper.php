<?php 

use CodeIgniter\Config\App;
use CodeIgniter\Services;
//  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
* loads common view files
*
* Logs PHP generated error messages
*
* @param	array	$common_views_conf	common view files name
* @param	array	$data                   data required in the view files
* @return	void
*/
if ( ! function_exists('set_common_top_views')){
    function set_common_views($common_views_conf, $data = array()){
        vf_set_common_views($common_views_conf, $data);
        $template_common_files_folder =  config('App')->common_template_files_folder;
        $login_session_name =  config('App')->login_session_name;
        $user_dtls = GetSession($login_session_name);
      
        foreach ($common_views_conf as $html_feature => $isAvailable){
            $view_file = $isAvailable ? 'set_'.$html_feature : NULL;
            if($view_file){
               echo view($template_common_files_folder.$view_file,$data);
            }
        }    
    }
}
if (!function_exists('set_pagination_rec_per_page')) {
    function set_pagination_rec_per_page($redirect_class = "manage_event/index"){
        $session = config\Services::session();
        $per_page = $session->get("rec_per_page");
        $options = array('10' => '10', '20' => '20', '50' => '50', '100' => '100', '250' => '250', '500' => '500');
        $record_per_page_str = '';
        $record_per_page_str .= '<select name="per_page" class="form-control form-control-sm" onchange="set_rec_per_page(\''.base_url().'change_password/set_record_per_page/\''.'+this.value, \''.base_url().$redirect_class.'\');">';
//        $record_per_page_str .= '<select name="per_page" class="form-control form-control-sm" onchange="window.location =\''.$url.'\'+this.value;">';
        foreach ($options as $value=>$label){
            $selected = $per_page == $value ? 'selected' : '';
            $record_per_page_str .= '<option value="'.$value.'" '.$selected.'>'.$label.'</option>';
        }
        $record_per_page_str .= '</select> rec./pg.';                    
        return $record_per_page_str;
    }
}
/**
* Validates the $common_views_conf parameter of set_common_views() function
* Generate proper error messages according to ENVIRONMENT
*
* @param	array	$common_views_conf	common view files name
* @return	void
*/
if (!function_exists('vf_set_common_views')) {
    function vf_set_common_views($common_views, $data) {
        $msg_common_views_conf = ""; // initialize $error_msg_arr by empty array
        $msg_data = ""; // initialize $error_msg_arr by empty array
        // $CI = & get_instance();  // get access to codeigniter object
        /*
         * load function_verification library to handle verification errors
         * give parameter to constructor as array(error_code, file_path, function_name)
         * 
         */
        // Assuming you are within a controller or another class that extends CodeIgniter\Controller

            // Load the function_verification library using Dependency Injection
        $function_verification = new \App\Libraries\Function_verification([
           
            'error_code'     => 'UD_101',
            'file_path'      => '/implementation/helpers/page_view_helper.php',
            'function_name'  => 'set_common_views'
        ]);
       
        /*
         *  Verify variable $common_views
         */
        /* check variable type is array or not */
        if (!is_array($common_views)) {
            $msg_common_views_conf .= 'Not an array';
        } else {
            /* check if array is empty */
            $view_arr_count = count($common_views);
            $msg_common_views_conf .= ($view_arr_count > 0) ? check_array_key_sequence( $common_views) : 'Array is empty';
        }
        if($msg_common_views_conf != "") {
            $function_verification->set_para_list(array('var_name' => 'common_views_conf', "value" => $common_views, "error_message" => $msg_common_views_conf));
        }
        /*
         *  Verify variable $data
         */
        if (!is_array($data)) {
            $msg_data = 'Not an array';
            $function_verification->set_para_list(array('var_name' => 'data', 'value' => $data, "error_message" => $msg_data));
        }
            
        if($msg_data != "" || $msg_common_views_conf != ""){
            $function_verification->error_handler();
        }
    }
}

/**
* Verify variable $common_views_conf
* create keys array to compare it with config common_top_views or common_bottom_views 
* check array is common_top_views or  common_bottom_views array and check the array keys are same as config array. 
* if the array keys are not same as config array give message.
* 
* @param	Codeigniter	$CI             Codeigniter object
* @param	array   	$common_views	Common View array
* @return	void
*/
if (!function_exists('check_array_key_sequence')) {
    
    function check_array_key_sequence( $common_views){
        $common_top_views =  config('App')->common_top_views;
        $common_bottom_views =  config('App')->common_bottom_views;
        $view_arr_count = count($common_views);
        $msg_common_views_conf = "";
        foreach ($common_views as $key => $value) {
            $common_views_key_arr[] = $key;
        }
       
        if ($view_arr_count == count($common_top_views) || $view_arr_count == count($common_bottom_views)) {
            if ($view_arr_count == count($common_top_views)) {
                $correct_array = ($common_views_key_arr === $common_top_views) ? TRUE : FALSE;
            } else if ($view_arr_count == count($common_bottom_views)) {
                $correct_array = ($common_views_key_arr === $common_bottom_views) ? TRUE : FALSE;
            }
            if (!$correct_array) {
                $msg_common_views_conf .= 'Array Keys are incorrect or having elements in incorrect sequence';
            }
        } else {
            $msg_common_views_conf .= 'Array Contains incorrect no. of elements';
        }
        return $msg_common_views_conf;
    }
}

if (!function_exists('form_hour')) {
   /* function form_hour($field_name = "hours", $other_attributes = "id='hours'", $default_value = "00"){
        $field_str = "<select name='".$field_name."'"
                //$other_attributes !="" ? $other_attributes : ""
                . ">"
                . "<option>"
                . "</select>"
    }*/
}

/**
* helper function for debugging purpose
* prints the values of an array
*
* @param	array	$arr	array to be printed
* @param        boolean $exit   if 'true' PHP script will exit after printing the array 
* @return	void
*/
if(!function_exists('')){
    // 
    function printArray($arr,$exit=true){
        echo "<pre>";
        print_r($arr);
        if($exit){ exit();}
    }
    
}