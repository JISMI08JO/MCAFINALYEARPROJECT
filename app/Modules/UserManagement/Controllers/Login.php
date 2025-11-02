<?php
namespace App\Modules\UserManagement\Controllers;

use Config\App;
use Config\Session;
use CodeIgniter\Controller;
use App\Modules\UserManagement\Models\LoginModel;
use App\Modules\UserManagement\Helpers;
use App\Modules\UserManagement\Libraries\LoginSystem;
use App\Modules\UserManagement\Libraries\SendViaZepto;
use App\Modules\UserManagement\Libraries\Recaptcha;
use App\Modules\UserManagement\Libraries\QueryEncrypt;

class Login extends Controller {
    private $common_top_views_conf;
    private $common_bottom_views_conf;
    private $data;
    private $attempt = 0;
    protected $recaptcha;

    function __construct() 
    {
        // $charset = config(App::class)->charset;
        $this->common_top_views_conf = array(
                'html'          => TRUE,
                'meta'          => TRUE,
                'jquery'        => TRUE,
                'bootstrap'     => TRUE,
                'font_awesome'  => TRUE, 
                'theme'         => TRUE,
                'custom_js'     => TRUE,
                'editor_tinymce' => FALSE,
                'body'          => TRUE,
                'header'        => FALSE,
                'container_start'=> TRUE,
                'breadcrumb'    => FALSE
        );
        $this->common_bottom_views_conf = array(
                'container_end'     => TRUE,
                'footer'            => TRUE,
                'popup'             => FALSE,
                'close_body'        => TRUE,
                'close_html'        => TRUE
        );
        $this->data = array(
                'nav_req'   => FALSE,
                'title'     => "Login - Project Control Panel",
                'metadata'  => array("description" => "Login into the system"),
                // 'charset' => $charset
        );
        $this->model= new  LoginModel();
        $this->recaptcha = new Recaptcha();
    }

    public function index($data = array())
    {
        $request    = \Config\Services::request();
        $login = new \App\Modules\UserManagement\Libraries\LoginSystem($request);
        $session = \Config\Services::session();
        helper(['form', 'url', 'page_view', 'session']);
        if ($session->get('attempt') == "") {
            $session->set('attempt', "1");
        }
        $login_session_name = config(App::class)->login_session_name;
        $logged_in_session_details = GetSession($login_session_name); 
      
     
        if (count($logged_in_session_details) > 0) {
          
            $user_dtls = $this->model->UserDetails($logged_in_session_details['email']);
            $logged_in_db_details = $login->getLoggedInDtlsForSession($user_dtls);
            if ($logged_in_session_details === $logged_in_db_details) {
            } else {
                LogoutUser(TRUE);
            }
        }
    //    echo"<pre>"; print_r($this->data);exit;
        set_common_views($this->common_top_views_conf, $this->data);
        echo view("App\Modules\UserManagement\Views\Login\login_form");
        set_common_views($this->common_bottom_views_conf, $this->data);
    }

