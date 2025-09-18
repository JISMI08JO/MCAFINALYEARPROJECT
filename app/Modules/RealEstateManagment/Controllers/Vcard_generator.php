<?php

namespace App\Modules\RealEstateManagment\Controllers;
use App\Modules\RealEstateManagment\Controllers\BaseController;
use App\Modules\RealEstateManagment\Models\Vcard_generator_model;
use CodeIgniter\Controller;
use Config\App;
use Config\Session;
use App\Modules\RealEstateManagment\Helpers;
use App\Modules\RealEstateManagment\Libraries\MA_Upload;
use App\Modules\RealEstateManagment\Libraries\MA_Email;
use App\Modules\RealEstateManagment\Models\SearchModel;
use App\Modules\RealEstateManagment\Libraries\SearchLibrary;
use App\Modules\RealEstateManagment\Libraries\HtmlToJpeg;
use App\Modules\RealEstateManagment\Libraries\Generator;
use App\Modules\RealEstateManagment\Controllers\VQR; // Import the VQR controller
use App\Modules\RealEstateManagment\Libraries\QueryEncrypt;

/**
 * Class User
 *
 * Displays Fees list, add, edit fees.
 *
 * @package     CodeIgniter
 * @subpackage  Controller
 * @category    Controller
 */
class Vcard_generator extends BaseController
{
    /**
     * 
     * @var	array       $common_top_views_conf          array of Common top view files for layout
     * @var      array       $common_bottom_views_conf       array of Common bottom view files for layout
     * @var      array       $data                           data required for layout elements
     * @var      array       $form_values                    Form post value array
     */

    private $common_top_views_conf;
    private $common_bottom_views_conf;
    private $data;
    private $form_values = array();
    private $logged_in_fees = array();
    private $page_reference;
    private $type_arr = array();

    private $generator;
    /**
     * Constructor - Initialize member variables
     * calls the parent Constructor
     *
     * @param	void
     * @return	void
     */
    function __construct()
    {
        helper(['session', 'form', 'url', 'db', 'user_validation']);
        $charset = config(App::class)->charset;
       // $this->logged_in_user = ValidateUser("Vcard_generator");
        $request = service('request');
        $this->page_reference = $request->uri->getPath();
        $pager = \Config\Services::pager();
        $request = service('request');
        $validation = \Config\Services::validation();
        $session = \Config\Services::session();

        $this->common_top_views_conf = array(
            'html' => TRUE,
            'meta' => TRUE,
            'jquery' => TRUE,
            'bootstrap' => TRUE,
            'font_awesome' => TRUE,
            'theme' => TRUE,
            'custom_js' => TRUE,
            'editor_tinymce' => TRUE,
            'body' => TRUE,
            'header' => TRUE,
            'container_start' => FALSE,
            'breadcrumb' => TRUE
        );
        $this->common_bottom_views_conf = array(
            'container_end' => TRUE,
            'footer' => TRUE,
            'popup' => TRUE,
            'close_body' => TRUE,
            'close_html' => TRUE
        );
        $this->data = array(
            'title' => "Admin Dashboard ",
            'metadata' => array("description" => "Dashboard"),
            'charset' => $charset,
            // 'class_name' =>  $router->controllerName(),

            'class_name' => $request->uri->getPath(),
           // 'logged_in_user' => $this->logged_in_user,
            'breadcrumb_links' => array("Dashboard" => "")
        );
        $this->m_obj = new Vcard_generator_model();
        $this->generator = new Generator();
    }

