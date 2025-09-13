<?php

namespace App\Modules\UserManagement\Models;
use App\Modules\UserManagement\Libraries\QueryEncrypt;
use \CodeIgniter\Model;
use App\Modules\UserManagement\Libraries;

class Vcard_generator_model extends Model
{
    // protected $table = 'tblReventC';
    //  protected $primaryKey = 'fldiEvent';
    function __construct()
    {
        parent::__construct();
        $this->table_name = "eco_contact_details";
        $this->table = "eco_about_details";
        $this->table_product = "eco_product_services";
        $this->table_socialmedia = "eco_socialmedia_link";

        $db = \Config\Database::connect();

    }


    public function getVcardlist($limit, $offset, $search_term = '', $sort_by = 'id', $sort_order = 'DESC')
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
        $sort_order = (strtoupper($sort_order) === 'ASC' || strtoupper($sort_order) === 'DESC') ? $sort_order : 'DESC';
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
                    'website' => $result["website"],
                    'domainpath' => $result["domainpath"],
                    'rootpath' => $result["rootpath"]
                ];
            }
        }
        return $userDetails;
    }
    public function getdownloadFileName($id){
        
        $record = [];

        if (!empty($id)) {
            $builder = $this->db->table('eco_contact_details');
            $builder->select('download_path');
            $builder->where('id', $id);
            $record = $builder->get()->getRowArray();
        }
        return $record;
    }

    public function addVcard($data)
    {
        $db = \Config\Database::connect();
        $org_name = strtolower(str_replace(' ', '-', $data['org_name']));
        $delete_path ='/home1/imaginew/public_html/ezycrd-tool/economical/'.$org_name;
        $download_path ='/home1/imaginew/public_html/ezycrd-tool/economical/'.$org_name;
        $dataToInsert = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'WhatsApp_no' => $data['WhatsApp_no'],
            'org_name' => $data['org_name'],
            'address' => $data['address'],
            'address' => $data['Location_City'],
            'designation' => $data['designation'],
            'website' => $data['website'],
            'product_type' => $data['product_type'],
            'sector' => $data['sector'],
            'download_path' =>$download_path,
            'delete_path' => $delete_path,
            'domainpath' => $data['domainpath'],
            'rootpath' => $data['rootpath'],
           
            
        ];

        $builder = $db->table($this->table_name);
        $builder->insert($dataToInsert);
        if ($db->affectedRows() > 0) {
            return true;
        } else {
            return false;
        }
    }
    public function Details($id = "")
    {
        $record = array();
    
        if (!empty($id)) {
            // Use the query builder to fetch the record
            $result = $this->db->table($this->table_name)
                               ->where('id', $id)
                               ->get()
                               ->getRowArray();
    
            if ($result) {
                $record['name'] = $result['name'] ?? '';
                $record['phone'] = $result['phone'] ?? '';
                $record['WhatsApp_no'] = $result['WhatsApp_no'] ?? '';
                $record['org_name'] = $result['org_name'] ?? '';
                $record['address'] = $result['address'] ?? '';
                 $record['Location_City'] = $result['Location_City'] ?? '';
                $record['designation'] = $result['designation'] ?? '';
                $record['website'] = $result['website'] ?? '';
                $record['logo'] = $result['logo'] ?? '';
                $record['profile'] = $result['profile'] ?? '';
                $record['background_img'] = $result['background_img'] ?? '';
                  $record['domainpath'] = $result['domainpath'] ?? '';
                    $record['rootpath'] = $result['rootpath'] ?? '';
            }
        }
    
        return $record;
    }
    public function generatorDetails($id = "")
    {
        $record = [];
    
        if (!empty($id)) {
            // Initialize the query builder for the main table
            $builder = $this->db->table('eco_contact_details');
    
            // Select all fields from eco_contact_details and specific fields from the joined tables
            $builder->select('
                eco_contact_details.*, 
                eco_socialmedia_link.linkedin, 
                eco_socialmedia_link.facebook, 
                eco_socialmedia_link.youtube, 
                eco_socialmedia_link.instagram, 
                eco_socialmedia_link.maplink, 
                eco_about_details.title, 
                eco_about_details.description
            ');
    
            // Join with related tables
            $builder->join('eco_socialmedia_link', 'eco_socialmedia_link.id = eco_contact_details.id', 'left');
            $builder->join('eco_about_details', 'eco_about_details.id = eco_contact_details.id', 'left');
    
            // Add the where condition
            $builder->where('eco_contact_details.id', $id);
    
            // Fetch the main record
            $mainRecord = $builder->get()->getRowArray();
    
            // Fetch multiple product services
            $productServices = $this->db->table('eco_product_services')
                                        ->select('Product_Services')
                                        ->where('id', $id)
                                        ->get()
                                        ->getResultArray();
            // Combine results
            if ($mainRecord) {
                $record = $mainRecord; // Use all fields from eco_contact_details
                $record['product_services'] = array_column($productServices, 'Product_Services'); // Add product services as an array
            }
        }
        return $record;
    }
    
    public function updateProductDetails($form_values)
    {
        foreach ($form_values['ids'] as $index => $id) {
            // Get the corresponding service name from 'ps_list'
            $service_name = $form_values['ps_list'][$index] ?? null;
    
            if ($service_name !== null) { // Ensure there's a corresponding service name
                // Prepare the data for update
                $data = [
                    'Product_Services' => $service_name,
                ];
                // Update the record with the current 'id'
                $this->db->table($this->table_product) // Specify your table name
                    ->where('Product_Id', $id) // Match the 'id'
                    ->update($data); // Perform the update
            }
        }
        return true; // Return success
    }
    public function checkIfRecordExists($id, $product_service)
{
    return $this->db->table($this->table_product)
                    ->where('Product_Id', $id)
                    ->where('Product_Services', $product_service)
                    ->get()
                    ->getRowArray();
}

    public function updateVcard($id, $data)
    {
        $queryEncrypt = new QueryEncrypt();
        $eid = $queryEncrypt->decryptQuery($id);
        $db = \Config\Database::connect();
        $setClause = '';

        foreach ($data as $column => $value) {
            if ($column === 'id') {
                continue;
            }
            $setClause .= "$column = " . $db->escape($value) . ", ";
        }

        $setClause = rtrim($setClause, ', ');
        $sql = "UPDATE " . $this->table_name . " SET $setClause WHERE id = " . $eid;
        $query = $db->query($sql);

        return $query ? true : false;
    }
    public function updateImageFile($data, $id)
    {
        // Update the file data for the given ID
        return $this->db->table($this->table_name)
            ->where('id', $id)
            ->update($data);
    }
    public function getVcarddetails($id)
    {
        $userDetails = [];
        $queryEncrypt = new QueryEncrypt(); // Assuming QueryEncrypt is a custom library

        $dec_id = $queryEncrypt->decryptQuery($id);

        $db = db_connect(); // Getting the database connection instance
        $builder = $db->table($this->table_name);

        $builder->where('id', $dec_id);
        $result = $builder->get()->getRowArray();

        if (!empty($result)) {
            $userDetails['id'] = $queryEncrypt->encryptQuery($result["id"]);
            $userDetails['name'] = $result["name"];
            $userDetails['email'] = $result["email"];
            $userDetails['phone'] = $result["phone"];
            $userDetails['org_name'] = $result["org_name"];
            $userDetails['address'] = $result["address"];
            $userDetails['designation'] = $result["designation"];
            $userDetails['website'] = $result["website"];
            $userDetails['sector'] = $result["sector"];
            $userDetails['product_type'] = $result["product_type"];
             $userDetails['domainpath'] = $result["domainpath"];
            $userDetails['rootpath'] = $result["rootpath"];
            // $userDetails['sm_1'] = $result["sm_1"];
            // $userDetails['sm_2'] = $result["sm_2"];
            // $userDetails['sm_3'] = $result["sm_3"];
            // $userDetails['sm_4'] = $result["sm_4"];
            // $userDetails['sm_5'] = $result["sm_5"];
            // $userDetails['sm_6'] = $result["sm_6"];
        }

        return $userDetails;
    }

    public function getVcardById($id)
    {
        $queryEncrypt = new QueryEncrypt();
        $dec_id = $queryEncrypt->decryptQuery($id);

        $db = db_connect();
        $builder = $db->table($this->table_name);
        $builder->where('id', $dec_id);
        $result = $builder->get()->getRowArray();
        if ($result) {
            return $result;
        } else {
            return false;
        }
    }
    public function getImageById($id)
    {
        $db = db_connect();
        $builder = $db->table($this->table_name);
        $builder->where('id', $id);
        $result = $builder->get()->getRowArray();
        if ($result) {
            return $result;
        } else {
            return false;
        }
    }
    public function getAboutDetailsById($id)
    {
        $db = db_connect();
        $builder = $db->table($this->table);
        $builder->where('id', $id);
        $result = $builder->get()->getRowArray();
        if ($result) {
            return $result;
        } else {
            return false;
        }
    }
    public function getProductDetailsById($id)
    {
        $db = db_connect();
        $builder = $db->table($this->table_product);
        $builder->where('id', $id);
        $result = $builder->get()->getResultArray();
        if ($result) {
            return $result;
        } else {
            return false;
        }
    }
    public function getLinksById($id)
    {
        $db = db_connect();
        $builder = $db->table($this->table_socialmedia);
        $builder->where('id', $id);
        $result = $builder->get()->getRowArray();
        if ($result) {
            return $result;
        } else {
            return false;
        }
    }
    public function saveAboutUs($data)
    {
        return $this->db->table($this->table)->insert($data);
    }
    public function updateAboutUs($data)
    {
        // Ensure the required fields are available
        if (isset($data['About_Id'])) {
            $builder = $this->db->table($this->table); // Replace 'about_us' with your table name
            $builder->where('About_Id', $data['About_Id']); // Match the record by ID

            // Prepare the update data
            $updateData = [
                'About_Id' => $data['About_Id'],
                'id' => $data['id'],
                'Title' => $data['Title'],
                'Description' => $data['Description']
            ];

            return $builder->update($updateData);
        }
        return false;
    }
    public function saveProduct($data)
    {
        if (is_array($data) && !empty($data)) {
            foreach ($data as $item) {
                $this->db->table($this->table_product)->insert($item);
            }
            return true; // Indicate success
        }

        return false; // Return false if data is invalid
    }
    public function saveMediaLink($data)
    {
        // Insert data into the social media table
        $this->db->table($this->table_socialmedia)->insert($data);
    
        return true; // Success
    }
    
    public function updateMediaLink($data)
    {
        // Ensure the required fields are available
        if (isset($data['Media_Id'])) {
            $builder = $this->db->table($this->table_socialmedia); // Replace 'about_us' with your table name
            $builder->where('Media_Id', $data['Media_Id']); // Match the record by ID

            // Prepare the update data
            $updateData = [
                'linkedin' => $data['linkedin'],
                'id' => $data['id'], 
                'facebook' => $data['facebook'], 
                'youtube' => $data['youtube'],
                'instagram' => $data['instagram'],
                'maplink' => $data['maplink']
            ];

            // Execute the update query
            return $builder->update($updateData);
        }

        // Return false if required fields are missing
        return false;
    }


    
    public function deleteVcard($data)
    {
        $id = $data['id'];
        $queryEncrypt = new QueryEncrypt();
        $dec_id = $queryEncrypt->decryptQuery($id);
        $db = \Config\Database::connect();
        $tableName = $this->table_name;
        $builder = $db->table($tableName);
        $builder->where('id', $dec_id);
        if ($builder->delete()) {
            return true;  // Return true if deletion was successful
        } else {
            return false;  // Return false if there was an error
        }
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

    public function getFileName($id){
        $record = [];

        if (!empty($id)) {
            $builder = $this->db->table('eco_contact_details');
            $builder->select('delete_path');
            $builder->where('id', $id);
            $record = $builder->get()->getRowArray();
        }
        return $record;
    }
}