    public function postLoginToSystem() { 
            // echo "Testing..."; exit;
            helper(['session','form','url','db','user_validation']);
            $request = service('request');
            $login=new LoginSystem($request);
            $validation = \Config\Services::validation();
            $session = \Config\Services::session();

            // Removed reCAPTCHA validation
            $validation->setRules([
                'username' => 'trim|required',
                'password' => 'trim|required',
            ]);
            $form_values = [
                'username' => $this->request->getPost('username'),
                'password' => $this->request->getPost('password')  
            ];

            if(!$this->validate($validation->getRules())) {
                return $this->index(['validation' => $validation->getErrors()]);
            } 
           $user_dtls = $this->model->UserDetails($form_values['username']);
           
           if(!empty($user_dtls)){
            // Get configuration settings with default values
            $config = GetConfigSettings();
            $password_validity_days = isset($config['change_pass_validity']) ? (int)$config['change_pass_validity'] : 90;

            // Check password expiry
            $password_expired = false;
            if (in_array($user_dtls['type'], ["TF_USER", "TF_ADMIN", "SUPER_ADMIN"])) {
                if ($user_dtls['reset_at'] === null) {
                    $password_expired = true;
                } else {
                    $last_reset = strtotime($user_dtls['reset_at']);
                    $password_expired = (time() - $last_reset) > (86400 * $password_validity_days);
                }
            }

            $loginStatus = match (true) {
               !password_verify($form_values['password'],$user_dtls['password']) => 'invalid_password',
               $user_dtls['record_status'] !== "Active" => 'inactive_account',
               $user_dtls['is_reset']==1  => 'is_reset',
               $user_dtls['is_reset'] && (time() - strtotime($user_dtls['reset_at'])) > 86400 => 'invalid_otp',
               $password_expired => 'password_expired',
               default => 'success', // Successful login
            };

            switch ($loginStatus) {
            case 'invalid_password': //  verify password
                $form_values['error_message'] = 'Invalid Password!';
                $login->CheckAttempts($form_values, "PW"); // PW - Password
                $session->setFlashdata('error_message','Password  or otp entered is Incorrect');
                return $this->index($form_values);
                break;

            case 'inactive_account': // check if user account is inactive
                $session->setFlashdata('error_message','Your account is not activated, Kindly Project with the system administrator');
                return $this->index($form_values);
                break;

            case 'is_reset':// if reset=1
               
                $login->ValidateUsersIP($user_dtls);
                $reset_at_time = strtotime($user_dtls['reset_at']);
                $diff = time() - $reset_at_time;
                if($diff > 86400) {
                    $session->setFlashdata('error_message','Your OTP is not valid. Please request for a new otp.');
                    $this->getForgotPasswordForm($form_values);
                }else {
                    $this->getResetPwd($user_dtls, "FP");// FP for reset password, if forgot the password
                }
                break;

            case 'password_expired':// if validity of password gets expired
                $session->setFlashdata('error_message','Your Password has expired, renew it!');
                $this->getResetPwd($user_dtls, "CP"); // CP for change password to new
                break;

            default:
                $this->viewOtpForm($user_dtls['user_id']);
                $this->sendOTP($user_dtls);
                break;
            }  
        }else{ // username invalid
            $form_values['error_message'] = 'Invalid Username!';
            $login->CheckAttempts($form_values, "UN"); // UN - Username
            $session->setFlashdata('error_message','Invalid Username');
            return $this->index($form_values);
               
        }
    }
       
    public function getForgotPasswordForm($data = array()) {
        helper(['form', 'url']); // Correctly formatted array
        $data["form_title"] = "Forgot Password";
        set_common_views($this->common_top_views_conf, $this->data);
        echo view('App\Modules\UserManagement\Views\Login\forgot_password_form', $data);
        set_common_views($this->common_bottom_views_conf, $this->data); 
    }
    
    public function postForgotPwd(){
        $request = service('request');
        $session = \Config\Services::session();
        $login=new LoginSystem($request);
        $response = $login->ForgotPassword();

        if (isset($response['validation'])) {
        // Set validation errors in flashdata
        $session->setFlashdata('validation_errors', $response['validation']);
         $this->ForgotPasswordForm(); // Redirect back to form
        }    

        if (isset($response['error_message'])) {
        // Set error message in flashdata
        $session->setFlashdata('error_message', $response['error_message']);
         $this->ForgotPasswordForm(); // Redirect back to form with error
        } 

        // Success case - set success message and redirect (logic based on your needs)
        $session->setFlashdata('success_msg', $response['success_msg']);
          $this->index(); // Redirect to login page (or display success message)
        
    }
    public function getResetPwd($data = array(), $type = "FP") {
        helper(array('form', 'url', 'page_view'));
        $data["form_title"] = ($type == "CP") ? "Please change your old password to new one." : "Reset Password";
        set_common_views($this->common_top_views_conf, $this->data);
        // Corrected view path
        echo view('App\Modules\UserManagement\Views\Login\reset_pwd', $data);
    
        set_common_views($this->common_bottom_views_conf, $this->data);  
    }
  
    public function postResetUserPwd()
    {
      $request = service('request');
      $session = \Config\Services::session();
    
      $form_values = [
        'email' => $this->request->getPost('email'),
        'new_password' => $this->request->getPost('new_password'),
        'confirm_password' => $this->request->getPost('confirm_password'),
      ];
    
      $login=new LoginSystem($request);
      $response = $login->resetPassword($form_values['email'], $form_values['new_password'], $form_values['confirm_password']);
    
      if (isset($response['validation'])) {
        // Set validation errors in flashdata
        $session->setFlashdata('validation_errors', $response['validation']);
        return $this->getResetPwd($form_values); // Redirect back to form
      } else if (isset($response['error_message'])) {
        // Set error message in flashdata
        $session->setFlashdata('error_message', $response['error_message']);
        return $this->getResetPwd($form_values); // Redirect back to form with error
      } else {
        // Success case
        $session->setFlashdata('success_msg', 'Password reset successfully!');
        return $this->index($form_values); // Redirect to login page (or display success message)
      }
    }
    
