<?php

namespace App\Modules\UserManagement\Controllers;
use App\Modules\UserManagement\Controllers\BaseController;
use App\Modules\UserManagement\Models\Vcard_generator_model;
use CodeIgniter\Controller;
use Config\App;
use Config\Session;
use App\Modules\UserManagement\Helpers;
use App\Modules\UserManagement\Libraries\MA_Upload;
use App\Modules\UserManagement\Libraries\MA_Email;
use App\Modules\UserManagement\Models\SearchModel;
use App\Modules\UserManagement\Libraries\SearchLibrary;
use App\Modules\UserManagement\Libraries\HtmlToJpeg;
use App\Modules\UserManagement\Libraries\Generator;
use App\Modules\UserManagement\Controllers\VQR; // Import the VQR controller
use App\Modules\UserManagement\Libraries\QueryEncrypt;
require_once APPPATH . 'ThirdParty/phpqrcode/qrlib.php';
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
        helper('user_validation', 'url', 'form');
        $charset = config(App::class)->charset;
        $this->logged_in_user = ValidateUser("Vcard_generator");
        $request = service('request');
        $this->page_reference = $request->uri->getPath();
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
            'logged_in_user' => $this->logged_in_user,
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
                "QT-WB/Economical" => "Vcard"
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

        // Default sorting: by 'id' in descending order
        $sort_by = $this->request->getVar('sort_by') ?? 'id';
        $sort_order = strtoupper($this->request->getVar('sort_order') ?? 'DESC');

        // Ensure valid sort order
        $sort_order = ($sort_order === 'ASC' || $sort_order === 'DESC') ? $sort_order : 'DESC';

        $totalRoles = $this->m_obj->GetCountFromTable('eco_contact_details', 'id', $sort_by, $search_term);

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
        echo view("App\Modules\UserManagement\Views\Vcard\list\Filter", $data);
        echo view("App\Modules\UserManagement\Views\Vcard\list\Table", $data);
        echo view("App\Modules\UserManagement\Views\Vcard\list\pagination", $data);
        set_common_views($this->common_bottom_views_conf, $this->data);
    }


    public function getVcardForm($id = "")
    {
        $data = [];
        if (!empty($id)) {
            $data = $this->m_obj->getVcarddetails($id);
        }
        // array_print($data,true);
        helper(['session', 'form', 'url', 'db', 'user_validation']);
        echo view('App\Modules\UserManagement\Views\Vcard\form\Vcard_form', $data);
    }

    public function add_vcard()
    {
        helper(['session', 'form', 'url', 'db', 'user_validation']);
        $request = service('request');
        $validation = \Config\Services::validation();
        $session = \Config\Services::session();

        // Set validation rules
        $validation->setRules([
            'name' => [
                'rules' => 'trim|required|min_length[2]|max_length[50]',
                'label' => 'Name',
                'errors' => [
                    'required' => 'Please enter your name',
                    'min_length' => 'Name must be at least 2 characters long',
                    'max_length' => 'Name cannot exceed 50 characters'
                ]
            ],
            'email' => [
                'rules' => 'trim|required|valid_email',
                'label' => 'Email',
                'errors' => [
                    'required' => 'Please enter your email address',
                    'valid_email' => 'Please enter a valid email address'
                ]
            ],
            'phone' => [
                'rules' => 'trim|required|numeric|min_length[10]|max_length[15]',
                'label' => 'Mobile Number (WORK)',
                'errors' => [
                    'required' => 'Please enter your mobile number',
                    'numeric' => 'Please enter only numbers',
                    'min_length' => 'Mobile number must be at least 10 digits',
                    'max_length' => 'Mobile number cannot exceed 15 digits'
                ]
            ],
            'WhatsApp_no' => [
                'rules' => 'trim|required|numeric|min_length[10]|max_length[15]',
                'label' => 'WhatsApp Number',
                'errors' => [
                    'required' => 'Please enter your WhatsApp number',
                    'numeric' => 'Please enter only numbers',
                    'min_length' => 'WhatsApp number must be at least 10 digits',
                    'max_length' => 'WhatsApp number cannot exceed 15 digits'
                ]
            ],
            'org_name' => [
                'rules' => 'trim|required|min_length[2]|max_length[100]',
                'label' => 'Organization Name',
                'errors' => [
                    'required' => 'Please enter your organization name',
                    'min_length' => 'Organization name must be at least 2 characters long',
                    'max_length' => 'Organization name cannot exceed 100 characters'
                ]
            ],
            'address' => [
                'rules' => 'trim|required|min_length[5]',
                'label' => 'Address',
                'errors' => [
                    'required' => 'Please enter your address',
                    'min_length' => 'Address must be at least 5 characters long'
                ]
            ],
            'Location_City' => [
                'rules' => 'trim|required',
                'label' => 'Location/City',
                'errors' => [
                    'required' => 'Please enter your location/city'
                ]
            ],
            'designation' => [
                'rules' => 'trim|required',
                'label' => 'Designation',
                'errors' => [
                    'required' => 'Please enter your designation'
                ]
            ],
            'website' => [
                'rules' => 'trim|valid_url|permit_empty',
                'label' => 'Website URL',
                'errors' => [
                    'valid_url' => 'Please enter a valid website URL'
                ]
            ]
        ]);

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
            'product_type' => $this->request->getPost('product_type'),
            'sector' => $this->request->getPost('sector'),
            'rootpath' => $this->request->getPost('rootpath'),
            'domainpath' => $this->request->getPost('domainpath')
        ];

        $validation->setRules([
            'name' => [
                'rules' => 'trim|required',
                'label' => 'Name'
            ],
            'email' => [
                'rules' => 'trim|required',
                'label' => 'Email Address'
            ],
            'phone' => [
                'rules' => 'trim|required',
                'label' => 'Phone Number'
            ],
            'WhatsApp_no' => [
                'rules' => 'trim|required',
                'label' => 'WhatsApp Number'
            ],
            'org_name' => [
                'rules' => 'trim|required',
                'label' => 'Organization Name'
            ],
            'address' => [
                'rules' => 'trim|required',
                'label' => 'Address'
            ],
             'Location_City' => [
                'rules' => 'trim|required',
                'label' => 'Location,City'
            ],
            
            "product_type" => [
                'rules' => 'trim|required',
                'label' => 'Product Type'
            ],
        ]);
        // Validate the request
        if ($validation->withRequest($this->request)->run()) {
            // Prepare vCard content with all 15 fields
            $name = $form_values['name'];
            $org_name = $form_values['org_name'];
            $phone = $form_values['phone'];
            $email = $form_values['email'];
            $website = $form_values['website'];
            $title = $form_values['designation'];
            $address = $form_values['address'];
            $sector = $form_values['sector'];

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
            // array_print($form_values,true);
            if (empty($form_values['id'])) {
                $this->m_obj->addVcard($form_values);
            } else {
                $this->m_obj->updateVcard($form_values['id'], $form_values);
            }

            // Redirect after saving
            $redirect = base_url('Vcard');
            $this->build_responce_array($redirect);
        } else {
            $this->getVcardForm($id = "");
        }

    }
    public function generateform($id)
    {
        $data['id'] = $id;
        echo view('App\Modules\UserManagement\Views\Vcard\form\Generate_form', $data);
    }


    public function dtype($id)
    {
        $data = array(
            'id' => $id,
        );
        helper(['session', 'form', 'url', 'db', 'user_validation']);
        echo view('App\Modules\UserManagement\Views\Vcard\form\delete_form', $data);
    }

    public function delete_type()
    {
        helper(['session', 'form', 'url', 'db', 'user_validation']);
        $request = service('request');
        $validation = \Config\Services::validation();
        $session = \Config\Services::session();

        $form_values = $this->request->getPost();
        $id = $this->m_obj->deleteVcard($form_values);
        $redirect = base_url('Vcard');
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
    public function generateQTQR($id)
    {
        $queryEncrypt = new QueryEncrypt();
        $eid = $queryEncrypt->decryptQuery($id);
        $form_values = $this->m_obj->generatorDetails($eid);

        $name = $form_values['name'];
        $org_name = $form_values['org_name'];
        $phone = $form_values['phone'];
        $email = $form_values['email'];
        $website = $form_values['website'];
        $address = $form_values['address'];
        $designation = $form_values['designation'];
        $sector = $form_values['sector'];

        $vCard = "BEGIN:VCARD\n";
        $vCard .= "VERSION:3.0\n";
        $vCard .= "FN:$name\n";
        $vCard .= "ORG:$org_name\n";
        $vCard .= "TITLE:$designation\n";
        $vCard .= "ADR:;;$address;;;;;\n";
        $vCard .= "TEL;TYPE=work:$phone\n";
        $vCard .= "EMAIL:$email\n";
        $vCard .= "URL;TYPE=WORK:$website\n";
        $vCard .= "NOTE:Sector - $sector\n";

        $vCard .= "END:VCARD";

        $qrCodePath = JSON_PATH . 'QT_QR/' . $name . '.png';
        helper(['filesystem']);
        if (!is_dir(JSON_PATH . 'QT_QR/')) {
            mkdir(JSON_PATH . 'QT_QR/', 0777, true);
        }

        $errorCorrectionLevel = 'H';
        $matrixPointSize = 3;

        \QRcode::png($vCard, $qrCodePath, $errorCorrectionLevel, $matrixPointSize, 2);

        return $qrCodePath;

    }

    public function downloadQRQT($id)
    {
        $qrCodePath = $this->generateQTQR($id);
        if ($qrCodePath) {
            if (file_exists($qrCodePath)) {
                header('Content-Description: File Transfer');
                header('Content-Type: image/png');
                header('Content-Disposition: attachment; filename="' . basename($qrCodePath) . '"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($qrCodePath));
                flush();
                readfile($qrCodePath);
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
        echo view("App\Modules\UserManagement\Views\Vcard\details\user_panel", $data);
        echo view("App\Modules\UserManagement\Views\Vcard\details\Vcard_details", $data);
        set_common_views($this->common_bottom_views_conf, $this->data);


    }
    public function Upload($id = "")
    {
        $vCardRecord = $this->m_obj->getImageById($id);
        $data['images'] = [
            'id' => $id,
            'logo' => $vCardRecord['logo'],
            'profile' => $vCardRecord['profile'],
            'background_img' => $vCardRecord['background_img'],
            // 'background_img' => $data['background_img'],
            'main_color' => $vCardRecord['main_color'],
        ];
        echo view('App\Modules\UserManagement\Views\Vcard\form\Upload_form', $data);
    }
    public function getAboutUs($id = "")
    {
        $aboutdetails = $this->m_obj->getAboutDetailsById($id);

        // Using isset() to safely handle missing keys
        $data = [
            'id' => $id,
            'About_Id' => isset($aboutdetails['About_Id']) ? $aboutdetails['About_Id'] : null,
            'Title' => isset($aboutdetails['Title']) ? $aboutdetails['Title'] : '',
            'Description' => isset($aboutdetails['Description']) ? $aboutdetails['Description'] : '',
        ];

        // Directly load the view without additional checks
        echo view('App\Modules\UserManagement\Views\Vcard\form\AboutUs_form', $data);
    }

    public function saveUploadImage($id = "")
    {
        // Get the uploaded files
        $image = $this->request->getFile('logo');
        $image2 = $this->request->getFile('profile');
        $image3 = $this->request->getFile('background_img');

        // Check if the first file is valid and not moved
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move('images', $newName);
            $form_values['logo'] = $newName;

            // Verify file existence after moving
            $filePath = 'images/' . $newName;
            if (file_exists($filePath)) {
                echo $form_values['logo'] . "," . IMGPATH;
            } else {
                return $this->response->setStatusCode(500)->setBody("File could not be saved. Please try again.");
            }
        }
        // Check if the second file is valid and not moved
        elseif ($image2 && $image2->isValid() && !$image2->hasMoved()) {
            $newName2 = $image2->getRandomName();
            $image2->move('images', $newName2);
            $form_values['profile'] = $newName2;

            // Verify file existence after moving
            $filePath = 'images/' . $newName2;
            if (file_exists($filePath)) {
                echo $form_values['profile'] . "," . IMGPATH;
            } else {
                return $this->response->setStatusCode(500)->setBody("File could not be saved. Please try again.");
            }
        }
        // Check if the third file is valid and not moved
        elseif ($image3 && $image3->isValid() && !$image3->hasMoved()) {
            $newName3 = $image3->getRandomName();
            $image3->move('images', $newName3);
            $form_values['background_img'] = $newName3;

            // Verify file existence after moving
            $filePath = 'images/' . $newName3;
            if (file_exists($filePath)) {
                echo $form_values['background_img'] . "," . IMGPATH;
            } else {
                return $this->response->setStatusCode(500)->setBody("File could not be saved. Please try again.");
            }
        } else {
            return $this->response->setStatusCode(400)->setBody("Invalid file upload or file has already been moved.");
        }
    }

    public function saveUploadForm()
    {
        helper(['session', 'form', 'url', 'db', 'user_validation', 'color']);
        $form_values = $this->request->getPost();
        $filesToInsert = []; // Array to hold files for insertion

        // Ensure at least one file field is included and not empty before proceeding
        if (empty($form_values['logo']) && empty($form_values['profile']) && empty($form_values['background_img'])) {
            echo "No image files uploaded.";
            return;
        }

        // Check if the first file exists in the specified directory
        if (!empty($form_values['logo'])) {
            $filePath1 = 'images/' . $form_values['logo'];
            if (!file_exists($filePath1)) {
                echo "The first file does not exist in the specified location.";
                return;
            }
            // Add to the files array for insertion
            $filesToInsert['logo'] = $form_values['logo'];
        }

        // Check if the second file exists in the specified directory
        if (!empty($form_values['profile'])) {
            $filePath2 = 'images/' . $form_values['profile'];
            if (!file_exists($filePath2)) {
                echo "The second file does not exist in the specified location.";
                return;
            }
            // Add to the files array for insertion
            $filesToInsert['profile'] = $form_values['profile'];
        }

        if (!empty($form_values['background_img'])) {
            $filePath2 = 'images/' . $form_values['background_img'];
            if (!file_exists($filePath2)) {
                echo "The third file does not exist in the specified location.";
                return;
            }
            $filesToInsert['background_img'] = $form_values['background_img'];
        }

        if (!empty($form_values['id'])) {
            $filesToInsert['main_color'] = $form_values['main_color'];
            $second_color = lightenColor($filesToInsert['main_color'], 50);
            $third_color = lightenColor($second_color, 80);
            $filesToInsert['second_color'] = $second_color;
            $filesToInsert['third_color'] = $third_color;
            $this->m_obj->updateImageFile($filesToInsert, $form_values['id']);
        }
        // Build the response array
        $redirect = base_url('Vcard');
        $this->build_responce_array($redirect);
    }
    public function saveAboutUs()
    {
        $form_values = $this->request->getPost();
        $validation = \Config\Services::validation();

        $validation->setRules([
            'title' => [
                'label' => 'Title',
                'rules' => 'required'
            ],
            'description' => [
                'label' => 'Description',
                'rules' => 'required'
            ],
        ]);

        if ($validation->withRequest($this->request)->run()) {
            $data = [
                'About_Id' => $form_values['About_Id'] ?? null,
                'id' => $form_values['id'] ?? null,
                'Title' => $form_values['title'],
                'Description' => $form_values['description']
            ];

            if (!empty($form_values['About_Id'])) {
                $this->m_obj->updateAboutUs($data);
            } else {
                $this->m_obj->saveAboutUs($data);
            }

            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'errors' => $validation->getErrors()
            ]);
        }
    }

    public function getProductForm($id = "")
    {
        $productdetails = $this->m_obj->getProductDetailsById($id);

        // Prepare data for the view
        $data['products'] = isset($productdetails) ? $productdetails : []; // Check if product details exist
        $data['id'] = $id;
        $data['Product_Id'] = isset($productdetails[0]['Product_Id']) ? $productdetails[0]['Product_Id'] : null; // Use isset to safely access Product_Id

        // Display the view with the passed data
        echo view('App\Modules\UserManagement\Views\Vcard\form\Product_form', $data);
    }



    public function saveProductDetails()
    {
        $form_values = $this->request->getPost(); // Get form values
// array_print($form_values,true);
        // Check if `fields` is an array and not empty
        if (isset($form_values['fields']) && is_array($form_values['fields']) && !empty($form_values['fields'])) {
            // Prepare the data array for insertion or update
            $data = [];
            foreach ($form_values['fields'] as $field) {
                $data[] = [
                    'id' => $form_values['id'],  // Use the provided 'id' for relational mapping
                    'Product_Services' => $field,              // Individual field value
                ];
            }
            // Check if `Product_Id` is not empty (indicating an update request)
            if (!empty($form_values['Product_Id'])) {
                // Update existing records
                $this->m_obj->updateProductDetails($form_values);

                // Handle adding new records during update
                foreach ($data as $record) {
                    // Check if Product_Services is empty before inserting
                    if (!empty($record['Product_Services'])) {
                        $existingRecord = $this->m_obj->checkIfRecordExists($record['id'], $record['Product_Services']);
                        if (!$existingRecord) {
                            // Insert new records if they don't exist and Product_Services is not empty
                            $this->m_obj->saveProduct([$record]);
                        }
                    }
                }
            } else {
                // Insert new records
                $this->m_obj->saveProduct($data);
            }

            // Redirect or return a response
            return redirect()->to(base_url('Vcard'));
        } else {
            // Handle the case where fields are missing or invalid
            $this->session->setFlashdata('error', 'Fields cannot be empty.');
            return redirect()->to(base_url('Vcard'));
        }
    }




    public function socialMediaForm($id = "")
    {
        // Fetch all social media links for the given ID
        $socialdetails = $this->m_obj->getLinksById($id);

        // Safely handle missing keys with isset()
        $data = [
            'id' => $id,
            'Media_Id' => isset($socialdetails['Media_Id']) ? $socialdetails['Media_Id'] : null,
            'linkedin' => isset($socialdetails['linkedin']) ? $socialdetails['linkedin'] : '',
            'facebook' => isset($socialdetails['facebook']) ? $socialdetails['facebook'] : '',
            'youtube' => isset($socialdetails['youtube']) ? $socialdetails['youtube'] : '',
            'instagram' => isset($socialdetails['instagram']) ? $socialdetails['instagram'] : '',
            'maplink' => isset($socialdetails['maplink']) ? $socialdetails['maplink'] : '',
        ];

        // Load the view with the data
        echo view('App\Modules\UserManagement\Views\Vcard\form\SocialMedia_form', $data);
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
            'maplink' => $form_values['maplink']
        ];
        if (!empty($form_values['Media_Id'])) {
            // Call update method
            $this->m_obj->updateMediaLink($data);
        } else {
            // Call save method
            $this->m_obj->saveMediaLink($data);
        }
        return redirect()->to(base_url('Vcard'));
    }

    public function generator($id)
    {
        $queryEncrypt = new QueryEncrypt();
        $eid = $queryEncrypt->decryptQuery($id);
        $data['Details'] = $this->m_obj->generatorDetails($eid);
        $org_name = strtolower(str_replace(' ', '-', $data['Details']['org_name']));
        $basePath = S_ROOTPATH;
        $orgFolderPath = $basePath . '/economical/' . $org_name;
        $name = strtolower(str_replace(' ', '-', $data['Details']['name']));
        $logo = $data['Details']['logo'];
        $profile = $data['Details']['profile'];
        $background_img = $data['Details']['background_img'];
        $clientFolderPath = $orgFolderPath . '/' . $name;
        $clientFolderPathCss = $orgFolderPath . '/ezycrd-files/css';

        $nameFolderPath = $orgFolderPath . '/' . $name;
        $aufilePath = $basePath . '/economical/' . $org_name . '/ezycrd-files/includes';
        // Create the org_name folder if it doesn't exist
        if (!is_dir($orgFolderPath)) {
            mkdir($orgFolderPath, 0777, true);
        }

        // Create the $name folder inside the org_name folder if it doesn't exist
        if (!is_dir($nameFolderPath)) {
            mkdir($nameFolderPath, 0777, true);
        }

        $sourcePath = $basePath . '/ezycrd-files';
        $destinationFolder = $orgFolderPath . '/ezycrd-files';
        $this->copyFolder($sourcePath, $destinationFolder);

        $logoSourcePath = $basePath . "/images/" . $logo;
        $logoDestinationPath = $destinationFolder . '/images/' . $logo;
        $profileSourcePath = $basePath . "/images/" . $profile;
        $profileDestinationPath = $destinationFolder . '/images/' . $profile;
        $backgroundSourcePath = $basePath . "/images/" . $background_img;
        $backgroundDestinationPath = $destinationFolder . '/images/' . $background_img;

        if (!empty($logo)) {
            if (file_exists($logoSourcePath)) {
                if (!is_dir($destinationFolder . '/images')) {
                    mkdir($destinationFolder . '/images', 0777, true);
                }
                copy($logoSourcePath, $logoDestinationPath);
            }
        }

        if (!empty($profile)) {
            if (file_exists($profileSourcePath)) {
                if (!is_dir($destinationFolder . '/images')) {
                    mkdir($destinationFolder . '/images', 0777, true);
                }
                copy($profileSourcePath, $profileDestinationPath);
            }
        }
        if (!empty($background_img)) {
            if (file_exists($backgroundSourcePath)) {
                if (!is_dir($destinationFolder . '/images')) {
                    mkdir($destinationFolder . '/images', 0777, true);
                }
                copy($backgroundSourcePath, $backgroundDestinationPath);
            }
        }
        $productServicesList = '';
        foreach ($data['Details']['product_services'] as $service) {
            $productServicesList .= '<li>' . htmlspecialchars($service) . '</li>';
        }
        $placeholders = [
            'NAME' => $data['Details']['name'] ?? '',
            'EMAIL' => $data['Details']['email'] ?? '',
            'PHONE' => $data['Details']['phone'] ?? '',
            'ORG_NAME' => $data['Details']['org_name'] ?? '',
            'ADDRESS' => $data['Details']['address'] ?? '',
            'DESIGNATION' => $data['Details']['designation'] ?? '',
            'MAP_LINK' => $data['Details']['maplink'] ?? '',
            'TITLE' => $data['Details']['title'] ?? '',
            'LOGO' => $data['Details']['logo'] ?? '',
            'PROFILE' => $data['Details']['profile'] ?? '',
            'BACKGROUND_IMG' => $data['Details']['background_img'] ?? '',
            'MAIN_COLOR' => $data['Details']['main_color'] ?? '',
            'SECOND_COLOR' => $data['Details']['second_color'] ?? '',
            'THIRD_COLOR' => $data['Details']['third_color'] ?? '',
            'DESCRIPTION' => $data['Details']['description'] ?? '',
            'PRODUCT_SERVICES' => $productServicesList,
            'ORG' => $org_name,
            'VCFNAME' => $name,
             'DOMAINPATH' => $data['Details']['domainpath'] ?? '',
            'ROOTPATH' => $data['Details']['rootpath'] ?? '',
        ];
        $this->createContactDetails($data, $clientFolderPath, $clientFolderPathCss, $placeholders);
        $this->createAboutUs($eid, $aufilePath, $orgFolderPath, $placeholders);
        $this->createProductService($eid, $aufilePath, $clientFolderPathCss, $orgFolderPath, $placeholders);
        $redirect = 'Vcard';
        $this->build_responce_array($redirect);
    }

    public function createContactDetails($data, $clientFolderPath, $clientFolderPathCss, $placeholders)
    {
        $org_name = strtolower(str_replace(' ', '-', $data['Details']['org_name']));
        $basePath = S_ROOTPATH;
        $orgFolderPath = $basePath . 'economical/' . $org_name;
        $name = strtolower(str_replace(' ', '-', $data['Details']['name']));
        $clientFolderPath = $orgFolderPath . '/' . $name;
        $clientFolderPathCss = $orgFolderPath . '/ezycrd-files/css';
        $aupsfilepath = $orgFolderPath . '/ezycrd-files/includes';
        $nameFolderPath = $orgFolderPath . '/' . $name;
        $aufilePath = $basePath . 'economical/' . $org_name . '/ezycrd-files/includes';
        $templatePaths = [
            'index' => S_ROOTPATH . 'app/Modules/UserManagement/Views/Vcard/generator/index.inc',
            'style' => S_ROOTPATH . 'app/Modules/UserManagement/Views/Vcard/generator/style.inc',
            'vcf' => S_ROOTPATH . 'app/Modules/UserManagement/Views/Vcard/generator/vcf.inc',
            'whatsapp' => S_ROOTPATH . 'app/Modules/UserManagement/Views/Vcard/generator/whatsapp.inc',
            // 'config' => "C:/wamp64/www/ezycrd-tool/ezycrd-files/includes/config.php",
            'config' => "/home1/imaginew/public_html/ezycrd-tool/ezycrd-files/includes/config.php",

        ];

        $outputPaths = [
            'index' => $clientFolderPath . '/' . 'index.php',
            'style' => $clientFolderPathCss . '/' . 'style.css',
            'vcf' => $clientFolderPath . '/' . $name . '.vcf',
            'whatsapp' => $clientFolderPath . '/' . 'whatsapp.php',
            'config' => $aufilePath . '/config.php',
        ];

        $websiteLinkHtml = '';
        if (!empty($data['Details']['website'])) {
            $websiteLinkHtml = '
                     <li><a href="' . htmlspecialchars($data['Details']['website']) . '" target="_blank">
                        <img class="img-fluid rounded-circle me-2" src="../ezycrd-files/images/social-icons/globe-icon.svg" alt="Website"><span>Website Link</span></a>
                    </li>
                ';
        }
        $placeholders['WEBSITE_SECTION'] = $websiteLinkHtml;

        // Check if social media links exist
        $socialLinksExist = !empty($data['Details']['facebook']) || !empty($data['Details']['instagram']) || !empty($data['Details']['linkedin']) || !empty($data['Details']['youtube']);

        $placeholders['SOCIAL_MEDIA_SECTION'] = $socialLinksExist ? '
    <section class="main-card-sec mb-3 bg-white" id="social-link">
        <div class="container">
            <div class="social-link-sec">' .
            (!empty($data['Details']['facebook']) ? '
                <div>
                    <a href="' . htmlspecialchars($data['Details']['facebook']) . '" target="_blank">
                        <img src="../ezycrd-files/images/social-icons/facebook-icon.svg" class="img-fluid" alt="Facebook">
                    </a>
                </div>' : '') .
            (!empty($data['Details']['instagram']) ? '
                <div>
                    <a href="' . htmlspecialchars($data['Details']['instagram']) . '" target="_blank">
                        <img src="../ezycrd-files/images/social-icons/instagram-icon.svg" class="img-fluid" alt="Instagram">
                    </a>
                </div>' : '') .
            (!empty($data['Details']['linkedin']) ? '
                <div>
                    <a href="' . htmlspecialchars($data['Details']['linkedin']) . '" target="_blank">
                        <img src="../ezycrd-files/images/social-icons/linkedin-icon.svg" class="img-fluid" alt="LinkedIn">
                    </a>
                </div>' : '') .
            (!empty($data['Details']['youtube']) ? '
                <div>
                    <a href="' . htmlspecialchars($data['Details']['youtube']) . '" target="_blank">
                        <img src="../ezycrd-files/images/social-icons/youtube-icon.svg" class="img-fluid" alt="YouTube">
                    </a>
                </div>' : '') . '
            </div>
        </div>
    </section>' : '';


        // $creationOrder = ['config','index', 'style', 'vcf', 'whatsapp',];
        foreach ($templatePaths as $key => $templatePath) {
            if (file_exists($templatePath)) {
                $templateContent = file_get_contents($templatePath);

                foreach ($placeholders as $placeholder => $value) {
                    $templateContent = str_replace("{{" . $placeholder . "}}", $value, $templateContent);
                }
                file_put_contents($outputPaths[$key], $templateContent);
            }
        }


    }

    public function createAboutUs($id, $clientFolderPath, $orgFolderPath, $placeholders)
    {
        $aupsfilepath = $orgFolderPath . '/ezycrd-files/includes';
        $templatePaths = [
            'au' => S_ROOTPATH . 'app/Modules/UserManagement/Views/Vcard/generator/au.inc',
        ];
        $outputPaths = [
            'au' => $aupsfilepath . '/au.php',
        ];
        foreach ($templatePaths as $key => $templatePath) {
            if (file_exists($templatePath)) {
                $templateContent = file_get_contents($templatePath);
                foreach ($placeholders as $placeholder => $value) {
                    $templateContent = str_replace("{{" . $placeholder . "}}", $value, $templateContent);
                }
                file_put_contents($outputPaths[$key], $templateContent);
            }
        }
    }

    public function createProductService($id, $clientFolderPath, $clientFolderPathCss, $orgFolderPath, $placeholders)
    {
        $aupsfilepath = $orgFolderPath . '/ezycrd-files/includes';
        $templatePaths = [
            'ps' => S_ROOTPATH . 'app/Modules/UserManagement/Views/Vcard/generator/ps.inc',
        ];
        $outputPaths = [
            'ps' => $aupsfilepath . '/ps.php',
        ];
        foreach ($templatePaths as $key => $templatePath) {
            if (file_exists($templatePath)) {
                $templateContent = file_get_contents($templatePath);
                foreach ($placeholders as $placeholder => $value) {
                    $templateContent = str_replace("{{" . $placeholder . "}}", $value, $templateContent);
                }
                file_put_contents($outputPaths[$key], $templateContent);
            }
        }
    }
    public function preview($id = "")
    {
        $queryEncrypt = new QueryEncrypt();
        $eid = $queryEncrypt->decryptQuery($id);
        $data = $this->m_obj->generatorDetails($eid);
        $productServicesList = '';
        foreach ($data['product_services'] as $service) {
            $productServicesList .= '<li>' . htmlspecialchars($service) . '</li>';
        }
        $data['productServicesList'] = $productServicesList;

        echo view('App\Modules\UserManagement\Views\Vcard\generator\Style.php', $data);
        echo view("App\Modules\UserManagement\Views\Vcard\generator\Preview.php", $data);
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
    public function generateWBQR($id)
    {
        $queryEncrypt = new QueryEncrypt();
        $eid = $queryEncrypt->decryptQuery($id);
        $form_values = $this->m_obj->generatorDetails($eid);
        // array_print($form_values, true);
        $name = strtolower(str_replace(' ', '-', $form_values['name']));
        $org_name = strtolower(str_replace(' ', '-', $form_values['org_name']));
        $wb_link = $form_values['domainpath'] . $org_name . '/' . $name;
        $qrCodePath = JSON_PATH . 'WB_QR/' . $name . '.png';

        helper(['filesystem']);
        if (!is_dir(JSON_PATH . 'WB_QR/')) {
            mkdir(JSON_PATH . 'WB_QR/', 0777, true);
        }
        $errorCorrectionLevel = 'H';
        $matrixPointSize = 3;
        \QRcode::png($wb_link, $qrCodePath, $errorCorrectionLevel, $matrixPointSize, 2);
        return $qrCodePath;

    }

    public function downloadWBQR($id)
    {
        $qrCodePath = $this->generateWBQR($id);
        if ($qrCodePath) {
            if (file_exists($qrCodePath)) {
                header('Content-Description: File Transfer');
                header('Content-Type: image/png');
                header('Content-Disposition: attachment; filename="' . basename($qrCodePath) . '"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($qrCodePath));
                flush();
                readfile($qrCodePath);
                exit;
            } else {
                return redirect()->back()->with('error', 'QR Code file not found!');
            }
        } else {
            return redirect()->back()->with('error', 'Record not found!');
        }
    }

    public function deleteFile()
    {
        $form_values = $this->request->getPost();
        $queryEncrypt = new QueryEncrypt();
        $eid = $queryEncrypt->decryptQuery($form_values['id']);
        $relativeDirPath = $this->m_obj->getFileName($eid);
        $directoryPath = $relativeDirPath['delete_path'];
        if (is_dir($directoryPath)) {
            $this->deleteDirectoryRecursively($directoryPath);
            if (rmdir($directoryPath)) {
                $redirect = 'Vcard';
                $this->build_responce_array($redirect);
            } else {
                echo "Failed to delete the directory.";
            }
        } else {
            echo "Directory not found.";
        }
    }
    private function deleteDirectoryRecursively($dir)
    {
        $files = array_diff(scandir($dir), array('.', '..'));
        foreach ($files as $file) {
            $filePath = $dir . DIRECTORY_SEPARATOR . $file;
            if (is_dir($filePath)) {
                $this->deleteDirectoryRecursively($filePath);
                rmdir($filePath);
            } else {
                unlink($filePath);
            }
        }
    }
    
    
  public function downloadFile($id = "")
{
    $queryEncrypt = new QueryEncrypt();
    $eid = $queryEncrypt->decryptQuery($id);
    $relativeDirPath = $this->m_obj->getdownloadFileName($eid); 
    $directoryPath = $relativeDirPath['download_path'];
    
    if (is_dir($directoryPath)) {
        $zipFilePath = $this->createZipFromDirectory($directoryPath);

        if ($zipFilePath && file_exists($zipFilePath)) {
            // Clear output buffer to avoid conflicts
            ob_clean();
            flush();

            // Set headers for download
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="' . basename($zipFilePath) . '"');
            header('Content-Length: ' . filesize($zipFilePath));

            // Output the file directly to the response
            readfile($zipFilePath);

            // Optionally, clean up the temporary zip file after download
            unlink($zipFilePath);
            exit; // Ensure no further output
        } else {
            echo "Failed to create or find zip file.";
        }
    } else {
        echo "Directory not found.";
    }
}

private function createZipFromDirectory($dir)
{
    $zip = new \ZipArchive();
    $zipFilePath = $dir . '.zip';

    if ($zip->open($zipFilePath, \ZipArchive::CREATE) === TRUE) {
        $this->addFilesToZip($zip, $dir);
        $zip->close();
    } else {
        return false;
    }

    return $zipFilePath;
}

private function addFilesToZip($zip, $dir, $baseDir = null)
{
    if ($baseDir === null) {
        $baseDir = $dir;
    }

    $files = array_diff(scandir($dir), ['.', '..']);

    foreach ($files as $file) {
        $filePath = $dir . DIRECTORY_SEPARATOR . $file;
        $relativePath = str_replace($baseDir . DIRECTORY_SEPARATOR, '', $filePath);

        if (is_dir($filePath)) {
            $this->addFilesToZip($zip, $filePath, $baseDir);
        } else {
            $zip->addFile($filePath, $relativePath);
        }
    }
}


    
    private function downloadDirectoryRecursively($dir) {
        $files = array_diff(scandir($dir), array('.', '..')); 
        foreach ($files as $file) {
            $filePath = $dir . DIRECTORY_SEPARATOR . $file;
            if (is_dir($filePath)) {
                $this->deleteDirectoryRecursively($filePath);  
                rmdir($filePath); 
            } else {
                unlink($filePath);
            }
        }
    }
}
