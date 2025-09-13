<?php

namespace App\Modules\StandardManagement\Models;
use App\Modules\StandardManagement\Libraries\QueryEncrypt;
use \CodeIgniter\Model;
use App\Modules\StandardManagement\Libraries;

class PS_model extends Model
{
    function __construct()
    {
        parent::__construct();
        $this->table_name = "standard_cd_form";
        $this->table = "standard_about_details";
        $this->table_product = "standard_product_services";
        $db = \Config\Database::connect();
    }

    public function save_layout1($data)
    {
        $builder = $this->db->table($this->table_product);
        for ($i = 0; $i < count($data['title']); $i++) {
            $insertData = [
                'layout_no' => $data['layout_no'],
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


    public function save_layout2($data)
    {
        $builder = $this->db->table($this->table_product);
        for ($i = 0; $i < count($data['title']); $i++) {
            $insertData = [
                'layout_no' => $data['layout_no'],
                'title' => $data['title'][$i],
                'description' => $data['description'][$i],
                'id' => $data['id'],
            ];
            $builder->insert($insertData);
        }
        if ($this->db->affectedRows() > 0) {
            return true;
        } else {
            return false;
        }
    }

    

    public function save_layout3($data)
    {
        $builder = $this->db->table($this->table_product);
        for ($i = 0; $i < count($data['description']); $i++) {
            $insertData = [
                'layout_no' => $data['layout_no'],
                'id' => $data['id'], 
            ];

    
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
    public function save_layout4($data)
    {
        $builder = $this->db->table($this->table_product);
        for ($i = 0; $i < count($data['title']); $i++) {
            $insertData = [
                'layout_no' => $data['layout_no'],
                'title' => $data['title'][$i],
                'features' => $data['features'][$i],
                'id' => $data['id'],
            ];
            $builder->insert($insertData);
        }
        if ($this->db->affectedRows() > 0) {
            return true;
        } else {
            return false;
        }
    }


    public function save_layout5($data)
    {
        $builder = $this->db->table($this->table_product);
        for ($i = 0; $i < count($data['features']); $i++) {
            $insertData = [
                'layout_no' => $data['layout_no'],
                'id' => $data['id'], 
            ];

    
            if (!empty($data['features'][$i])) {
                $insertData['features'] = $data['features'][$i];
            }
    
            if (!empty($data['icon'][$i])) {
                $insertData['icon'] = $data['icon'][$i];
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


    public function save_layout7($data)
    {
        $builder = $this->db->table($this->table_product);
        for ($i = 0; $i < count($data['features']); $i++) {
            $insertData = [
                'layout_no' => $data['layout_no'],
                'features' => $data['features'][$i],
                'id' => $data['id'],
            ];
            $builder->insert($insertData);
        }
        if ($this->db->affectedRows() > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function getStandardlist($limit, $offset, $search_term = '', $sort_by = 'name', $sort_order = 'ASC')
    {
        $userDetails = [];
        $queryEncrypt = new QueryEncrypt();
        $db = db_connect();
        $builder = $db->table($this->table_name);
        if (!empty($search_term)) {
            $builder->like('name', $search_term, 'both');
        }
        $sort_order = (strtoupper($sort_order) === 'ASC' || strtoupper($sort_order) === 'DESC') ? $sort_order : 'ASC';
        $builder->orderBy($sort_by, $sort_order);
        $builder->limit($limit, $offset);
        $results = $builder->get()->getResultArray();
        if (!empty($results)) {
            foreach ($results as $result) {
                $userDetails[] = [
                    'id' => $result["id"],
                    'name' => $result["name"],
                    'email' => $result["email"],
                    'phone' => $result["phone"],
                    'org_name' => $result["org_name"],
                    'address' => $result["address"],
                    'designation' => $result["designation"],
                    'product_type' => $result["product_type"],
                    'website' => $result["website"]
                ];
            }
        }
        return $userDetails;
    }
    public function getProductDetails($id)
    {
        $db = db_connect();
        $builder = $db->table($this->table_product);
        $builder->where('id', $id);
        $result = $builder->get()->getRowArray();

        return $result ? $result : array();
    }

    public function getProductDetailsById($id)
    {
        $db = db_connect();
        $builder = $db->table($this->table_product);
        $builder->where('id', $id);
        $result = $builder->get()->getResultArray();

        return $result ? $result : array();
    }
    

    public function GetCountFromTable($table_name, $id, $name_column, $search_term = '')
    {
        $sql = "SELECT COUNT(DISTINCT r.$id) AS total 
            FROM $table_name r 
            WHERE r.$name_column COLLATE utf8mb4_general_ci LIKE ?";
        $query = $this->db->query($sql, ['%' . $search_term . '%']);
        $result = $query->getRowArray();
        return $result['total'];
    }

}
