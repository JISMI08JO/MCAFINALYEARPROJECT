<?php

namespace App\Modules\UserManagement\Models;
use App\Modules\UserManagement\Libraries\QueryEncrypt;
use \CodeIgniter\Model;
use MyLibrary\MA_Form_validation;
class LoginModel  extends Model{

    function __construct(){
        parent::__construct();  
         $this->table_name = "ap_user";
         $this->table_name2 = "ap_login_attempt_log";
         $this->table_name3 = "ap_user_valid_ip";
    }


    public function UserDetails($username)
    {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table_name);
        $builder->select("user_id, name, email, password,hashed_passwords, type, designation, record_status, is_reset, reset_at, rec_per_page");
        $builder->where('email', $username);
        $query=$builder->get();
     
        if ($query->getNumRows() == 1) {
            return $query->getRowArray();
        } else {
            return false;
        }
    }


    public function GetUsersIpAddress($user_id) {
        $db = \Config\Database::connect();
        $users_ip = [];
        $builder = $db->table($this->table_name3); 
        $builder->select("user_valid_ip_id, user_id, valid_ip_address");
        $builder->where("user_id", $user_id);
        $query = $builder->get();
        $result = $query->getResultArray();
        foreach ($result as $valid_ip_details) {
            $encryption = \Config\Services::encryption();
            $users_ip[] = $encryption->decrypt($valid_ip_details["valid_ip_address"]);
        }
        return $users_ip;
    }
 
    
  public function updatePasswordHistory($userId, $hashedPasswords)
  {
    $db = \Config\Database::connect();
    $builder = $db->table($this->table_name);
    $builder->where('user_id', $userId);
    // Update hashed_passwords using builder query
    $builder->update(['hashed_passwords' => json_encode($hashedPasswords)]);
    $rowsAffected = $this->db->affectedRows();
    return $rowsAffected  > 0; // Check if update affected any rows
  }

    public function UpdatePassword($pwd_hash, $user_id) {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table_name);
        helper('date'); // Load the date helper
        $column_values = [
            'password' => $pwd_hash,
            'is_reset' => 0,
            'reset_at' => date('Y-m-d H:i:s'),
        ];
        // $builder->select('*');
        $builder->where('user_id', $user_id);
        $builder->set($column_values);
        return $builder->update();
         
    }
    
    
    public function ResetPassword($user_id, $pwd_hash) {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table_name);
        helper('date'); // Load the date helper
        $column_values = [
            'password' => $pwd_hash,
            'is_reset' => 1,
            'reset_at' => date('Y-m-d H:i:s'),
        ];
        $builder->where('user_id', $user_id);
        $query=$builder->set($column_values)->update();
        return $query;
    }
    
    public function getPreviousLogDetails($userDetails, $byColumn = "")
{
    $session = \Config\Services::session();
    helper("session");
    $db = \Config\Database::connect();
    $builder = $db->table($this->table_name2);
    $builder->select("login_attempt_log_id, username, attempts, session_id, details, created_at, last_modified_at");
    if ($byColumn == "username" && isset($userDetails['username'])) {
        $builder->where('username', $userDetails['username']);
    } elseif ($byColumn == "session_id" && $session->has('session_id')) {
        $builder->where('session_id', $session->get('session_id'));
    }
    $builder->limit(1);
    $builder->orderBy('login_attempt_log_id', 'DESC');
    $query = $builder->get();
    if ($query->getNumRows() == 1) {
        return $query->getRowArray(0);
    }
    return $query->getResultArray();
}




    public function addFailureAttempts($user_details, $attempt = 3, $wrong = "") {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table_name2);
        helper('date'); 
        $data = [
            'username' => $user_details['username'],
            'attempts' => $attempt,
            'session_id' => session()->getId(),
            'ip_address' => $_SERVER["REMOTE_ADDR"],
            'details' => json_encode($_SERVER),
            'created_at' => date('Y-m-d H:i:s'),
            'last_modified_at' => date('Y-m-d H:i:s'),
            'incorrect_data' => $wrong,
        ];
        return $builder->insert($data);
    }
    
    
    public function updateFailureAttempts($user_details, $attempt, $wrong = "") {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table_name2);
        helper('date'); 
        $data = [
        
            'attempts' => $attempt,
            'last_modified_at' => date('Y-m-d H:i:s'),
            'incorrect_data' => $wrong,
            'username' => $user_details['username'],
            'session_id' => session()->getId(),
        ];
        return $builder->update($data);
    }
    
    public function GetSuperAdminEmail() {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table_name);
        helper('date'); 
        $details = [];
       
        $builder->select("email");
        $builder->where("type", "SUPER_ADMIN");
        $builder->where("record_status", "Active");
        $result = $builder->get()->getResultArray();
        foreach ($result as $uDetails) {
            $details[] = $uDetails['email'];
        }
    
        return $details;
    }

    public function updateValues($formValues, $formTblMapping)
    {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table_name);
        $builder->where('user_id', $formValues['user_id']);
        $currentDateTime = date("Y-m-d h:i:s"); 
        $builder->update([
            'otp' => $formValues["otp"],
            'otp_date_time' => $currentDateTime
        ]);
        $rowsAffected = $db->affectedRows();
        return $rowsAffected > 0;
    }
    public function verify_otp($form_values) {
        $db = \Config\Database::connect();
        $this->query_encrypt = new \App\Modules\UserManagement\Libraries\QueryEncrypt();
        $user_id = $form_values['user_id'];
        $dec_id = $this->query_encrypt->decryptQuery($user_id); // Assuming you meant to decrypt
        $builder = $db->table($this->table_name);
        helper('date');
        $details = [];
        
        $builder->select(["email","otp","name"]); // Correct way to select multiple columns
        $builder->where("user_id", $dec_id);
        $result = $builder->get()->getResultArray();
    
        if ($result) { // Check if the result is not empty
            foreach ($result as $uDetails) {
                $details['email'] = $uDetails['email'];
                $details['otp'] = $uDetails['otp'];
                $details['name'] = $uDetails['name'];
            }
        }
        
        // echo"<pre>";print_r($details);exit();
        return $details;
    }
    
}

    
