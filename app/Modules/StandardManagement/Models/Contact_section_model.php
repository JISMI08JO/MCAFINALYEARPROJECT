<?php

namespace App\Modules\StandardManagement\Models;
use App\Modules\StandardManagement\Libraries\QueryEncrypt;
use \CodeIgniter\Model;
use App\Modules\StandardManagement\Libraries;

class Contact_section_model extends Model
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
    public function updateImageFile($data, $id)
    {
        // Update the file data for the given ID
        return $this->db->table($this->table_name)
            ->where('id', $id)
            ->update($data);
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

     public function getStandardlist($limit, $offset, $search_term = '', $sort_by = 'id', $sort_order = 'DESC')
    {
        $userDetails = [];
        $db = db_connect();
        $builder = $db->table($this->table_name);
    
        // Add search condition
        if (!empty($search_term)) {
            $builder->like('name', $search_term, 'both');
        }
    
        // Validate sort_order and default to DESC
        $sort_order = (strtoupper($sort_order) === 'ASC' || strtoupper($sort_order) === 'DESC') ? $sort_order : 'DESC';
    
        // Apply sorting
        if ($sort_by === 'name') {
            $builder->orderBy('name', $sort_order); // Sort by name
        }
    
        // Always sort by id in descending order as fallback
        $builder->orderBy('id', 'DESC');
    
        // Add pagination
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
                    'website' => $result["website"],
                    'domainpath' => $result["domainpath"],
                    'about_list' => $this->getAboutDetails($result["id"])
                ];
            }
        }
    
        return $userDetails;
    }


    public function deleteStandard($data)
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

    public function updateStandard($id, $data) 
    {
        $queryEncrypt = new QueryEncrypt();
        $eid = $queryEncrypt->decryptQuery($id);
        $db = \Config\Database::connect();
        $setClause = '';
        foreach ($data as $column => $value) {
            if ($column === 'id') {
                continue;
            }
            if (is_array($value)) {
                $value = implode(", ", $value);  
            }
            $setClause .= "$column = " . $db->escape($value) . ", ";
            }
            $setClause = rtrim($setClause, ', ');
            $sql = "UPDATE " . $this->table_name . " SET $setClause WHERE id = " . $eid;
            $query = $db->query($sql);
        return $query ? true : false;
    }


    public function addStandard($data)
    {
        $db = \Config\Database::connect();
        $downloadLinks = isset($data['download_link']) ? implode('|', $data['download_link']) : '';
        $org_name = strtolower(str_replace(' ', '-', $data['org_name']));
        $delete_path =S_ROOTPATH.'standard/'.$org_name;
        $download_path =S_ROOTPATH.'standard/'.$org_name;
        $dataToInsert = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'WhatsApp_no' => $data['WhatsApp_no'],
            'org_name' => $data['org_name'],
            'address' => $data['address'],
            'Location_City' => $data['Location_City'],
            'designation' => $data['designation'],
            'website' => $data['website'],
            'sector' => $data['sector'],
            'layout' => $data['layout'],
            'facebook' => $data['facebook'],
            'linkedin' => $data['linkedin'],
            'youtube' => $data['youtube'],
            'instagram' => $data['instagram'],
            'background_img_1' => $data['background_img_1'],
            'download_link' => $downloadLinks,
            'delete_path' => $delete_path,
            'download_path' =>$download_path,
            'MAP_LINK' => $data['MAP_LINK'],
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
    public function getStandarddetails($id)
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
            $userDetails['WhatsApp_no'] = $result["WhatsApp_no"];
            $userDetails['org_name'] = $result["org_name"];
            $userDetails['address'] = $result["address"];
             $userDetails['Location_City'] = $result["Location_City"];
            $userDetails['designation'] = $result["designation"];
            $userDetails['website'] = $result["website"];
            $userDetails['sector'] = $result["sector"];
            $userDetails['facebook'] = $result["facebook"];
            $userDetails['linkedin'] = $result["linkedin"];
            $userDetails['MAP_LINK'] = $result["MAP_LINK"];
            $userDetails['youtube'] = $result["youtube"];
            $userDetails['instagram'] = $result["instagram"];
            $userDetails['download_link'] = $result["download_link"];
            $userDetails['background_img_1'] = $result["background_img_1"];
              $userDetails['domainpath'] = $result["domainpath"];
            $userDetails['rootpath'] = $result["rootpath"];
        }

        return $userDetails;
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
                $record['org_name'] = $result['org_name'] ?? '';
                $record['address'] = $result['address'] ?? '';
                $record['designation'] = $result['designation'] ?? '';
                $record['layout'] = $result['layout'] ?? '';
                $record['website'] = $result['website'] ?? '';
                $record['facebook'] = $result['facebook'] ?? '';
                $record['linkedin'] = $result['linkedin'] ?? '';
                $record['youtube'] = $result['youtube'] ?? '';
                $record['instagram'] = $result['instagram'] ?? '';
                $record['logo'] = $result['logo'] ?? '';
                $record['profile'] = $result['profile'] ?? '';
                $record['background_img_1'] = $result['background_img_1'] ?? '';
            }
        }
    
        return $record;
    }
    public function getStandardById($id)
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
                'instagram' => $data['instagram']
            ];

            // Execute the update query
            return $builder->update($updateData);
        }

        // Return false if required fields are missing
        return false;
    }

    public function getAboutDetails($id)
    {
        $tableName = $this->table;
        $condition = ['id' => $id];
        $query = $this->db->table($tableName)->where($condition)->get();
        $result = $query->getRowArray();
        return $result ? $result : array(); 
    }
}