<?php

namespace App\Modules\RealEstateManagment\Models;
use App\Modules\RealEstateManagment\Libraries\QueryEncrypt;
use \CodeIgniter\Model;
use App\Modules\RealEstateManagment\Libraries;

class Ongoing_project_model extends Model
{
    // protected $table = 'tblReventC';
    //  protected $primaryKey = 'fldiEvent';
    function __construct()
    {
        parent::__construct();
        $this->table_project = "projects";

        $db = \Config\Database::connect();

    }

    public function getOngoinglist($id, $limit, $offset, $sort_order = 'ASC')
    {
        // echo$id.",". $limit.",".$offset;exit();

        $userDetails = [];
        $db = db_connect();
        $builder = $db->table($this->table_project);

        // Ensure sort_order is valid
        $sort_order = (strtoupper($sort_order) === 'ASC' || strtoupper($sort_order) === 'DESC') ? $sort_order : 'ASC';

        // Add where condition for the ID
        $builder->where('id', $id);

        $builder->limit($limit, $offset);

        // Execute the query and fetch results
        $results = $builder->get()->getResultArray();
        return $results;
    }
    public function GetCountFromTable($table_project, $id_column)
    {
        // Construct the query to count distinct entries based on $id_column
        $sql = "SELECT COUNT(DISTINCT r.$id_column) AS total FROM $table_project r";

        // Execute the query
        $query = $this->db->query($sql);

        // Fetch the result
        $result = $query->getRowArray();

        // Return the total count or 0 if the result is null
        return $result['total'] ?? 0;
    }


    public function getOngoingdetails($pro_id)
    {
        // array_print($id,true);
        $userDetails = [];

        $db = db_connect(); // Getting the database connection instance
        $builder = $db->table($this->table_project);

        $builder->where('pro_id', $pro_id); // Use the $id directly
        $result = $builder->get()->getRowArray();

        if (!empty($result)) {
            $userDetails['pro_id'] = $result["pro_id"]; // Directly assign the ID
            $userDetails['id'] = $result["id"];
            $userDetails['pro_details_link'] = $result["pro_details_link"];
            $userDetails['pro_address'] = $result["pro_address"];
            $userDetails['pro_title'] = $result["pro_title"];
            $userDetails['pro_location'] = $result["pro_location"];
            $userDetails['pro_rerano'] = $result["pro_rerano"];
            $userDetails['type'] = $result["type"];
            $userDetails['amount'] = $result["amount"];
            $userDetails['area'] = $result["area"];
            $userDetails['amenities'] = $result["amenities"];
            $userDetails['Youtube_link'] = $result["Youtube_link"];
        }
        // array_print($userDetails,true);
        return $userDetails;
    }


    public function addProject($data)
    {
        $db = \Config\Database::connect();
        $dataToInsert = [
            'id' => $data["id"],
            'pro_details_link' => $data["pro_details_link"],
            'pro_address' => $data["pro_address"],
            'pro_title' => $data["pro_title"],
            'pro_location' => $data["pro_location"],
            'pro_rerano' => $data["pro_rerano"],
            'type' => $data["type"],
            'amount' => $data["amount"],
            'area' => $data["area"],
            'Youtube_link' => $data["Youtube_link"],
            'amenities' => $data["amenities"],
        ];
        // array_print($dataToInsert,true);

        $builder = $db->table($this->table_project);
        $builder->insert($dataToInsert);
        if ($db->affectedRows() > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function updateProject($id, $data)
    {
        // array_print($data,true);
        $db = \Config\Database::connect();
        $setClause = '';

        foreach ($data as $column => $value) {
            if ($column === 'pro_id') {
                continue;
            }
            $setClause .= "$column = " . $db->escape($value) . ", ";
        }

        $setClause = rtrim($setClause, ', ');
        $sql = "UPDATE " . $this->table_project . " SET $setClause WHERE pro_id = " . $db->escape($id);
        $query = $db->query($sql);

        return $query ? true : false;
    }
    public function getImageById($id)
    {
        $db = db_connect();
        $builder = $db->table($this->table_project);
        $builder->where('pro_id', $id);
        $result = $builder->get()->getRowArray();
        if ($result) {
            return $result;
        } else {
            return false;
        }
    }
    public function getdetailById($id)
    {
        $db = db_connect();
        $builder = $db->table($this->table_project);
        $builder->where('pro_id', $id);
        $result = $builder->get()->getRowArray();
        if ($result) {
            return $result;
        } else {
            return false;
        }
    }

    public function updateFile($data, $id)
    {
        return $this->db->table($this->table_project)
            ->where('pro_id', $id)
            ->update($data);
    }
    public function deleteOngoingProject($data)
    {
        $id = $data['pro_id']; // Use pro_id directly
        $db = \Config\Database::connect();
        $builder = $db->table($this->table_project);
        $builder->where('pro_id', $id);
        if ($builder->delete()) {
            return true;  // Return true if deletion was successful
        } else {
            return false;  // Return false if there was an error
        }
    }

}