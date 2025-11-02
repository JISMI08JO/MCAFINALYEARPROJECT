<?php
namespace App\Modules\UserManagement\Controllers;

use App\Modules\UserManagement\Controllers\BaseController;
use App\Modules\UserManagement\Models\ConfigSettingsModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use App\Modules\UserManagement\Libraries;
use App\Modules\UserManagement\Helpers\page_view_helper;
use Config\App;
use Config\Session;
class ConfigSettings extends BaseController {
    private $common_top_views_conf;
    private $common_bottom_views_conf;
    private $data;
    private $captcha_conf;
    private $logged_in_user = array();
    private $page_reference;
    
    function __construct() 
    {
        // parent::__construct();
        $request = service('request');
        $this->page_reference =$request->uri->getPath();
        $this->logged_in_user = ValidateUser("ConfigSettings");
        $this->common_top_views_conf = array(
                'html'           => TRUE,
                'meta'           => TRUE,
                'jquery'         => TRUE,
                'bootstrap'      => TRUE,
                'font_awesome'   => TRUE,
                'theme'          => TRUE,
                'custom_js'      => TRUE,
                'editor_tinymce' => FALSE,
                'body'           => TRUE,
                'header'         => TRUE,
                'container_start'=> TRUE,
                'breadcrumb'     => True
        );
        $this->common_bottom_views_conf = array(
                'container_end'     => TRUE,
                'footer'            => TRUE,
                'popup'             => TRUE,
                'close_body'        => TRUE,
                'close_html'        => TRUE
        );
        $this->data = array(
                'title'     => "Config Settings - ProjectTrackTFS",
                'metadata'  => array("description" => "Config Settings"),
                'class_name'     =>$request->uri->getPath(),
                'logged_in_user'    => $this->logged_in_user,
                'breadcrumb_links'  => array("Config Settings" => "")
        );
        $this->m_obj= new ConfigSettingsModel();

    }
    public function getIndex($success_message = "")
    {
        helper(['form', 'page_view', 'session', 'db']); 
        $pager = \Config\Services::pager();   
        $session = \Config\Services::session();  
        if(!is_same_page_referer($this->page_reference)){
            $session->set("previous_url", $this->page_reference);
        }
        $data = $this->m_obj->ConfigSettingsDetails();
        $this->data['breadcrumb_links'] = [
            "home" => "ConfigSettings",
            "links" => [
                "Config settings" => ""
            ]
        ];
        $data['success_message'] = $success_message;
        $data['form_title'] = "Config settings Details";
        
        set_common_views($this->common_top_views_conf, $this->data);
        echo view("App\Modules\UserManagement\Views\ConfigSettings\config_settings_details",$data);
        set_common_views($this->common_bottom_views_conf, $this->data);      
    }
    
    public function ConfigSettingsForm($data = array())
    {
        helper(['form', 'page_view', 'session', 'url']); 
        $pager = \Config\Services::pager();   
        $session = \Config\Services::session(); 
        if(!is_same_page_referer($this->page_reference)){
            $session->set("previous_url", $this->page_reference);
        }
        $this->data['breadcrumb_links'] = [
            "home" => "ConfigSettings",
            "links" => [
                "Config settings" => ""
            ]
        ];
        $data = $this->m_obj->ConfigSettingsDetails();
        $data['form_title'] = "Change Config settings";
        set_common_views($this->common_top_views_conf, $this->data);
        echo view("App\Modules\UserManagement\Views\ConfigSettings\config_settings_form",$data);
        set_common_views($this->common_bottom_views_conf, $this->data);      
    }
    
    public function SubmitConfigSettings(){
       helper(['form','url','session']);
       $validation = \Config\Services::validation(); 
        $validation->setRule('record_per_page', 'Record Per Page', 'trim|required|integer');
        $validation->setRule('from_mail_name', 'From Email Name', 'trim|required');
        $validation->setRule('from_email', 'From Email Id', 'trim|required|valid_email');
        $validation->setRule('change_pass_validity', 'Change Password Validity', 'trim|required|integer');

        if ($validation->withRequest($this->request)->run()==FALSE ) {
           
             return $this->ConfigSettingsForm();
        } else {
            $result = $this->m_obj->ChangeConfigDetails($this->request->getPost());
            if($result){
                $this->getIndex("Config Settings changed successfully...!");
            } else {
                $this->ConfigSettingsForm();
            }
        }
    }
    
    
    public function SetRecordPerPage($no_of_rec = "20") {
        $session = \Config\Services::session(); 
        $this->m_obj->SetRecordPerPage($this->logged_in_user['user_id'], $no_of_rec);
        $session->set("rec_per_page", $no_of_rec);
        $session->set("page", "0");
        $resp['redirect'] = 1;
        echo json_encode($resp);
    }
}