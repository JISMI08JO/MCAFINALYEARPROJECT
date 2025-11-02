<?php

namespace App\Modules\UserManagement\Controllers;
use CodeIgniter\Controller;
use App\Modules\UserManagement\Models\Change_password_model;
use Config\App;
use Config\Session;
use App\Modules\UserManagement\Helpers;
use App\Modules\UserManagement\Libraries;

class Change_password extends BaseController
{
    private $common_top_views_conf;
    private $common_bottom_views_conf;
    private $data;
    private $captchaConf;
    private $loggedInUser = [];
    private $pageReference;
    
    public function __construct() 
    {
        helper('user_validation','url', 'form');
        $request = service('request');
        $this->pageReference = $request->uri->getPath();
        $this->loggedInUser = ValidateUser("Change_password");
        $this->common_top_views_conf = [
            'html'           => true,
            'meta'           => true,
            'jquery'         => true,
            'bootstrap'      => true,
            'font_awesome'   => true,
            'theme'          => true,
            'custom_js'      => true,
            'editor_tinymce' => false,
            'body'           => true,
            'header'         => true,
            'container_start'=> true,
            'breadcrumb'     => false
        ];
        $this->common_bottom_views_conf = [
            'container_end'     => true,
            'footer'            => true,
            'popup'             => true,
            'close_body'        => true,
            'close_html'        => true
        ];
        $this->data = [
            'title'             => "Change Password - ProjectTrackTFS",
            'metadata'          => ["description" => "Change Password"],
            'class_name'        => $request->uri->getPath(),
            'logged_in_user'    => $this->loggedInUser,
            'breadcrumb_links'  => ["Change Password" => "", $this->loggedInUser['name'] => ""]
        ];
        $this->model = new Change_password_model();
    }

    public function getIndex($data = [])
    {
        $pagination = \Config\Services::pager(); 
        $session = \Config\Services::session();
        if (!is_same_page_referer($this->pageReference)) {
            $session->set("previous_url", $this->pageReference);
        }
        helper(['form', 'url', 'page_view']);
        $data['form_title'] = "Change password";
        set_common_views($this->common_top_views_conf, $this->data);
        echo view("App\Modules\UserManagement\Views\Change_password\change_password_form", $data);
        set_common_views($this->common_bottom_views_conf, $this->data);      
    }
   public function reset_user_pwd()
{
    helper(array('form','url','session'));
        $validation = \Config\Services::validation();
        $validation->setRule('old_password', 'Old password', 'required');
        $validation->setRule('new_password', 'New Password', 'trim|required|min_length[8]|max_length[16]');
        $validation->setRule('confirm_password', 'Confirm password', 'trim|required|matches[new_password]');
    // Running validation
    if (!$validation->withRequest($this->request)->run()) {
        // Collect validation errors and redirect back with input
        session()->setFlashdata('errors', $validation->getErrors());
        return redirect()->to(site_url('Change_password'))->withInput();
    } else { 
        $this->model = new Change_password_model(); // Ensure this model is loaded correctly
        
        $pwdHash = password_hash($this->request->getPost('new_password'), PASSWORD_DEFAULT);
        $user_id = $this->loggedInUser['user_id'];
        // Update password and check the result
        if ($this->model->updatePassword($pwdHash, $user_id)) {
            return redirect()->to(site_url('change_password'))->with('success_message', 'Password changed successfully');
        } else {
            // Handle the failure case appropriately
            return redirect()->to(site_url('change_password'))->with('error_message', 'Failed to change password');
        }
    }
}

    
    public function oldPassValidation(string $oldPass): bool
    {
        $model = new Change_password_model(); // Assuming you have loaded this model somewhere
        if (!$model->checkOldPasswordCorrect($this->loggedInUser['user_id'], $oldPass)) {
            $this->validator->setError('old_pass_validation', 'Enter correct old password');
            return false;
        }
        return true;
    }

    public function set_record_per_page($noOfRec = "20")
    {
        $model = new Change_password_model(); 
        $session = session();
        $model->set_rec_per_page_user($this->loggedInUser['user_id'], $noOfRec);
        $session->set("rec_per_page", $noOfRec);
        $session->set("page", "0");
        $resp['redirect'] = 1;
        echo $this->response->setJSON($resp);
    }
}