<?php

namespace App\Modules\StandardManagement\Controllers;
use App\Modules\StandardManagement\Controllers\BaseController;
use App\Modules\StandardManagement\Models\Contact_section_model;
use CodeIgniter\Controller;
use Config\App;
use Config\Session;
use App\Modules\StandardManagement\Helpers;
use App\Modules\StandardManagement\Libraries\MA_Upload;
use App\Modules\StandardManagement\Libraries\MA_Email;
use App\Modules\StandardManagement\Models\SearchModel;
use App\Modules\StandardManagement\Libraries\SearchLibrary;
use App\Modules\StandardManagement\Libraries\HtmlToJpeg;
use App\Modules\StandardManagement\Libraries\Generator;
use App\Modules\StandardManagement\Controllers\VQR; // Import the VQR controller
use App\Modules\StandardManagement\Libraries\QueryEncrypt;

/**
 * Class User
 *
 * Displays Fees list, add, edit fees.
 *
 * @package     CodeIgniter
 * @subpackage  Controller
 * @category    Controller
 */
class Contact_section extends BaseController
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
        $this->logged_in_user = ValidateUser("Contact_section");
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
        $this->m_obj = new Contact_section_model();
        $this->generator = new Generator();
        $this->session = \Config\Services::session();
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
            "WB/Standard" => "StandardCard"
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
    $perPage = (int)($res['record_per_page']);
    $offset = ($currentPage - 1) * $perPage;

    $search_term = trim($this->request->getVar('search') ?? '');
    $sort_by = in_array($this->request->getVar('sort_by'), ['name']) ? $this->request->getVar('sort_by') : 'id';
    $sort_order = strtoupper($this->request->getVar('sort_order')) === 'ASC' ? 'ASC' : 'DESC';

    $totalRoles = $this->m_obj->GetCountFromTable('standard_cd_form', 'id', $sort_by, $search_term);
    $client_list = $this->m_obj->getStandardlist($perPage, $offset, $search_term, $sort_by, $sort_order);
    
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
    echo view("App\Modules\StandardManagement\Views\ContactSection\list\Filter", $data);
    echo view("App\Modules\StandardManagement\Views\ContactSection\list\Table", $data);
    echo view("App\Modules\StandardManagement\Views\ContactSection\list\pagination", $data);
    set_common_views($this->common_bottom_views_conf, $this->data);
}


    private function build_responce_array($redirect)
    {
        $resp_arr["code"] = 1;
        $resp_arr["redirectPath"] = $redirect;
        echo json_encode($resp_arr);
    }
    public function Upload($id = "")
    {
        $StandardRecord = $this->m_obj->getImageById($id);
        $data['images'] = [
            'id' => $id,
            'logo' => $StandardRecord['logo'],
            'profile' => $StandardRecord['profile'],
            'main_color' => $StandardRecord['main_color'],
        ];
        echo view('App\Modules\StandardManagement\Views\ContactSection\form\Upload_form', $data);
    }

    public function saveUploadImage($id = "")
    {
        $image = $this->request->getFile('logo');
        $image2 = $this->request->getFile('profile');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move('images', $newName);
            $form_values['logo'] = $newName;
            $filePath = 'images/' . $newName;
            if (file_exists($filePath)) {
                echo $form_values['logo'] . "," . IMGPATH;
            } else {
                return $this->response->setStatusCode(500)->setBody("File could not be saved. Please try again.");
            }
        }
        elseif ($image2 && $image2->isValid() && !$image2->hasMoved()) {
            $newName2 = $image2->getRandomName();
            $image2->move('images', $newName2);
            $form_values['profile'] = $newName2;
            $filePath = 'images/' . $newName2;
            if (file_exists($filePath)) {
                echo $form_values['profile'] . "," . IMGPATH;
            } else {
                return $this->response->setStatusCode(500)->setBody("File could not be saved. Please try again.");
            }
        } else {
            return $this->response->setStatusCode(400)->setBody("Invalid file upload or file has already been moved.");
        }
    }

    public function submitImage($feildName=""){
        $image = $this->request->getFile('background_img_1');
        if ($image->isValid() && !$image->hasMoved()) {
                $newName = $image->getRandomName();
                $image->move('images', $newName);          
                $form_values['background_img_1'] = $newName;
            }
            $path= IMGPATH;
            echo $form_values['background_img_1'].",".$path;
    }

    public function saveUploadForm()
    {
        helper(['session', 'form', 'url', 'db', 'user_validation', 'color']);
        $form_values = $this->request->getPost();
        $filesToInsert = []; 
        if (empty($form_values['logo']) && empty($form_values['profile'])&& empty($form_values['background_img_1'])) {
            echo "No image files uploaded.";
            return;
        }
        if (!empty($form_values['logo'])) {
            $filePath1 = 'images/' . $form_values['logo'];
            if (!file_exists($filePath1)) {
                echo "The first file does not exist in the specified location.";
                return;
            }
            $filesToInsert['logo'] = $form_values['logo'];
        }
        if (!empty($form_values['profile'])) {
            $filePath2 = 'images/' . $form_values['profile'];
            if (!file_exists($filePath2)) {
                echo "The second file does not exist in the specified location.";
                return;
            }
            $filesToInsert['profile'] = $form_values['profile'];
        }

        if (!empty($form_values['id'])) {
            $filesToInsert['main_color'] = $form_values['main_color'];
            $second_color = lightenColor($filesToInsert['main_color'], 50);
            $third_color = lightenColor($second_color, 80);
            $filesToInsert['second_color'] = $second_color;
            $filesToInsert['third_color'] = $third_color;
            $this->m_obj->updateImageFile($filesToInsert, $form_values['id']);

        }
        $redirect = base_url('StandardCard');
        $this->build_responce_array($redirect);
    }
    public function getStandardForm($id = "")
    {
        $data = [];
        if (!empty($id)) {
            $data = $this->m_obj->getStandarddetails($id);
        }
        helper(['session', 'form', 'url', 'db', 'user_validation']);
        echo view('App\Modules\StandardManagement\Views\ContactSection\form\Standard_form', $data);
    }

    public function add_Standard()
    {
        helper(['session', 'form', 'url', 'db', 'user_validation']);
        $request = service('request');
        $validation = \Config\Services::validation();
        $session = \Config\Services::session();
        $form_values = $this->request->getPost();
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
                'label' => 'Email Address',
                'errors' => [
                    'required' => 'Please enter your email address',
                    'valid_email' => 'Please enter a valid email address'
                ]
            ],
            'phone' => [
                'rules' => 'trim|required|numeric|min_length[10]|max_length[15]',
                'label' => 'Phone Number',
                'errors' => [
                    'required' => 'Please enter your phone number',
                    'numeric' => 'Please enter only numbers',
                    'min_length' => 'Phone number must be at least 10 digits',
                    'max_length' => 'Phone number cannot exceed 15 digits'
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
                'rules' => 'trim|required|min_length[2]',
                'label' => 'Location/City',
                'errors' => [
                    'required' => 'Please enter your location/city',
                    'min_length' => 'Location must be at least 2 characters long'
                ]
            ],
            'designation' => [
                'rules' => 'trim|required|min_length[2]|max_length[50]',
                'label' => 'Designation',
                'errors' => [
                    'required' => 'Please enter your designation',
                    'min_length' => 'Designation must be at least 2 characters long',
                    'max_length' => 'Designation cannot exceed 50 characters'
                ]
            ],
            'layout' => [
                'rules' => 'trim|required',
                'label' => 'Layout',
                'errors' => [
                    'required' => 'Please select a layout'
                ]
            ],
        ]);
        
        if ($validation->withRequest($this->request)->run()) {
            if (empty($form_values['id'])) {
                $this->m_obj->addStandard($form_values);
            } else {
                $this->m_obj->updateStandard($form_values['id'], $form_values);
            }
            $redirect = base_url('StandardCard');
            $this->build_responce_array($redirect);
        } else {
            $this->getStandardForm($id = "");
        }

    }


    public function delete_type()
    {
        helper(['session', 'form', 'url', 'db', 'user_validation']);
        $request = service('request');
        $validation = \Config\Services::validation();
        $session = \Config\Services::session();
        $form_values = $this->request->getPost();
        $id = $this->m_obj->deleteStandard($form_values);
        $redirect = base_url('StandardCard');
        $this->build_responce_array($redirect);
    }
    public function getDetails($id = "")
    {

        $data['Details'] = $this->m_obj->Details($id);
        $this->data['breadcrumb_links'] = [
            "home" => "StandardCard",
            "links" => [
                $data['Details']['name'] => base_url("StandardCard"),
            ],
        ];
        set_common_views($this->common_top_views_conf, $this->data);
        echo view("App\Modules\StandardManagement\Views\ContactSection\details\user_panel", $data);
        echo view("App\Modules\StandardManagement\Views\ContactSection\details\Standard_details", $data);
        set_common_views($this->common_bottom_views_conf, $this->data);


    }
       public function downloadQRCode($id)
    {
        $StandardRecord = $this->m_obj->getStandardById($id);
        if ($StandardRecord) {
            $fileName = $StandardRecord['name'] . '.png';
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


    public function socialMediaForm($id = "")
    {
        $socialdetails = $this->m_obj->getLinksById($id);
        $data = [
            'id' => $id,
            'Media_Id' => $socialdetails['Media_Id'],
            'linkedin' => $socialdetails['linkedin'],
            'facebook' => $socialdetails['facebook'],
            'youtube' => $socialdetails['youtube'],
            'instagram' => $socialdetails['instagram'],
        ];
        echo view('App\Modules\StandardManagement\Views\ContactSection\form\SocialMedia_form', $data);
    }
    public function saveSocialMedia()
    {
        $form_values = $this->request->getPost(); 
        $data = [
            'Media_Id' => $form_values['Media_Id'],
            'linkedin' => $form_values['linkedin'],
            'id' => $form_values['id'],
            'facebook' => $form_values['facebook'],
            'youtube' => $form_values['youtube'],
            'instagram' => $form_values['instagram']
        ];
        if (!empty($form_values['Media_Id'])) {
            $this->m_obj->updateMediaLink($data);
        } else {
            $this->m_obj->saveMediaLink($data);
        }
        return redirect()->to(base_url('StandardCard'));
    }

    
}