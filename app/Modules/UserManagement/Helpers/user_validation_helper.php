<?php
/**
 *  This helper contains functions for validate login user, check permissions, get permitted links/ operations etc
 */

use CodeIgniter\Controller;
use Config\Services;
use CodeIgniter\HTTP\Exceptions\HTTPException;


if(!function_exists('isPermitted')){
    function isPermitted( $role, $main_link = FALSE ){
        $permitted_roles = array();
        $login_session_name =  config('App')->login_session_name;
        $user_type_role =  config('App')->user_type_roles;
        $user_dtls = GetSession($login_session_name);
        // echo"<pre>";
        // print_r( $user_dtls);
        // exit();
       
        if($role == "change_password"){
            return TRUE; 
        }
        $user_dtls['type']="SUPER_ADMIN";
        switch ($user_dtls['type']){
            case "SUPER_ADMIN": return TRUE; 
                break;
            case "USER": case "ADMIN":
                /* get the USER, ADMIN users assigned roles from config array */
                    $user_type_roles = $user_type_role;
                    $permitted_roles = $user_type_roles[$user_dtls['type']];
                    foreach ($permitted_roles as $main_role => $permitted_roles){
                        $permitted_main_link[] = $main_role;
                        foreach ($permitted_roles as $role_title){
                            $permitted_user_roles[] = $role_title;
                        }
                    }
                    
                break;
        }
        if($main_link){
            if(in_array($role, $permitted_main_link)){
                return TRUE;
            } else {
                return FALSE;
            }
        }
        if(in_array($role, $permitted_user_roles)){
            return TRUE;
        }else {
            return FALSE;
        }
    }
}
if ( ! function_exists('ValidateUser'))
{
    function ValidateUser($class_name = "")
    {
        $exceptions = \Config\Services::exceptions();
        helper(['session', 'url']);
        $login_session_name =  config('App')->login_session_name;
       
        $user_dtls = GetSession($login_session_name);

     
        if (count($user_dtls) == 4) {
            if ($class_name == "Login") {
                return $user_dtls;
            } else if (isPermitted($class_name, TRUE)) {
                return $user_dtls;
            } else {
                // LogoutUser(FALSE);
                $err_message = 'We could not recognize your request, kindly <a href="' . base_url("manage_event") . '">Click here</a> to view the list of Events.';
                throw new \CodeIgniter\Exceptions\PageNotFoundException($err_message);
            }
        } else {  
        LogoutUser(FALSE);
        $error_message = '
        
            Invalid page reference found, You must ';
   
         print( $error_message );
        // show_error($err_message, '', 'Invalid Page Reference');
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound( $error_message);

        exit();
        }
    }
    
}

if(!function_exists('LogoutUser')){
   
    function LogoutUser($redirect = TRUE){
       
        $session = \Config\Services::session();
        helper(['session', 'url']);;
        UnsetSession ( config('App')->login_session_name);
        
        $session->remove( config('App')->login_session_name);
        $session->destroy();
        
        RemoveSession($session->session_id);
        if($redirect){
        // return redirect()->to(base_url().'');
        }
    }
}



if(!function_exists('is_same_page_referer')){
    function is_same_page_referer($page_reference){
        $session = \Config\Services::session();
        $previousUrl = $session->get("previous_url");        
        $currentUrl = $_SERVER['REQUEST_URI'];
       
        if (!is_null($page_reference) && $previousUrl == $page_reference && strpos($currentUrl, $page_reference) !== false) {
            return true;
    
        }
        $session->set('page', '0');
        return false;
    }
}

if(!function_exists('query_str_encode')){
    function query_str_encode($data) { 
        $salt = "url_encrypt_key";
        $encrypted_str = rtrim( strtr( base64_encode($project_id . $salt), '+/', '-_'), '='); 
        return $encrypted_str;
    }
}

