<?php

namespace App\Modules\RealEstateManagment\Models;
use App\Modules\RealEstateManagment\Libraries\QueryEncrypt;
use \CodeIgniter\Model;
use App\Modules\RealEstateManagment\Libraries;

class Vcard_generator_model extends Model
{
    function __construct()
    {
        parent::__construct();
        $this->table_name = "rs_contact_details";
        $this->table = "About_Details";
        $this->table_whyus = "why_us";
        $this->table_socialmedia = "rs_socialmedia_link";

        $db = \Config\Database::connect();
    }

    public function getVcardlist($limit, $offset, $search_term = '', $sort_by = 'name', $sort_order = 'ASC')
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
                    'webpage_link' => $result["webpage_link"],
                ];
            }
        }
        return $userDetails;
    }

    public function addVcard($data)
    {
        $db = \Config\Database::connect();
        $dataToInsert = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'org_name' => $data['org_name'],
            'address' => $data['address'],
            'Location_City' => $data['Location_City'],
            'WhatsApp_no' => $data['WhatsApp_no'],
            'designation' => $data['designation'],
            'website' => $data['website'],
            'sector' => $data['sector'],
            'orgparam' => $data['orgparam'],
            'nameparam' => $data['nameparam'],
            'webpage_link' => $data['webpage_link'],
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
                $record['org_name'] = $result['org_name'] ?? '';
                $record['address'] = $result['address'] ?? '';
                $record['designation'] = $result['designation'] ?? '';
                $record['website'] = $result['website'] ?? '';
            }
        }

        return $record;
    }
    public function generatorDetails($id = "")
    {
        $record = [];

        if (!empty($id)) {
            // Initialize the query builder for the main table
            $builder = $this->db->table('rs_contact_details');

            // Select all fields from rs_contact_details and specific fields from the joined tables
            $builder->select('
                rs_contact_details.*, 
                rs_socialmedia_link.linkedin, 
                rs_socialmedia_link.facebook, 
                rs_socialmedia_link.youtube, 
                rs_socialmedia_link.instagram, 
                rs_socialmedia_link.location, 
                about_details.description
            ');

            // Join with related tables
            $builder->join('rs_socialmedia_link', 'rs_socialmedia_link.id = rs_contact_details.id', 'left');
            $builder->join('about_details', 'about_details.id = rs_contact_details.id', 'left');

            // Add the where condition
            $builder->where('rs_contact_details.id', $id);

            // Fetch the main record
            $mainRecord = $builder->get()->getRowArray();

            // Fetch multiple product services
            $productServices = $this->db->table('product_services')
                ->select('product_services')
                ->where('id', $id)
                ->get()
                ->getResultArray();

            // Combine results
            if ($mainRecord) {
                $record = $mainRecord; // Use all fields from rs_contact_details
                $record['product_services'] = array_column($productServices, 'product_services'); // Add product services as an array
            }
        }
        return $record;
    }

    public function updateWhyusDetails($data)
    {
        // Ensure the required fields are available
        if (isset($data['whyus_id'])) {
            $builder = $this->db->table($this->table_whyus); // Replace 'socialmedia' with your actual table name
            $builder->where('whyus_id', $data['whyus_id']); // Match the record by ID
            // Prepare the update data
            $updateData = [
                'whyus1' => $data['whyus1'] ?? null,
                'whyus2' => $data['whyus2'] ?? null,
                'whyus3' => $data['whyus3'] ?? null,
                'whyus4' => $data['whyus4'] ?? null,
                'whyus5' => $data['whyus5'] ?? null,
                'whyus6' => $data['whyus6'] ?? null,
                'whyus7' => $data['whyus7'] ?? null,
                'whyus8' => $data['whyus8'] ?? null,
                'whyus9' => $data['whyus9'] ?? null,
                'whyus10' => $data['whyus10'] ?? null,
            ];

            // Execute the update query
            return $builder->update($updateData);
        }
        // Return false if required fields are missing
        return false;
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
        }

        return $userDetails;
    }
   public function getMemberdetails($orgparam = "", $nameparam = "")
{
    // echo $orgparam;
    // exit();
    if (!empty($nameparam)) {
        // Fetch data from json_form and related tables excluding projects
        $builder = $this->db->table('rs_contact_details');
        $builder->select('
            rs_contact_details.*,
            rs_socialmedia_link.linkedin,facebook,youtube,instagram,location,
            About_Details.Description,est_year,est_customers,complete_projects,area_contructed,
            why_us.whyus1,whyus2,whyus3,whyus4,whyus5,whyus6,whyus7,whyus8,whyus9,whyus10
        ');
        $builder->join('rs_socialmedia_link', 'rs_socialmedia_link.id = rs_contact_details.id', 'left');
        $builder->join('About_Details', 'About_Details.id = rs_contact_details.id', 'left');
        $builder->join('why_us', 'why_us.id = rs_contact_details.id', 'left');
        $builder->where('rs_contact_details.nameparam', $nameparam);
        $builder->where('rs_contact_details.orgparam', $orgparam);

        // Fetch the main record
        $mainRecord = $builder->get()->getRowArray();
        if ($mainRecord) {
            // Filter out empty columns from why_us fields
            $filteredWhyUs = array_filter([
                $mainRecord['whyus1'] ?? null,
                $mainRecord['whyus2'] ?? null,
                $mainRecord['whyus3'] ?? null,
                $mainRecord['whyus4'] ?? null,
                $mainRecord['whyus5'] ?? null,
                $mainRecord['whyus6'] ?? null,
                $mainRecord['whyus7'] ?? null,
                $mainRecord['whyus8'] ?? null,
                $mainRecord['whyus9'] ?? null,
                $mainRecord['whyus10'] ?? null,
            ]);

            // Add filtered why_us data back into the main record
            $mainRecord['why_us'] = $filteredWhyUs;

            // Fetch all related projects for the json_form.id
            if (!empty($mainRecord['id'])) { // Ensure 'id' exists before querying
                $projectsBuilder = $this->db->table('projects');
                $projectsBuilder->select('*');
                $projectsBuilder->where('projects.id', $mainRecord['id']);
                $projectsData = $projectsBuilder->get()->getResultArray();

                // Add projects data to the main record
                $mainRecord['projects'] = $projectsData;
            } else {
                $mainRecord['projects'] = []; // Handle case where 'id' is missing
            }
        }

        return $mainRecord;
    }

    return [];
}


    public function getMemberVcfdetails($nameparam = "")
    {
        if (!empty($nameparam)) {
            // Fetch data from rs_contact_details and related tables excluding projects
            $builder = $this->db->table('rs_contact_details');
            $builder->select('
                rs_contact_details.*,
                rs_socialmedia_link.*,
                About_Details.*,
                why_us.*,
            ');
            $builder->join('rs_socialmedia_link', 'rs_socialmedia_link.id = rs_contact_details.id', 'left');
            $builder->join('About_Details', 'About_Details.id = rs_contact_details.id', 'left');
            $builder->join('why_us', 'why_us.id = rs_contact_details.id', 'left');
            $builder->where('rs_contact_details.nameparam', $nameparam);
            $mainRecord = $builder->get()->getRowArray();
    
            if ($mainRecord) {
                // Filter out empty columns from why_us fields
                $filteredWhyUs = array_filter([
                    $mainRecord['whyus1'] ?? null,
                    $mainRecord['whyus2'] ?? null,
                    $mainRecord['whyus3'] ?? null,
                    $mainRecord['whyus4'] ?? null,
                    $mainRecord['whyus5'] ?? null,
                    $mainRecord['whyus6'] ?? null,
                    $mainRecord['whyus7'] ?? null,
                    $mainRecord['whyus8'] ?? null,
                    $mainRecord['whyus9'] ?? null,
                    $mainRecord['whyus10'] ?? null,

                ]);
    
                // Add filtered why_us data back into the main record
                $mainRecord['why_us'] = $filteredWhyUs;
    
                // Fetch all related projects for the rs_contact_details.id
                $projectsBuilder = $this->db->table('projects');
                $projectsBuilder->select('*');
                $projectsBuilder->where('projects.id', $mainRecord['id']);
                $projectsData = $projectsBuilder->get()->getResultArray();
    
                // Add projects data to the main record
                $mainRecord['projects'] = $projectsData;
            }
    
            return $mainRecord;
        }
    
        return [];
    }
    public function getCompletedProjects($nameparam = "")
    {
        if (!empty($nameparam)) {
            // Fetch data from projects and only select id from rs_contact_details
            $builder = $this->db->table('rs_contact_details');
            $builder->select('
                rs_contact_details.id,   
                completed_project.*     
            ');
            
            // Join rs_contact_details with projects on the 'id' field
            $builder->join('completed_project', 'completed_project.id = rs_contact_details.id', 'left');
            
            // Add conditions for nameparam and project status
            $builder->where('rs_contact_details.nameparam', $nameparam);
           
            
            // Fetch the data
            $mainRecord = $builder->get()->getResultArray();
            
            // Check if there is data
            if ($mainRecord) {
                return $mainRecord;  // Return the combined records from both tables
            }
        }
    
        return [];  // Return empty array if no data is found or nameparam is empty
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
    public function getWhyUsById($id)
    {
        $db = db_connect();
        $builder = $db->table($this->table_whyus);
        $builder->where('id', $id);
        $result = $builder->get()->getRowArray();
        return $result;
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
        // Insert data into the table using the query builder and the array provided in $data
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
                'Description' => $data['Description'],
                'est_year' => $data['est_year'],
                'est_customers' => $data['est_customers'],
                'complete_projects' => $data['complete_projects'],
                'area_contructed' => $data['area_contructed'],
            ];

            // Execute the update query
            return $builder->update($updateData);
        }

        // Return false if required fields are missing
        return false;
    }
    public function saveWhyus($data)
    {
        $this->db->table($this->table_whyus)->insert($data);
        return true; 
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
                'location' => $data['location']
            ];

            // Execute the update query
            return $builder->update($updateData);
        }

        // Return false if required fields are missing
        return false;
    }

    public function deleteVcard($data)
    {
    $id = $data['id']; // Get the primary key from input
    $db = \Config\Database::connect();

    // Start the database transaction
    $db->transStart();

    try {
        // Delete records from all tables
        $db->table('rs_contact_details')->where('id', $id)->delete();
        $db->table('About_Details')->where('id', $id)->delete();
        $db->table('projects')->where('id', $id)->delete();
        $db->table('rs_socialmedia_link')->where('id', $id)->delete();
        $db->table('why_us')->where('id', $id)->delete();

        // Complete the transaction
        $db->transComplete();

        if ($db->transStatus() === false) {
            // If any deletion failed, rollback and return false
            return false;
        }

        return true; // Success
    } catch (\Exception $e) {
        // Rollback transaction on exception and log error
        $db->transRollback();
        log_message('error', 'Error deleting vcard: ' . $e->getMessage());
        return false;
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


}