    /**
     * Default function  display list of Workshop
     *
     * @param	void
     * @return	void
     */
    public function getIndex()
    {
        $this->data['breadcrumb_links'] = [
            "home" => "Dashboard",
            "links" => [
                "Real Estate" => "RealEstate"
            ]
        ];
        helper(['array_helper', 'form', 'page_view', 'session', 'db', 'user_validation', 'array', 'cookie']);
        $pager = \Config\Services::pager();
        $session = \Config\Services::session();
        if (!is_same_page_referer($this->page_reference)) {
            $session->set("search_roles", "");
            $session->set("previous_url", $this->page_reference);
        }

        $currentPage = $this->request->getVar('page') ?: 1;
        $res = GetConfigSettings();
        $perPage = 10; // Number of items per page
        $offset = ($currentPage - 1) * $perPage;

        $search_term = trim($this->request->getVar('search') ?? '');
        // Handle sorting
        $sort_by = in_array($this->request->getVar('sort_by'), ['name']) ? $this->request->getVar('sort_by') : 'name';

        // $sort_by = $this->request->getVar('sort_by') ?: 'fldLocation'; // Default sorting by RoleName
        $sort_order = strtoupper($this->request->getVar('sort_order')) === 'DESC' ? 'DESC' : 'ASC'; // Default to ASC

        $totalRoles = $this->m_obj->GetCountFromTable('rs_contact_details', 'id', $sort_by, $search_term);

        $client_list = $this->m_obj->getVcardlist($perPage, $offset, $search_term, $sort_by, $sort_order);

        $pagerLinks = $pager->makeLinks($currentPage, $perPage, $totalRoles, 'default_full');

        $data = [
            'currentPage' => $currentPage,
            'perPage' => $perPage,
            'client_list' => $client_list,
            'pager' => $pager,
            'pagerLinks' => $pagerLinks,
            'search' => $search_term,
            'sort_by' => $sort_by,
            'sort_order' => $sort_order
        ];

        set_common_views($this->common_top_views_conf, $this->data);
        echo view("App\Modules\RealEstateManagment\Views\Vcard\list\Filter", $data);
        echo view("App\Modules\RealEstateManagment\Views\Vcard\list\Table", $data);
        echo view("App\Modules\RealEstateManagment\Views\Vcard\list\pagination", $data);
        set_common_views($this->common_bottom_views_conf, $this->data);
    }

    public function getVcardForm($id = "")
    {
        $data = [];
        if (!empty($id)) {
            $data = $this->m_obj->getVcarddetails($id);
        }
        
        echo view('App\Modules\RealEstateManagment\Views\Vcard\form\Vcard_form', $data);
    }
    public function member($orgparam,$nameparam)
    {
        $data = [];
        if (!empty($nameparam)) {
            $data = $this->m_obj->getMemberdetails($orgparam,$nameparam);
                    

            $data['completed'] = $this->m_obj->getCompletedprojects($nameparam);
        }
        //array_print($data,true);
        echo view('App\Modules\RealEstateManagment\Views\member\style.php',$data);
        echo view('App\Modules\RealEstateManagment\Views\member\index.php',$data);
    }

    public function generate_vcf($name) {
        // Fetch details from the model
        $result = $this->m_obj->getMemberVcfdetails($name);
       
            $vcard = "BEGIN:VCARD\n";
            $vcard .= "VERSION:3.0\n";
            $vcard .= "FN:" . htmlspecialchars($result['name']) . "\n";
            $vcard .= "N:" . htmlspecialchars($result['name']) . ";;;;\n";
            $vcard .= "EMAIL;TYPE=INTERNET;TYPE=WORK:" . htmlspecialchars($result['email']) . "\n";
            $vcard .= "TEL;TYPE=CELL:" . htmlspecialchars($result['phone']) . "\n";
            $vcard .= "ADR:;;" . htmlspecialchars($result['address']) . ";IN\n";
            $vcard .= "ORG:" . htmlspecialchars($result['org_name']) . "\n"; // Corrected organization name
            $vcard .= "TITLE:" . htmlspecialchars($result['designation']) . "\n"; // Added title/designation
            $vcard .= "URL:" . htmlspecialchars($result['website']) . "\n";
            $vcard .= "CATEGORIES:myContacts\n";
            $vcard .= "END:VCARD";
            $name = preg_replace('/[^A-Za-z0-9_\-]/', '_', $result['name'] ?? 'contact');
            // Set headers for file download
            header('Content-Type: text/vcard');
            header('Content-Disposition: attachment; filename="' . $name . '.vcf"');
           
            // Output the VCF content
            echo $vcard;
            exit;
        }