    public function Logout($redirect = TRUE)
    {  
       helper('user_validation');
       return LogoutUser();
    }
    
    public function viewOtpForm($userid){
        $this->query_encrypt = new \App\Modules\UserManagement\Libraries\QueryEncrypt(); 
        $user_id = $this->query_encrypt->encryptQuery($userid);
        $data = array('user_id'=>$user_id);
        set_common_views($this->common_top_views_conf, $this->data);
        echo view("App\Modules\UserManagement\Views\Login\otp_form",$data);
        set_common_views($this->common_bottom_views_conf, $this->data);
    }

    public function regenerateOTP($user_id){
        $this->query_encrypt = new \App\Modules\UserManagement\Libraries\QueryEncrypt(); 
        $userid = $this->query_encrypt->decryptQuery($user_id); 
        $otp = $this->generateOTP();
        echo "Your OTP is: " . $otp;
        $currentDateTime = date("Y-m-d H:i:s");//Get Insert Date And time
        $formValues["otp"] = $otp;
        $formValues["otp_date_time"] = $currentDateTime;
        $formValues['user_id'] =  $userid;
        $formTblMapping["otp"] = array("otp");
        $formTblMapping["otp_date_time"] = array("otp_date_time");
        $rowAffected=$this->model->updateValues($formValues,$formTblMapping);
        $this->viewOtpForm($userid);
    }
    public function sendOTP($user_dtls){

        $otp = $this->generateOTP();
        echo "Your OTP is: " . $otp;
        $currentDateTime = date("Y-m-d H:i:s");//Get Insert Date And time
        $formValues["otp"] = $otp;
        $formValues["otp_date_time"] = $currentDateTime;
        $formValues['user_id'] =  $user_dtls['user_id'];
        $formTblMapping["otp"] = array("otp");
        $formTblMapping["otp_date_time"] = array("otp_date_time");
        $rowAffected=$this->model->updateValues($formValues,$formTblMapping);

    }
    public function generateOTP($length = 6) {
        $otp = '';
        for ($i = 0; $i < $length; $i++) {
            $otp .= mt_rand(0, 9);
        }
        return $otp;
    }
    public function manageOTP(){
        helper(['session','form','url','db','user_validation']);
        $request = service('request');
        $login = new LoginSystem($request);
        $validation = \Config\Services::validation();
        $session = \Config\Services::session();
    
        $recaptchaToken = $this->request->getPost('recaptcha_token');
        $recaptchaData = $this->recaptcha->handleResponse($recaptchaToken);
        $validation->setRules([
            'otp' => 'trim|required',
        ]);
        $form_values = [
            'user_id' => $this->request->getPost('user_id'), 
            'otp' => $this->request->getPost('otp'), 
        ];
    
        if (!$this->validate($validation->getRules())) {
            return $this->viewOtpForm($form_values['user_id']);
        } else {
            return $this->verifyOTP($form_values);
        }
    }
    
    public function verifyOTP($form_values)
    {
        
        helper(['session','form','url','db','user_validation']);
        $request = service('request');
        $login = new LoginSystem($request);
        $form_otp  = $form_values['otp'];
        $otp_details = $this->model->verify_otp($form_values);
        $user_dtls = $this->model->UserDetails($otp_details['email']);
        $db_otp = $otp_details['otp'];
        if ($form_otp == $db_otp) {
            echo "<script> alert('OTP Match');</script>";
            $login->getRedirecttoSystem($user_dtls);
            return redirect()->to('Dashboard');  // Ensure the redirect is returned properly
        } else {    
            echo "<script> alert('OTP Doesn\'t Match');</script>";
            $this->query_encrypt = new \App\Modules\UserManagement\Libraries\QueryEncrypt();
            
            $userid=$form_values['user_id']; 
            return redirect()->to('Login/viewOtpForm/'.$userid); 
            // $this->viewOtpForm($form_values['user_id']);
        }
    
    }
    
}