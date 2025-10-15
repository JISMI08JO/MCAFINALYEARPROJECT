<?php

namespace App\Modules\RealEstateManagment\Models;
use App\Modules\RealEstateManagment\Libraries\QueryEncrypt;
use \CodeIgniter\Model;
use App\Modules\RealEstateManagment\Libraries;

class Completed_project_model extends Model
{
    // protected $table = 'tblReventC';
    //  protected $primaryKey = 'fldiEvent';
    function __construct()
    {
        parent::__construct();
        $this->table_name = "completed_project";

        $db = \Config\Database::connect();

    }

    public function getCompletedlist($id, $limit, $offset, $sort_order = 'ASC')
    {

        $userDetails = [];
        $db = db_connect();
        $builder = $db->table($this->table_name);

        // Ensure sort_order is valid
        $sort_order = (strtoupper($sort_order) === 'ASC' || strtoupper($sort_order) === 'DESC') ? $sort_order : 'ASC';

        // Add where condition for the ID
        $builder->where('id', $id);

        $builder->limit($limit, $offset);

        // Execute the query and fetch results
        $results = $builder->get()->getResultArray();
        return $results;
    }

    public function GetCountFromTable($table_name, $id_column)
    {
        $sql = "SELECT COUNT(DISTINCT r.$id_column) AS total FROM $table_name r";
        $query = $this->db->query($sql);
        $result = $query->getRowArray();
        return $result['total'] ?? 0;
    }

    public function getCompleteddetails($comp_id)
    {
        // array_print($id,true);
        $userDetails = [];

        $db = db_connect(); // Getting the database connection instance
        $builder = $db->table($this->table_name);

        $builder->where('comp_id', $comp_id); // Use the $id directly
        $result = $builder->get()->getRowArray();

        if (!empty($result)) {
            $userDetails['comp_id'] = $result["comp_id"]; // Directly assign the ID
            $userDetails['id'] = $result["id"];
            $userDetails['comp_title'] = $result["comp_title"];
            $userDetails['comp_location'] = $result["comp_location"];

        }
        // array_print($userDetails,true);
        return $userDetails;
    }


    public function addProject($data)
    {
        // array_print($data,true);

        $db = \Config\Database::connect();
        $dataToInsert = [
            'id' => $data["id"],
            'comp_title' => $data["comp_title"],
            'comp_location' => $data["comp_location"],

        ];
        // array_print($dataToInsert,true);

        $builder = $db->table($this->table_name);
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
            if ($column === 'comp_id') {
                continue;
            }
            $setClause .= "$column = " . $db->escape($value) . ", ";
        }

        $setClause = rtrim($setClause, ', ');
        $sql = "UPDATE " . $this->table_name . " SET $setClause WHERE comp_id = " . $db->escape($id);
        $query = $db->query($sql);

        return $query ? true : false;
    }
    public function getImageById($id)
    {
        $db = db_connect();
        $builder = $db->table($this->table_name);
        $builder->where('comp_id', $id);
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
        $builder = $db->table($this->table_name);
        $builder->where('comp_id', $id);
        $result = $builder->get()->getRowArray();
        if ($result) {
            return $result;
        } else {
            return false;
        }
    }

    public function updateFile($data, $id)
    {
        ;
        // Insert data into the table using the query builder and the array provided in $data
        return $this->db->table($this->table_name)
            ->where('comp_id', $id)
            ->update($data);
    }
    public function deleteCompletedProject($data)
    {
        // array_print($data,true);

        $id = $data['comp_id']; // Use comp_id directly
        $db = \Config\Database::connect();
        $builder = $db->table($this->table_name);
        $builder->where('comp_id', $id);

        if ($builder->delete()) {
            return true;  // Return true if deletion was successful
        } else {
            return false;  // Return false if there was an error
        }
    }

}