    public function generate_whatsapp($code)
    {
        $result = $this->m_obj->getMemberVcfdetails($code);

        $result['wp_number']=$result['phone'];
        echo view('App\Modules\RealEstateManagment\Views\member\whatsapp.php',$result);
    }  
    public function add_vcard()
    {
        helper(['session', 'form', 'url', 'db', 'user_validation']);
        $request = service('request');
        $validation = \Config\Services::validation();
        $session = \Config\Services::session();
        $nameparam1=$this->request->getPost('name');
         $domainpath = $this->request->getPost('domainpath');
        $orgparam1=$this->request->getPost('org_name');
        $nameparam = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $nameparam1));  // Remove special characters and convert to lowercase
        $orgparam = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $orgparam1));  // Same for org_name
        $webpage_link =  $domainpath . $orgparam . '/' . $nameparam;
        // Get form values from the request
        $form_values = [
            'id' => $this->request->getPost('id'),
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
             'WhatsApp_no' => $this->request->getPost('WhatsApp_no'),
            'org_name' => $this->request->getPost('org_name'),
            'address' => $this->request->getPost('address'),
            'Location_City' => $this->request->getPost('Location_City'),
            'designation' => $this->request->getPost('designation'),
            'website' => $this->request->getPost('website'),
            'sector' => $this->request->getPost('sector'),
            'domainpath' => $this->request->getPost('domainpath'),
            'rootpath' => $this->request->getPost('rootpath'),
            'orgparam' => $orgparam,
            'nameparam' => $nameparam,
            'webpage_link' => $webpage_link,
        ];
        $validation->setRules([
            'name' => 'required|trim',
            'email' => 'required|trim',
            'phone' => 'required|trim',
            'WhatsApp_no' => 'required|trim',
            'org_name' => 'required|trim',
            'address' => 'required|trim',
            'Location_City' => 'required|trim',
            'designation' => 'required|trim',
            'website' => 'trim',
            'sector' => 'trim',
            'domainpath' => 'required|trim',
            'rootpath' => 'required|trim',
            
        ], [
            'name' => [
                'required' => 'Name is required.',
            ],
            'email' => [
                'required' => 'Email is required.',
            ],
            'phone' => [
                'required' => 'Phone number is required.',
            ],
             'WhatsApp_no' => [
                'required' => 'WhatsApp no number is required.',
            ],
            'org_name' => [
                'required' => 'Organization name is required.',
            ],
            'address' => [
                'required' => 'Address field is required.',
            ],
             'Location_City' => [
                 'required' => 'Location,City field is required.',
            ],
            'designation' => [
                'required' => 'Designation is required.',
            ],
            'website' => [
                'trim' => 'Website field cannot contain extra spaces.',
            ],
            'sector' => [
                'trim' => 'Sector field cannot contain extra spaces.',
            ],
             'domainpath' => [
                 'required' => 'Domainpath field is required.',
            ],
            'rootpath' => [
                'required' => 'Rootpath is required.',
            ],
        ]);
        

        // Validate the request
        if ($validation->withRequest($this->request)->run()) {
            // Prepare vCard content with all fields
            $name = $form_values['name'];
            $org_name = $form_values['org_name'];
            $phone = $form_values['phone'];
            $WhatsApp_no = $form_values['WhatsApp_no'];
            $email = $form_values['email'];
            $website = $form_values['website'];
            $title = $form_values['designation'];
            $address = $form_values['address'];
            $Location_City = $form_values['Location_City'];
            $sector = $form_values['sector'];
            $domainpath = $form_values['domainpath'];
            $rootpath = $form_values['rootpath'];


            // Prepare vCard formatted content
            $vcard_content = "BEGIN:VCARD\nVERSION:3.0\nFN:$name\nORG:$org_name\nADR:;;$address;;;;;\nTEL:$phone\nEMAIL:$email\nURL:$website\nTITLE:$title\nNOTE:$sector\nEND:VCARD";

            // Prepare data for saving
            $data = [
                [
                    "tag.profile.name" => $name,
                    "tag.profile.date" => date('Ymd\THis'), // Current date in specified format
                    "tag.profile.length" => 1,
                    "tag.profile.size" => 172,
                    "tag.profile.data" => [
                        [
                            "tag.profile.fields" => [
                                "field1" => $name,
                                "field2" => $org_name,
                                "field3" => $phone,
                                "field4" => $email,
                                "field5" => $website,
                                "field6" => $address,
                                "field7" => $sector,
                                "field8" => $title, // Adding title field
                            ],
                            "tag.profile.config" => [
                                "requestType" => "5",
                                "itemRecordExtra" => "",
                                "itemDescription" => "$name\n$org_name\n$address\n$phone\n$email\n$website\n$title\n$sector\n",
                                "itemRecord" => $vcard_content,
                            ]
                        ]
                    ]
                ]
            ];

            // Save as JSON file
            $fileName = $form_values['name'] . '.json';
            $filePath = WRITEPATH . 'uploads/vcards/' . $fileName;
            if (!is_dir(WRITEPATH . 'uploads/vcards')) {
                mkdir(WRITEPATH . 'uploads/vcards', 0777, true);
            }

            $jsonData = json_encode($data, JSON_PRETTY_PRINT);
            file_put_contents($filePath, $jsonData);

            // Generate QR code and save vCard
            $vqr = new VQR();
            $QR = $vqr->getGenerate($form_values);
            $qrpath = $vqr->getWBQRGenerate($form_values);
            if (empty($form_values['id'])) {
                $this->m_obj->addVcard($form_values);
            } else {
                $this->m_obj->updateVcard($form_values['id'], $form_values);
            }

            // Redirect after saving
            $redirect = base_url('Rcard');
            $this->build_responce_array($redirect);
        } else {
            $this->getVcardForm($id = "");
        }
    }

       public function delete_type()
    {
      
        $form_values = $this->request->getPost();
        $id = $this->m_obj->deleteVcard($form_values);
        $redirect = base_url('Rcard');
        $this->build_responce_array($redirect);
    }

    public function downloadVcard($id)
    {
        $vCardRecord = $this->m_obj->getVcardById($id);
        if ($vCardRecord) {
            $fileName = $vCardRecord['name'] . '.json';
            $filePath = WRITEPATH . 'uploads/vcards/' . $fileName;

            if (file_exists($filePath)) {

                header('Content-Description: File Transfer');
                header('Content-Type: application/json');
                header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($filePath));
                flush();
                readfile($filePath);
                exit;
            } else {
                return redirect()->back()->with('error', 'File not found!');
            }
        } else {
            return redirect()->back()->with('error', 'Record not found!');
        }
    }

    public function downloadQRCode($id)
    {
        $vCardRecord = $this->m_obj->getVcardById($id);

        if ($vCardRecord) {
            $fileName = $vCardRecord['name'] . '.png';
            $filePath = WRITEPATH . 'uploads/QR/' . $fileName;

            if (file_exists($filePath)) {
                header('Content-Description: File Transfer');
                header('Content-Type: image/png');
                header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($filePath));
                flush();
                readfile($filePath);
                exit;
            } else {
                return redirect()->back()->with('error', 'QR Code file not found!');
            }
        } else {
            return redirect()->back()->with('error', 'Record not found!');
        }
    }
    public function downloadQRCodeWeb($id)
    {
        $StandardRecord = $this->m_obj->getVcardById($id);
        if ($StandardRecord) {
            $fileName = $StandardRecord['name'] . '.png';
            $filePath = WRITEPATH . 'uploads/WB/' . $fileName;

            if (file_exists($filePath)) {
                header('Content-Description: File Transfer');
                header('Content-Type: image/png');
                header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($filePath));
                flush();
                readfile($filePath);
                exit;
            } else {
                return redirect()->back()->with('error', 'QR Code file not found!');
            }
        } else {
            return redirect()->back()->with('error', 'Record not found!');
        }
    }
    public function getDetails($id = "")
    {

        $data['Details'] = $this->m_obj->Details($id);
        $this->data['breadcrumb_links'] = [
            "home" => "Vcard",
            "links" => [
                $data['Details']['name'] => base_url("Vcard"),
            ],
        ];
        //   array_print($data,true);
        set_common_views($this->common_top_views_conf, $this->data);
        echo view("App\Modules\RealEstateManagment\Views\Vcard\details\user_panel", $data);
        echo view("App\Modules\RealEstateManagment\Views\Vcard\details\Vcard_details", $data);
        set_common_views($this->common_bottom_views_conf, $this->data);
    }
    public function dtype($id)
    {
        $data['Details'] = $this->m_obj->Details($id);
        $data['Details']['id']=$id;
        $this->data['breadcrumb_links'] = [
            "home" => "Vcard",
            "links" => [
                $data['Details']['name'] => base_url("Vcard"),
            ],
        ];
        set_common_views($this->common_top_views_conf, $this->data);
        echo view('App\Modules\RealEstateManagment\Views\Vcard\form\delete_form', $data);
        set_common_views($this->common_bottom_views_conf, $this->data);
    }

    public function Upload($id = "")
    {
        $vCardRecord = $this->m_obj->getImageById($id);
        $data['images'] = [
            'id' => $id,
            'logo' => $vCardRecord['logo'],
            'profile' => $vCardRecord['profile'],
            'main_color' => $vCardRecord['main_color'],
        ];
        // array_print($data,true);
        echo view('App\Modules\RealEstateManagment\Views\Vcard\form\Upload_form', $data);
    }
    public function getAboutUs($id = "")
    {
        // Fetch details from the model
        $aboutdetails = $this->m_obj->getAboutDetailsById($id);
        if (isset($aboutdetails['complete_projects'])) {
            $aboutdetails['complete_projects'] = str_replace('+', '', $aboutdetails['complete_projects']);
        }
        // Handle cases where $aboutdetails might be empty or undefined
        $data = [
            'id' => $id,
            'About_Id' => $aboutdetails['About_Id'] ?? '',
            'Description' => $aboutdetails['Description'] ?? '',
            'est_year' => $aboutdetails['est_year'] ?? '',
            'est_customers' => $aboutdetails['est_customers'] ?? '',
            'complete_projects' => $aboutdetails['complete_projects'] ?? '',
            'area_contructed' => $aboutdetails['area_contructed'] ?? '',
        ];
        // Load the view with the prepared data
        echo view('App\Modules\RealEstateManagment\Views\Vcard\form\AboutUs_form', $data);
    }

    public function saveUploadImage($id = "")
    {
        // Get the uploaded files
        $image = $this->request->getFile('logo');
        $image2 = $this->request->getFile('profile');

        // Check if the first file is valid and not moved
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
           
            $image->move('images/Real_Estate/', $newName);
            $form_values['logo'] = $newName;

            // Verify file existence after moving
            $filePath = 'images/Real_Estate/' . $newName;
            
            if (file_exists($filePath)) {
                // Output the file name and path
                echo $form_values['logo'] . "," . RE_IMGPATH;
            } else {
                // Handle file save failure
                return $this->response->setStatusCode(500)->setBody("File could not be saved. Please try again.");
            }
        }
        // Check if the second file is valid and not moved
        elseif ($image2 && $image2->isValid() && !$image2->hasMoved()) {
            $newName2 = $image2->getRandomName();
            $image2->move('images/Real_Estate/', $newName2);
            $form_values['profile'] = $newName2;

            // Verify file existence after moving
            $filePath = 'images/Real_Estate/' . $newName2;
            if (file_exists($filePath)) {
                // Output the file name and path
                echo $form_values['profile'] . "," . RE_IMGPATH;
            } else {
                // Handle file save failure
                return $this->response->setStatusCode(500)->setBody("File could not be saved. Please try again.");
            }
        } else {
            // Handle invalid file upload or no file uploaded
            return $this->response->setStatusCode(400)->setBody("Invalid file upload or file has already been moved.");
        }
    }
    public function saveUploadForm()
    {
        helper(['session', 'form', 'url', 'db', 'user_validation', 'color']);
        $form_values = $this->request->getPost();
        $filesToInsert = []; // Array to hold files for insertion

        // Ensure at least one file field is included and not empty before proceeding
        // if (empty($form_values['logo']) && empty($form_values['profile'])) {
        //     echo "No image files uploaded.";
        //     return;
        // }

        // Check if the first file exists in the specified directory
        if (!empty($form_values['logo'])) {
            $filePath1 = 'images/Real_Estate/' . $form_values['logo'];
            if (!file_exists($filePath1)) {
                echo "The first file does not exist in the specified location.";
                return;
            }
            // Add to the files array for insertion
            $filesToInsert['logo'] = $form_values['logo'];
        }

        // Check if the second file exists in the specified directory
        if (!empty($form_values['profile'])) {
            $filePath2 = 'images/Real_Estate/' . $form_values['profile'];
            if (!file_exists($filePath2)) {
                echo "The second file does not exist in the specified location.";
                return;
            }
            // Add to the files array for insertion
            $filesToInsert['profile'] = $form_values['profile'];
        }

        // Include any other form values if needed
        // e.g., $filesToInsert['otherField'] = $form_values['otherField'];

        // Insert the form values including the valid image files
        if (!empty($form_values['id'])) {
            $filesToInsert['main_color'] = $form_values['main_color'];
            $second_color = lightenColor($filesToInsert['main_color'], 50);
            $third_color = lightenColor($second_color, 80);
            $filesToInsert['second_color'] = $second_color;
            $filesToInsert['third_color'] = $third_color;
            $this->m_obj->updateImageFile($filesToInsert, $form_values['id']);

        }
        // Build the response array
        $redirect = base_url('Rcard');
        $this->build_responce_array($redirect);
    }
    
    public function saveAboutUs()
    {
        $form_values = $this->request->getPost(); // Get form values
        $validation = \Config\Services::validation();

        // Define validation rules
        $validation->setRules([
            'description' => 'required|trim',
        ]);

        // Run the validation
        if ($validation->run($form_values)) {
            $data = [
                'About_Id' => $form_values['About_Id'],
                'id' => $form_values['id'],
                'Description' => $form_values['description'] ?? '',
                'est_year' => $form_values['est_year'] ?? '',
                'est_customers' => $form_values['est_customers'],
                'complete_projects' => ($form_values['complete_projects'] ?? ''),
                'area_contructed' => ($form_values['area_contructed'] ?? ''),
            ];
            // Check if About_Id is not empty
            if (!empty($form_values['About_Id'])) {
                // Call update method
                $this->m_obj->updateAboutUs($data);
            } else {
                // Call save method
                $this->m_obj->saveAboutUs($data);
            }

            // Redirect or return a response
            $redirect = base_url('Rcard');
            $this->build_responce_array($redirect);

        } else {

            $data = [
                'validation' => $validation->getErrors(),
                'form_values' => $form_values // Pass the previous form values back
            ];
            $this->getAboutUs();
            return; 
        }
    }

    public function getWhyUsForm($id = "")
    {
        $whyusdetails = $this->m_obj->getWhyUsById($id);
        $data = [
            'id' => $id,
            'whyus_id' => $whyusdetails['whyus_id']??'',
            'whyus1' => $whyusdetails['whyus1']??'',
            'whyus2' => $whyusdetails['whyus2']??'',
            'whyus3' => $whyusdetails['whyus3']??'',
            'whyus4' => $whyusdetails['whyus4']??'',
            'whyus5' => $whyusdetails['whyus5']??'',
            'whyus6' => $whyusdetails['whyus6']??'',
            'whyus7' => $whyusdetails['whyus7']??'',
            'whyus8' => $whyusdetails['whyus8']??'',
            'whyus9' => $whyusdetails['whyus9']??'',
            'whyus10' => $whyusdetails['whyus10']??'',
        ];
        // Display the view with the passed data
        echo view('App\Modules\RealEstateManagment\Views\Vcard\form\whyUs_form', $data);
    }

    public function saveWhyus()
    {
        $form_values = $this->request->getPost(); // Get form values 
        $data = [
            'id' => $form_values['id'],
            'whyus_id' => $form_values['whyus_id']??'',
            'whyus1' => $form_values['whyus1']??'',
            'whyus2' => $form_values['whyus2']??'',
            'whyus3' => $form_values['whyus3']??'',
            'whyus4' => $form_values['whyus4']??'',
            'whyus5' => $form_values['whyus5']??'',
            'whyus6' => $form_values['whyus6']??'',
            'whyus7' => $form_values['whyus7']??'',
            'whyus8' => $form_values['whyus8']??'',
            'whyus9' => $form_values['whyus9']??'',
            'whyus10' => $form_values['whyus10']??''
        ];
        // Check if About_Id is not empty
        if (!empty($form_values['whyus_id'])) {
            // Call update method
            $this->m_obj->updateWhyusDetails($data);
        } else {
            // Call save method
            $this->m_obj->saveWhyus($data);
        }
        // Redirect or return a response
        return redirect()->to(base_url('Rcard'));
    }

    public function socialMediaForm($id = "")
    {

        // Fetch all social media links for the given ID
        $socialdetails = $this->m_obj->getLinksById($id);
        $data = [
            'id' => $id,
            'Media_Id' => $socialdetails['Media_Id']??'',
            'linkedin' => $socialdetails['linkedin']??'',
            'facebook' => $socialdetails['facebook']??'',
            'youtube' => $socialdetails['youtube']??'',
            'instagram' => $socialdetails['instagram']??'',
            'location' => $socialdetails['location']??'',
        ];

        // Load the view with the data
        echo view('App\Modules\RealEstateManagment\Views\Vcard\form\SocialMedia_form', $data);
    }
    public function saveSocialMedia()
    {
        $form_values = $this->request->getPost(); // Get form values

        // Define validation rules
        // Run the validation (you should define the rules before running the validation)
        $data = [
            'Media_Id' => $form_values['Media_Id'],
            'linkedin' => $form_values['linkedin'],
            'id' => $form_values['id'],
            'facebook' => $form_values['facebook'],
            'youtube' => $form_values['youtube'],
            'instagram' => $form_values['instagram'],
            'location' => $form_values['location']
        ];
        // Check if About_Id is not empty
        if (!empty($form_values['Media_Id'])) {
            // Call update method
            $this->m_obj->updateMediaLink($data);
        } else {
            // Call save method
            $this->m_obj->saveMediaLink($data);
        }
        // Redirect or return a response
        return redirect()->to(base_url('Rcard'));
    }

    public function generator($id)
    {
        $queryEncrypt = new QueryEncrypt();
        $eid = $queryEncrypt->decryptQuery($id);
        $data['Details'] = $this->m_obj->generatorDetails($eid);

        // Retrieve the organization name
        $org_name = $data['Details']['org_name'];
        $basePath = 'D:\Wampp\www\Credia';
        $orgFolderPath = $basePath . '\economical\\' . $org_name;
        $name = $data['Details']['name'];
        $clientFolderPath = $orgFolderPath . '\\' . $name;
        $clientFolderPathCss = $orgFolderPath . '\ezycrd-files\css';
        $nameFolderPath = $orgFolderPath . '\\' . $name;

        // Create the org_name folder if it doesn't exist
        if (!is_dir($orgFolderPath)) {
            mkdir($orgFolderPath, 0777, true);
        }

        // Create the $name folder inside the org_name folder if it doesn't exist
        if (!is_dir($nameFolderPath)) {
            mkdir($nameFolderPath, 0777, true);
        }

        // Source folder path
        $sourcePath = $basePath . '\ezycrd-files';

        // Destination folder path for copying ezycrd_files into org_name
        $destinationFolder = $orgFolderPath . '\ezycrd-files';

        // Copy the entire ezycrd_files folder into the org_name folder
        $this->copyFolder($sourcePath, $destinationFolder);

        // Prepare product/services list
        $productServicesList = '';
        foreach ($data['Details']['product_services'] as $service) {
            $productServicesList .= '<li>' . htmlspecialchars($service) . '</li>';
        }

        // Prepare placeholders for replacing in the template
        $placeholders = [
            'NAME' => $data['Details']['name'] ?? '',
            'EMAIL' => $data['Details']['email'] ?? '',
            'PHONE' => $data['Details']['phone'] ?? '',
            'ORG_NAME' => $data['Details']['org_name'] ?? '',
            'ADDRESS' => $data['Details']['address'] ?? '',
            'DESIGNATION' => $data['Details']['designation'] ?? '',
            'WEBSITE' => $data['Details']['website'] ?? '',
            'LINKEDIN' => $data['Details']['linkedin'] ?? '',
            'FACEBOOK' => $data['Details']['facebook'] ?? '',
            'YOUTUBE' => $data['Details']['youtube'] ?? '',
            'INSTAGRAM' => $data['Details']['instagram'] ?? '',
            'TITLE' => $data['Details']['title'] ?? '',
            'LOGO' => $data['Details']['logo'] ?? '',
            'PROFILE' => $data['Details']['profile'] ?? '',
            'MAIN_COLOR' => $data['Details']['main_color'] ?? '',
            'SECOND_COLOR' => $data['Details']['second_color'] ?? '',
            'THIRD_COLOR' => $data['Details']['third_color'] ?? '',
            'DESCRIPTION' => $data['Details']['description'] ?? '',
            'PRODUCT_SERVICES' => $productServicesList,
            'DOMAINPATH' => $data['Details']['domainpath'] ?? '',
            'ROOTPATH' => $data['Details']['rootpath'] ?? '',
        ];

        // Paths to templates and outputs
        $templatePaths = [
            'index' => APPPATH . 'Modules/RealEstateManagment/Views/Vcard/generator/index.inc',
            'style' => APPPATH . 'Modules/RealEstateManagment/Views/Vcard/generator/style.inc',
            'vcf' => APPPATH . 'Modules/RealEstateManagment/Views/Vcard/generator/vcf.inc',
            'whatsapp' => APPPATH . 'Modules/RealEstateManagment/Views/Vcard/generator/whatsapp.inc',
        ];
        $outputPaths = [
            'index' => $clientFolderPath . '/index.php',
            'style' => $clientFolderPathCss . '/style.css',
            'vcf' => $clientFolderPath . '/' . $name . '.vcf',
            'whatsapp' => $clientFolderPath . '/' . 'whatsapp.php',
        ];

        // Generate files
        foreach ($templatePaths as $key => $templatePath) {
            if (file_exists($templatePath)) {
                $templateContent = file_get_contents($templatePath);
                foreach ($placeholders as $placeholder => $value) {
                    $templateContent = str_replace("{{" . $placeholder . "}}", $value, $templateContent);
                }
                file_put_contents($outputPaths[$key], $templateContent);
            }
        }
        // Redirect after saving
        $redirect = base_url('Rcard');
        $this->build_responce_array($redirect);
    }

    private function copyFolder($source, $destination)
    {
        $directory = opendir($source);

        if (!is_dir($destination)) {
            mkdir($destination, 0777, true);
        }

        while (($file = readdir($directory)) !== false) {
            if ($file !== '.' && $file !== '..') {
                $sourceFile = $source . DIRECTORY_SEPARATOR . $file;
                $destinationFile = $destination . DIRECTORY_SEPARATOR . $file;

                if (is_dir($sourceFile)) {
                    $this->copyFolder($sourceFile, $destinationFile);
                } else {
                    copy($sourceFile, $destinationFile);
                }
            }
        }
        closedir($directory);
    }
    private function build_responce_array($redirect)
    {
        $resp_arr["code"] = 1;
        $resp_arr["redirectPath"] = $redirect;
        echo json_encode($resp_arr);
    }
}
