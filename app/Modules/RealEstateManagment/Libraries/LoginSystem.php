<?php
namespace App\Modules\RealEstateManagment\Libraries;
use Config\App;
use Config\Session;
use App\Modules\RealEstateManagment\Helpers;
use App\Modules\RealEstateManagment\Models\LoginModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use App\Modules\RealEstateManagment\Libraries\SendViaZepto;

class LoginSystem {
    private $data;
    private $attempt = 0;
    protected $maxHistoryLength = 8;

    function __construct(RequestInterface $request){
    
        $this->model=new LoginModel();
        $this->request = $request;
       
    }
    
   public function getLoggedInDtlsForSession($user_details){

        $session_user_details['user_id'] = $user_details['user_id'];
        $session_user_details['name'] = $user_details['name'];
        $session_user_details['email'] = $user_details['email'];
        $session_user_details['type'] = $user_details['type'];
        return $session_user_details;
      
    }

    public function getRedirecttoSystem($user_dtls) {
        $session = \Config\Services::session();
        helper(["db", "session,","url"]); 
        $this->ValidateUsersIP($user_dtls);
        $logged_in_details = $this->getLoggedInDtlsForSession($user_dtls);
        $login_session_name = config('App')->login_session_name;
        SetSession($login_session_name, $logged_in_details);
        $config_details = GetConfigSettings();
        $rec_per_page = ($user_dtls['rec_per_page'] != "0") ? $user_dtls['rec_per_page'] : $config_details['record_per_page'];
        $session->set('rec_per_page', $rec_per_page);
        $session->remove('attempt');
       
        
    }
    public function resetPassword($email, $newPassword, $confirmPassword)
    {
      helper(['form', 'url', 'session']);
      $validation = \Config\Services::validation();
    
      $validation->setRules([
        'new_password' => 'trim|required|max_length[8]',
        'confirm_password' => 'trim|required|max_length[8]|matches[new_password]',
      ]);
    
      if (!$validation->withRequest($this->request)->run()) {
        return ['validation' => $validation->getErrors()];
      }
    
      $userData = $this->model->UserDetails($email);
      if (!$userData) {
        return ['error_message' => 'Invalid Email!'];
      }

      $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    
      if ($this->checkForDuplicatePassword($userData['hashed_passwords'], $hashedPassword)) {
        return ['error_message' => 'The new password cannot be the same as a recent password.'];
      }
    
      // Update password history with new password
      $userData['hashed_passwords'] = json_decode($userData['hashed_passwords'], true); // Decode existing history
    
      if (is_array($userData['hashed_passwords'])) {
        // Limit password history (modifying existing array)
        $userData['hashed_passwords'] = $this->limitPasswordHistory($userData['hashed_passwords'], $hashedPassword);
      } else {
        // Handle case where history is not valid JSON or empty
        $userData['hashed_passwords'] = [$hashedPassword]; // Set initial history
      }
    
      // Update password and password history
      if ($this->model->UpdatePassword($hashedPassword, $userData['user_id']) &&
          $this->model->updatePasswordHistory($userData['user_id'], $userData['hashed_passwords'])) {
        return ['success' => true]; // Return success for redirection
      } else {
        return ['error_message' => 'Failed to reset password!'];
      }
    }
    private function limitPasswordHistory($hashedPasswords, $newHashedPassword)
    {
        if (count($hashedPasswords) >= $this->maxHistoryLength) {
        array_shift($hashedPasswords); // Remove the oldest password if at max length
        }
        array_unshift($hashedPasswords, $newHashedPassword); // Prepend the new password

        return json_encode($hashedPasswords); // Encode back to JSON before returning
    }

    
    private function checkForDuplicatePassword($hashedPasswords, $newHashedPassword)
    {
      $passwordsArray = json_decode($hashedPasswords, true); // Decode existing history
    
      if (is_array($passwordsArray)) {
        foreach ($passwordsArray as $hashedPasswordInHistory) {
            if (password_verify($newHashedPassword, $hashedPasswordInHistory)) {
                return true; // Duplicate password found
            }
        }
      }
      return false; // No duplicate password found
    }
 
