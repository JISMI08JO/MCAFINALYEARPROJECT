<?php

namespace App\Modules\StandardManagement\Models;
use App\Modules\StandardManagement\Libraries\QueryEncrypt;
use \CodeIgniter\Model;
use App\Modules\StandardManagement\Libraries;

class About_Us_Model extends Model
{
    // protected $table = 'tblReventC';
    //  protected $primaryKey = 'fldiEvent';
    function __construct()
    {
        parent::__construct();
        $this->table_name = "standard_about_details";

        $this->db = \Config\Database::connect();

    }

    // public function addLayout1($data)
    // {
    //     // array_print($data,true);
    //     $builder = $this->db->table($this->table_name);
    //     $builder->insert($data);
    //     if ($this->db->affectedRows() > 0) {
    //         return true;
    //     } else {
    //         return false;
    //     }
    // }

public function addLayout1($data)
{
    // Convert arrays to strings
    if (isset($data['title']) && is_array($data['title'])) {
        $data['title'] = implode(',', $data['title']); // Convert to comma-separated string
    }

    if (isset($data['description']) && is_array($data['description'])) {
        $data['description'] = implode(',', $data['description']); // Convert to comma-separated string
    }

    if (isset($data['image']) && is_array($data['image'])) {
        $data['image'] = json_encode($data['image']); // Convert to JSON string
    }

    // Insert into database
    $builder = $this->db->table($this->table_name);
    $builder->insert($data);

    // Check affected rows
    if ($this->db->affectedRows() > 0) {
        return true;
    } else {
        return false;
    }
}

    public function updateLayout1($form_values)
{
    // Convert empty values to NULL
    foreach ($form_values as $key => $value) {
        if ($value === '') {
            $form_values[$key] = null;
        }
    }

    // Perform the update query
    $this->db->table($this->table_name)
        ->where('About_Id', $form_values['About_Id'])
        ->update($form_values);

    return true;
}

public function addLayout5($data)
{
    $builder = $this->db->table($this->table_name);
    for ($i = 0; $i < count($data['title']); $i++) {
        $insertData = [
            'layout_name' => $data['layout_name'],
            'id' => $data['id'], 
        ];

        if (!empty($data['title'][$i])) {
            $insertData['title'] = $data['title'][$i];
        }

        if (!empty($data['description'][$i])) {
            $insertData['description'] = $data['description'][$i];
        }

        if (!empty($data['image'][$i])) {
            $insertData['image'] = $data['image'][$i];
        }

        if (count($insertData) > 2) { // 2 because 'layout_name' and 'id' are always present
            $builder->insert($insertData);
        }
    }
    if ($this->db->affectedRows() > 0) {
        return true;
    } else {
        return false;
    }
}



    public function getDetails($id)
    {
        $tableName = $this->table_name;
        $condition = ['id' => $id];
        $query = $this->db->table($tableName)->where($condition)->get();
        $result = $query->getRowArray();
        return $result ? $result : array(); 
    }
    public function getAboutDetails($id)
    {
        $tableName = $this->table_name;
        $condition = ['id' => $id];
        $query = $this->db->table($tableName)->where($condition)->get();
        $result = $query->getResultArray();
        return $result ? $result : array(); 
    }

    

}