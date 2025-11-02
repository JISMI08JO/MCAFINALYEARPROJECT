<?php

namespace App\Modules\UserManagement\Models;

use CodeIgniter\Model;

class Change_password_model extends Model
{
    private $table_name = "ap_user"; // Define table name

    public function check_old_password_correct($user_id, $old_pass)
    {
        $builder = $this->db->table($this->table_name); // Get the database table
        $result = $builder->where('user_id', $user_id)->get()->getResultArray();
        
        foreach ($result as $details) {
            $user_pass = $details['password'];
        }
        
        if (isset($user_pass) && password_verify($old_pass, $user_pass)) {
            return TRUE;
        } 
        return FALSE;
    }

    public function updatePassword($pwd_hash, $user_id)
    {
        $column_values['password'] = $pwd_hash;
        $builder = $this->db->table($this->table_name);
        $builder->where('user_id', $user_id);
        return $builder->update($column_values);
    }

    public function set_rec_per_page_user($user_id, $rec_per_page)
    {
        $column_values['rec_per_page'] = $rec_per_page;
        $builder = $this->db->table($this->table_name);
        $builder->where('user_id', $user_id);
        return $builder->update($column_values);
    }
    public function updatetest(){
echo"test";exit();
    }
}
?>
