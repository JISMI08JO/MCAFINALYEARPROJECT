<?php
namespace App\Modules\UserManagement\Models;
use \CodeIgniter\Model;
class ConfigSettingsModel extends Model{
    private $table_name;

    function __construct(){
        parent::__construct();
        $this->table_name = "ap_config";
    }
    public function ConfigSettingsDetails() {
        $db = \Config\Database::connect(); 
        $builder = $db->table($this->table_name);
        $builder->select("*");
        $result_arr = $builder->get()->getResultArray();
        foreach ($result_arr as $details){
            $config_pass = $details;
        }
        // echo "<pre>";
        // print_r($config_pass);
        // exit();
        return $config_pass;
    }

    public function ChangeConfigDetails($form_values){
        helper('db');
        $column_values = array();
        $column_values['record_per_page'] = $form_values['record_per_page'];
        $column_values['from_mail_name'] = $form_values['from_mail_name'];
        $column_values['from_email'] = $form_values['from_email'];
        $column_values['change_pass_validity'] = $form_values['change_pass_validity'];
        $db = \Config\Database::connect(); 
        $builder = $db->table($this->table_name);
        $builder->select("*");
        $builder->update(update_log($column_values));
        $result=$builder->get()->getResultArray();
       return $result;
         
    }
    public function SetRecordPerPage($user_id, $rec_per_page) {
        helper('db');
        $column_values['rec_per_page'] = $rec_per_page;
        $db = \Config\Database::connect(); 
        $builder = $db->table($this->table_name);
        $builder->select("*");
        $builder->where('user_id', $user_id);
        return $this->db->update($this->table_name, update_log($column_values));
    }
}