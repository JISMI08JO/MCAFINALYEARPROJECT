<?php

namespace App\Modules\RealEstateManagment\Controllers;
use App\Modules\RealEstateManagment\Controllers\BaseController;
use App\Modules\RealEstateManagment\Models\Ongoing_project_model;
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
class Ongoing_project extends BaseController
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
        $this->m_obj = new Ongoing_project_model();
        $this->generator = new Generator();
    }

    /**
     * Default function  display list of Workshop
     *
     * @param	void
     * @return	void
     */
    public function getIndex($id = "")
    {

        $this->data['breadcrumb_links'] = [
            "home" => "Dashboard",
            "links" => [
                "Home" => base_url('Rcard'), // Link to vCard section
                "Ongoing Project" => base_url('Ongoing_projects/' . $id) // Link to Ongoing Project section
            ]
        ];

        helper(['array_helper', 'form', 'page_view', 'session', 'db', 'user_validation', 'array', 'cookie']);
        $pager = \Config\Services::pager();

        $currentPage = $this->request->getVar('page') ?: 1;
        $perPage = 10; // Number of items per page
        $offset = ($currentPage - 1) * $perPage;

        $sort_order = strtoupper($this->request->getVar('sort_order')) === 'DESC' ? 'DESC' : 'ASC'; // Default to ASC
        $totalRoles = $this->m_obj->GetCountFromTable('projects', 'pro_id');
        $client_list = $this->m_obj->getOngoinglist($id, $perPage, $offset, $sort_order);
        $pagerLinks = $pager->makeLinks($currentPage, $perPage, $totalRoles, 'default_full');

        $data = [
            'currentPage' => $currentPage,
            'perPage' => $perPage,
            'client_list' => $client_list,
            'pager' => $pager,
            'pagerLinks' => $pagerLinks,
            'sort_order' => $sort_order
        ];
        //  array_print($data,true);
        $data['id'] = $id;
        set_common_views($this->common_top_views_conf, $this->data);
        echo view("App\Modules\RealEstateManagment\Views\Ongoing_list\Filter", $data);
        echo view("App\Modules\RealEstateManagment\Views\Ongoing_list\Table", $data);
        echo view("App\Modules\RealEstateManagment\Views\Ongoing_list\pagination", $data);
        set_common_views($this->common_bottom_views_conf, $this->data);
    }
    public function getOngoingForm($id = "")
    {
        // array_print($id,true);
        $data = [];
        if (!empty($id)) {
            $data['form_values'] = $this->m_obj->getOngoingdetails($id);
        }
        $data['id'] = $id;
        // $data['pro_id']=$id;
        // array_print($data,true);
        echo view('App\Modules\RealEstateManagment\Views\Ongoing_form\Add_form', $data);
    }
    public function EditOngoingForm($id = "", $pro_id = "")
    {
        // array_print($id,true);
        $data = [];
        if (!empty($id)) {
            $data['form_values'] = $this->m_obj->getOngoingdetails($pro_id);
        }
        $data['id'] = $id;
        $data['pro_id'] = $pro_id;
        // array_print($data,true);
        echo view('App\Modules\RealEstateManagment\Views\Ongoing_form\Add_form', $data);
    }

    public function add_project()
    {
        helper(['form', 'url']);
        $validation = \Config\Services::validation();
    
        $form_values = $this->request->getPost();
    
        // Custom Validation Rules and Messages
        $validation->setRules([
            'pro_details_link' => 'required',
            'pro_address' => 'required',
            'pro_title' => 'required',
            'pro_location' => 'required',
            'pro_rerano' => 'required',
            'Youtube_link' => 'required',
        ], [
            'pro_details_link' => [
                'required' => 'Details link is required.',
            ],
            'pro_address' => [
                'required' => 'Address field is required.',
            ],
            'pro_title' => [
                'required' => 'Project title is required.',
            ],
            'pro_location' => [
                'required' => 'Location is required.',
            ],
            'pro_rerano' => [
                'required' => 'Rerano field is required.',
            ],
            'Youtube_link' => [
                'required' => 'YouTube link is required.',
            ]
        ]);
    
        if ($validation->withRequest($this->request)->run()) {
            // Check if it's a new or existing record
            if (empty($form_values['pro_id'])) {
                $this->m_obj->addProject($form_values);
            } else {
                $this->m_obj->updateProject($form_values['pro_id'], $form_values);
            }
            
            // Redirect after successful form submission
            $redirect = base_url('Ongoing_projects/' . $form_values['id']);
            $this->build_responce_array($redirect);
        } else {
            // Return to the view with validation errors and form values
            $data = [
                'validation' => $validation,
                'form_values' => $form_values, // Preserve form input values for repopulation
            ];
    
            return view('App\Modules\RealEstateManagment\Views\Ongoing_form\Add_form', $data);
        }
    }
    


    private function build_responce_array($redirect)
    {
        $resp_arr["code"] = 1;
        $resp_arr["redirectPath"] = $redirect;
        echo json_encode($resp_arr);
    }


    public function Upload_image($id = "")
    {
        $image = $this->m_obj->getImageById($id);
        $data['images'] = [
            'id' => $image['id'],
            'pro_id' => $id,
            'image' => $image['image'],
        ];

        echo view('App\Modules\RealEstateManagment\Views\Ongoing_form\imageUpload', $data);
    }


    public function saveForm($fieldName = "")
    {
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move('images/Real_Estate/', $newName);
            $form_values['image'] = $newName;

            // Check if the file actually exists after moving
            $filePath = 'images/Real_Estate/' . $newName;
            if (!file_exists($filePath)) {
                echo "Error: File could not be saved. Please try again.";
                return;
            }

            // Output the file name and path
            echo $form_values['image'] . "," . RE_IMGPATH;
        } else {
            echo "Error: Invalid file upload or file has already been moved.";
            return;
        }
    }

    public function saveUploadForm()
    {
        $form_values = $this->request->getPost();
        $filesToInsert = []; // Array to hold files for insertion

        // array_print($form_values,true);
        // Ensure the file field is included and not empty before proceeding
        if (empty($form_values['image'])) {
            echo "Error: Image file not uploaded.";
            return;
        }

        // Check if file exists in the specified directory
        if (!empty($form_values['image'])) {
            $filePath = 'images/Real_Estate/' . $form_values['image'];
            if (!file_exists($filePath)) {
                echo "Error: The file does not exist in the specified location.";
                return;
            }
            $filesToInsert['image'] = $form_values['image'];
        }

        // Proceed with saving form values
        $this->m_obj->updateFile($filesToInsert, $form_values['pro_id']);
        $redirect = base_url('Ongoing_projects/' . $form_values['id']);
        $this->build_responce_array($redirect);
    }
    public function getDelete($id)
    {
        $detail = $this->m_obj->getdetailById($id);
        $data = [
            'id' => $detail['id'],
            'pro_id' => $id,

        ];

        helper(['session', 'form', 'url', 'db', 'user_validation']);
        echo view('App\Modules\RealEstateManagment\Views\Ongoing_form\Ongoing_delete_form', $data);
    }
    public function delete()
    {
        $form_values = $this->request->getPost();
        $id = $this->m_obj->deleteOngoingProject($form_values);

        $redirect = base_url('Ongoing_projects/' . $form_values['id']);
        $this->build_responce_array($redirect);
    }
}