    public function CheckAttempts(array $user_details = [], string $wrong='') {
  ;
        $session = \Config\Services::session();
        helper('session');
        $previous_log_details = $this->model->getPreviousLogDetails($user_details);
        $previous_session_details = $this->model->getPreviousLogDetails($user_details, "session_id");
      
        if((int)$session->get('attempt') > 3 && ($previous_session_details['session_id'] == $session->session_id && $previous_log_details['username'] != $user_details['username'])){
            $attempt = "1";
        } else if(count($previous_log_details) > 0 && ($previous_log_details['session_id'] != $session->session_id || $previous_log_details['username'] != $user_details['username'])){
            $attempt = "1";
        } else {
            $attempt = $session->get('attempt'); // initially the $this->session->userdata('attempt') is empty.
        }
        
        if ($attempt > 2 ) {
            if($previous_log_details['session_id'] != $session->session_id || $previous_log_details['username'] != $user_details['username']){
                //$attempt = 3;
                $this->model->addFailureAttempts($user_details, $attempt, $wrong);
                $this->sendFailedAttemptMail($user_details, $attempt, $wrong);
                //echo json_encode("Your account is locked");
            } else {
                $this->model->updateFailureAttempts($user_details, $attempt, $wrong);
                $this->sendFailedAttemptMail($user_details, $attempt, $wrong);
            }
        }
        $attempt++;
        $session->set('attempt', $attempt);
       
    }

    private function sendFailedAttemptMail($user_details, $attempt, $wrong){        
        helper('db');
        $config_details = GetConfigSettings();
        $fromemail = $config_details['from_email'];
        $fromname = $config_details['from_mail_name'];
        $toemail = "sajujosephv@gmail.com";//$this->model->GetSuperAdminEmail();
        $subject = "Ezycrd Basic Panel Login, Multiple Logins : ".$user_details['username']." on ".date("d-M-Y");
        
        $message = "<strong>Multiple Login Attempts,</strong><br><br>";
        $message .= "<b>Username : </b>".$user_details['username']."<br>";
        $message .= "<b>Date : </b>".date("d-M-Y")."<br>";
        $message .= "<b>No. Of Attempts : </b>".$attempt."<br>";
        $message .= "<b>Incorrect : </b>".$wrong."<br><br>";
        $message .= "Click on below link for login<br>";
        $message .= base_url("login/");
        
        $config['mailtype'] = 'html';
        $email = \Config\Services::email();
        $email->initialize($config); 
        $email->setFrom($fromemail, $fromname);
        $email->setTo($toemail);
        
        $email->setSubject($subject);
        $email->setMessage($message);
        $email->send();
    }
 
    public function ForgotPassword(){
        helper(array('form','url','session'));
        $validation = \Config\Services::validation();
        $validation->setRules(['username'=>'required|max_length[254]']);
        $form_values = $this->request->getPost();
        if (!$validation->run($form_values)) {
            return ['validation' => $validation->getErrors()]; // Return errors
          }
         
          // Find user by username
          $user_dtls = $this->model->UserDetails($form_values['username']);
          if (empty($user_dtls)) {
            return ['error_message' => 'Invalid Username!']; // Return error message
          }
          // Generate OTP, hash it and reset password
          $otp = $this->getGeneratedOTP();
          $pwd_hash = password_hash($otp, PASSWORD_DEFAULT);
          $rowAff = $this->model->ResetPassword($user_dtls['user_id'], $pwd_hash);
      
          if ($rowAff > 0) {
            $this->sendOTPmail($otp, $user_dtls);
            echo"$otp";
            return ['success_msg' => "OTP sent successfully!"]; // Return success message
          } else {
            return ['error_message' => 'Failed to reset password!']; // Return error message
        }
    }
      
    

    public function getGeneratedOTP(){
        $numeric = str_shuffle('0123456789'); // Grab the 4 first alpha characters + the 2 first numeric characters
        $code = substr($numeric, 0, 6); // Shuffle the code to get the alpha and numeric in random positions
        $code = str_shuffle($code);
        return $code;
    }

    private function sendOTPmail($otp,$user_dtls){ 
        $request = service('request'); 
        $user_dtls = $this->model->UserDetails($request->getPost('username'));    
        
    
        
        $subject =$user_dtls['name']." Reset your password!";
        $message = "<strong>Use the following password to log-in</strong> ".$otp."<br>";
        $message .= "After log-in set a new password. This password is valid only for 24hrs.<br><br>";
        $message .= "Click on below link for login<br>";
        $message .= base_url("login/");
        
        // $email=new SendViaZepto();
        // $email->sendEmail($message,$user_dtls,$subject);
        
    
    }

    
    public function ValidateUsersIP($user_dtls) {
        helper('user_validation');
        $users_valid_ip = $this->model->GetUsersIpAddress($user_dtls['user_id']);
        $system_ip = filter_input(INPUT_SERVER, 'REMOTE_ADDR');
        if(count($users_valid_ip) > 0 && !in_array($system_ip, $users_valid_ip)){
            $err_message = "You don't have permission to access the system, Kindly contact with Admin.";
            print($err_message);
          return LogoutUser();
        }
    }
  
}
?>