if(!function_exists('query_str_encode')){
    function query_str_encode($data) { 
        $salt = "url_encrypt_key";
        $str_with_salt = base64_decode(str_pad(strtr($encrypted_id, '-_', '+/'), strlen($encrypted_id) % 4, '=', STR_PAD_RIGHT));
        $decrypted_str = str_replace($salt, "", $str_with_salt);
        return $decrypted_str;
    }
}
    
/* Start of time input*/
if(!function_exists('input_time')){
    function input_time($fld_name, $time='', $attribute_array=array(), $show_fld_err = TRUE){
        if($time!=''){
            $hr = date('h', strtotime($time));
            $min = date('i', strtotime($time));
            $ampm = date('A', strtotime($time));
        } else {
            $hr = "";
            $min = "";
            $ampm = date('A');
        }
        $ampmOpt = array('AM'=>'AM','PM'=>'PM');
        if(count($attribute_array)>0){
            $container_Attr_str = built_attribute_str('container_time', $attribute_array['container_time']);
            $input_hr_Attr_str = built_attribute_str('input_hr', $attribute_array['input_hr']);
            $input_min_Attr_str = built_attribute_str('input_min' ,$attribute_array['input_min']);
            $input_ampm_Attr_str = built_attribute_str('input_ampm' ,$attribute_array['input_ampm']);
        }
        
        $str = '<div class="ItimeFld" '.$container_Attr_str.'>'."\n";
        $str .= '<div class="hrDiv"><input type="number" '.$input_hr_Attr_str.' name="'.$fld_name.'_hr" id="'.$fld_name.'_hr" placeholder="Hr." value="'.set_value($fld_name.'_hr',$hr).'" min="1" max="12"></div>'."\n";
        $str .= '<div class="minDiv"><input type="number" '.$input_min_Attr_str.' name="'.$fld_name.'_min" id="'.$fld_name.'_min" placeholder="Min." value="'.set_value($fld_name.'_min',$min).'" min="0" max="59"></div>'."\n";
        $str .= '<div class="ampmDiv">'.form_dropdown($fld_name.'_ampm', $ampmOpt, set_value($fld_name.'_ampm',set_value($fld_name.'_ampm',$ampm)), $input_ampm_Attr_str).'</div>'."\n";
        $str .= '</div>'."\n";
        if($show_fld_err){
            $str .= form_error($fld_name.'_hr','<div class="Ierror">','</div>').' ';
            $str .= form_error($fld_name.'_min','<div class="Ierror">','</div>').' ';
            $str .= form_error($fld_name.'_ampm','<div class="Ierror">','</div>');
        }
        return $str;
    }    
}
if(!function_exists('show_input_time_error')){
    function show_input_time_error($fld_name){
        $str = form_error($fld_name.'_hr','<div class="Ierror">','</div>').' ';
        $str .= form_error($fld_name.'_min','<div class="Ierror">','</div>').' ';
        $str .= form_error($fld_name.'_ampm','<div class="Ierror">','</div>');
        return $str;
    }
}
if(!function_exists('built_attribute_str')){
    function built_attribute_str($element_name, $attribute_array = array()){
        $attr_str = "";
        if(count($attribute_array)>0){
            foreach($attribute_array as $attr_name => $attr_value){
                if($attr_name=='class'){
                    $attr_value .= ($element_name != 'container_time') ? " form-control" : $attr_value;
                }
                $attr_str .= $attr_name.'="'.$attr_value.'" ';
            }
        }
        return $attr_str;
    }
}
if(!function_exists('create_12hr_str')){
    function create_12hr_str($hr, $min, $meridian){
        $hr_str = (string)$hr;
        $min_str = (string)$min;
        $hr_str = strlen($hr_str)==1 ? '0'.$hr_str : $hr_str;
        $min_str = strlen($min_str)==1 ? '0'.$min_str : $min_str;        
        return $hr_str.':'.$min_str.' '.$meridian;
    }    
}
/* End of time input*/

/*
 * Function to print given array in format
 *  */
if(!function_exists('array_print')){
    function array_print($array = array(), $exit = FALSE){
        echo '<pre>';
        print_r($array);
        echo '</pre>';
        if($exit) { 
            exit();
        }
    }
}