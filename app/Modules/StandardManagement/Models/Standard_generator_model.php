<?php

namespace App\Modules\StandardManagement\Models;
use App\Modules\StandardManagement\Libraries\QueryEncrypt;
use \CodeIgniter\Model;
use App\Modules\StandardManagement\Libraries;

class Standard_generator_model extends Model
{
    // protected $table = 'tblReventC';
    //  protected $primaryKey = 'fldiEvent';
    function __construct()
    {
        parent::__construct();
        $this->table_name = "standard_cd_form";
        $this->table = "standard_about_details";
        $this->table_product = "standard_product_services";
        // $this->table_socialmedia = "socialmedia_link";

        $db = \Config\Database::connect();

    }


    public function getStandardlist($limit, $offset, $search_term = '', $sort_by = 'name', $sort_order = 'ASC')
    {
        $userDetails = [];
        $queryEncrypt = new QueryEncrypt();
        $db = db_connect();
        $builder = $db->table($this->table_name);

        // Add search condition
        if (!empty($search_term)) {
            $builder->like('name', $search_term, 'both');
        }

        // Add sorting condition
        $sort_order = (strtoupper($sort_order) === 'ASC' || strtoupper($sort_order) === 'DESC') ? $sort_order : 'ASC';
        $builder->orderBy($sort_by, $sort_order);
        $builder->limit($limit, $offset);
        $results = $builder->get()->getResultArray();

        // Process the results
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


    public function generatorDetails($id = "")
    {
        $record = [];

        if (!empty($id)) {
            $builder = $this->db->table('standard_cd_form');
            $builder->select('
                standard_cd_form.*, 
                standard_about_details.title, 
                standard_about_details.description,
                standard_about_details.vision_descp,
                standard_about_details.mission_descp
            ');
            // $builder->join('socialmedia_link', 'socialmedia_link.id = standard_cd_form.id', 'left');
            $builder->join('standard_about_details', 'standard_about_details.id = standard_cd_form.id', 'left');
            $builder->where('standard_cd_form.id', $id);
            $mainRecord = $builder->get()->getRowArray();

        }
        return $mainRecord;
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
     public function getAboutDetails($id){
        $record = [];

        if (!empty($id)) {
            $builder = $this->db->table('standard_about_details');
            $builder->select('*');
            $builder->where('id', $id);
            $mainRecord = $builder->get()->getResultArray();
        }
        return $mainRecord;
    }

    public function getProductDetails($id){
        $record = [];
        if (!empty($id)) {
            $builder = $this->db->table('standard_product_services');
            $builder->select('*');
            $builder->where('id', $id);
            $mainRecord = $builder->get()->getResultArray();
        }
        return $mainRecord;
    }

    public function getFileName($id){
        $record = [];

        if (!empty($id)) {
            $builder = $this->db->table('standard_cd_form');
            $builder->select('delete_path');
            $builder->where('id', $id);
            $record = $builder->get()->getRowArray();
        }
        return $record;
    }
    
    public function getdownloadFileName($id){
        $record = [];

        if (!empty($id)) {
            $builder = $this->db->table('standard_cd_form');
            $builder->select('download_path');
            $builder->where('id', $id);
            $record = $builder->get()->getRowArray();
        }
        return $record;
    }
}