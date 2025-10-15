<?php

namespace App\Modules\RealEstateManagment\Models;
use App\Modules\RealEstateManagment\Libraries\QueryEncrypt;
use \CodeIgniter\Model;
use App\Modules\RealEstateManagment\Libraries;

class User_model extends Model
{
    protected $table = 'ap_user';
    protected $primaryKey = 'user_id';
    function __construct()
    {
        parent::__construct();
        $this->table_name = "ap_user";
        $this->table_name1 ="ap_config";
        $db = \Config\Database::connect();

    }
     protected $allowedFields = [
        'name',
        'email'
    ];
    public function getUserlist($projectData, $logged_in_fees = array())
    {
        $user_list_arr = array();
        $this->query_encrypt = new \App\Modules\RealEstateManagment\Libraries\QueryEncrypt(); // Load the library
    
        // Retrieve any search criteria from session
        $project_search_topic = session()->get("project_search_topic"); // Use session helper
    
        // Check if there is any search criteria and apply it to the query if necessary
        if ($project_search_topic != "") {
            $this->db->like('name', $project_search_topic);
        }
    
        // Loop through the paginated project data
        foreach ($projectData as $user_details) {
            $user_list_arr[] = [
                'user_id' => $this->query_encrypt->encryptQuery($user_details["user_id"]),
                'name' => $user_details["name"],
                'email' => $user_details["email"],
                'type' => $user_details["type"],
                'designation' => $user_details["designation"],
                'created_at' => $user_details["created_at"],
            ];
        }
    
        return $user_list_arr;
    }
  public function get_user_details_list()
{
    $userDetails = [];
    $db = \Config\Database::connect(); // Ensure the database connection is established
    $builder = $db->table($this->table_name);
    $results = $builder->get()->getResultArray();

    if (!empty($results)) {
        foreach ($results as $result) {
            $userDetails[] = [
                'name' => $result["name"],
                'email' => $result["email"],
                'type' => $result["type"],
                'designation' => $result["designation"],
                'created_at' => $result["created_at"]
            ];
        }
    }

    return $userDetails;
}


    public function getSearchByAll($projectData, $name, $email, $type, $designation, $created_at)
    {
        $db = db_connect();
        $builder = $db->table($this->table_name);

        if (!empty($name)) {
            $builder->like('name', $name);
        }

        if (!empty($email)) {
            $builder->like('email', $email);
        }

        if (!empty($type)) {
            $builder->where('type', $type);
        }

        if (!empty($designation)) {
            $builder->like('designation', $designation);
        }

        if (!empty($created_at)) {
            $builder->where('created_at', $created_at);
        }

        // Apply pagination if necessary
        if (!empty($projectData)) {
            $builder->whereIn('user_id', array_column($projectData, 'user_id')); // Apply whereIn condition using IDs from paginated data
        }

        $query = $builder->get();
        return $query->getResultArray();
    }
    public function ConfigSettingsDetails() {
        $db = \Config\Database::connect(); 
        $builder = $db->table($this->table_name1);
        $builder->select("*");
        $result_arr = $builder->get()->getResultArray();
        foreach ($result_arr as $details){
            $rec_per_page = $details['record_per_page'];
        }
        return $rec_per_page;
    }
    
}