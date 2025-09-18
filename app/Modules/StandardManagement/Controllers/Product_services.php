<?php

namespace App\Modules\StandardManagement\Controllers;
use App\Modules\StandardManagement\Controllers\BaseController;
use App\Modules\StandardManagement\Models\PS_model;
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
class Product_services extends BaseController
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
        $this->logged_in_user = ValidateUser("Standard_generator");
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
        $this->m_obj = new PS_model();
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
            "home" => "",
            "links" => [
                "Home" => " "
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

        $totalRoles = $this->m_obj->GetCountFromTable('json_form', 'id', $sort_by, $search_term);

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
        echo view("App\Modules\StandardManagement\Views\Standard\list\Filter", $data);
        echo view("App\Modules\StandardManagement\Views\Standard\list\Table", $data);
        echo view("App\Modules\StandardManagement\Views\Standard\list\pagination", $data);
        set_common_views($this->common_bottom_views_conf, $this->data);
    }

    public function getProductForm($id = "",$layout_name="")
    {
        $data['layout_no']=$layout_name;
        if(!empty($id)){
        $data = $this->m_obj->getProductDetails($id);
        $data['id'] = $id;
        }
       
        if(empty($data['Product_Id'])){
            echo view('App\Modules\StandardManagement\Views\product_services\form\Product_form', $data);
        }else{
            $data['productdetails'] = $this->m_obj->getProductDetailsById($id);
            echo view('App\Modules\StandardManagement\Views\product_services\details\content', $data);
        }

    }
    
    public function getProductDetails($id = "")
    {
        $productdetails = $this->m_obj->getProductDetailsById($id);
        $data=$productdetails;
        $data['id'] = $id;
        echo view('App\Modules\StandardManagement\Views\product_services\form\Product_form', $data);
    }

    // public function submitImage($feildName=""){
    //     $image = $this->request->getFile('image');
    //     if ($image->isValid() && !$image->hasMoved()) {
    //             $newName = $image->getRandomName();
    //             $image->move('images/Product_service/', $newName);          
    //             $form_values['image'] = $newName;
    //         }
    //         $path= SAMPLEPATH .'Product_service/';
    //         echo $form_values['image'].",".$path;
    // }

    public function submitIcon($feildName=""){
        $image = $this->request->getFile('icon');
        if ($image->isValid() && !$image->hasMoved()) {
                $newName = $image->getRandomName();
                $image->move('images/Product_service/', $newName);          
                $icon = $newName;
            }
            $path= SAMPLEPATH .'Product_service/';
            echo $icon.",".$path;
    }
    public function saveProductServices(){
        $form_values = $this->request->getPost();
        $layout_name=$form_values['layout_no'];
        // echo $layout_name; exit;
        switch($layout_name){
            case('Layout-1'):
                $this->saveProductDetails1($form_values);
                break;
            case('Layout-2'):
                $this->saveProductDetails2($form_values);
                break;
            case('Layout-3'):
                $this->saveProductDetails3($form_values);
                break; 
            case('Layout-4'):
                $this->saveProductDetails4($form_values);
                break;
            case('Layout-5'):
                $this->saveProductDetails5($form_values);
                break;
            case('Layout-6'):
                $this->saveProductDetails1($form_values);
                break;
            case('Layout-7'):
                $this->saveProductDetails7($form_values);
                break;
            case('Layout-8'):
                $this->saveProductDetails1($form_values);
                break;
            case('Layout-9'):
                $this->saveProductDetails1($form_values);
                break;
            case('Layout-10'):
                $this->saveProductDetails5($form_values);
                break;
            
        }
    }

    public function saveProductDetails1($form_values)
    {
    $validation = \Config\Services::validation();
    $session = \Config\Services::session();
        if (!empty($_FILES)) {
        $uploadedFiles = []; // Array to hold the names of the uploaded files
        foreach ($_FILES['image']['tmp_name'] as $key => $tmpName) {
            $fileName = $_FILES['image']['name'][$key];
            $fileTmpName = $_FILES['image']['tmp_name'][$key];
            $fileError = $_FILES['image']['error'][$key];
    
            if ($fileError === UPLOAD_ERR_OK) {
                // Generate a random name for the file
                $newName = uniqid() . "_" . $fileName;
                
                $destination = 'images/Product_service/' . $newName;
                if (move_uploaded_file($fileTmpName, $destination)) {
                    $uploadedFiles[] = $newName;
                } else {
                    echo "Error moving file: " . $fileName;
                }
            } 
        }
            $form_values['image'] = $uploadedFiles; 
    }
        $validation->setRules([
            'title.*' => [
                  'label' => 'Title',
                  'rules' => 'required'
              ],
            'description.*' => [
                  'label' => 'Description',
                  'rules' => 'required'
              ],
              'layout_no' => [
                  'label' => 'Layout Name',
                  'rules' => 'required'
              ],
        ]);
       
        // Run the validation
        if ($validation->run($form_values)) {
           $form_values['Product_Id'] = $form_values['Product_Id'] ?? null;
            $form_values['layout_no'] = $form_values['layout_no'] ?? null;

            if (!empty($form_values['Product_Id'])) {
                $this->m_obj->updateProductDetails($form_values);
            } else {
                
                $this->m_obj->save_layout1($form_values);
            }

            $url = base_url('StandardCard');
            $this->build_responce_array($url);
        }else{
           $this->getProductForm();
        }
    }

    public function saveProductDetails2()
    {
        $form_values = $this->request->getPost(); 
        $validation = \Config\Services::validation();
        $session = \Config\Services::session();
        $validation->setRules([
            'title.*' => [
                  'label' => 'Title',
                  'rules' => 'required'
              ],
            'description.*' => [
                  'label' => 'Description',
                  'rules' => 'required'
            ], 
            'layout_no' => [
                'label' => 'Layout No',
                'rules' => 'required'
            ],
        ]);

        if ($validation->withRequest($this->request)->run()) 
        {
            if (!empty($form_values['Product_Id'])) {
                $this->m_obj->updateProductDetails($form_values);
            } else {
                $this->m_obj->save_layout2($form_values);
            }
        
            $url = base_url('StandardCard');
             $this->build_responce_array($url);
        } else {
                $this->getProductForm($id="");
            }
    }

    public function saveProductDetails3()
    {
        $form_values = $this->request->getPost(); 
        $validation = \Config\Services::validation();
        $session = \Config\Services::session();

        if (!empty($_FILES)) {
            $uploadedFiles = []; // Array to hold the names of the uploaded files
            foreach ($_FILES['image']['tmp_name'] as $key => $tmpName) {
                $fileName = $_FILES['image']['name'][$key];
                $fileTmpName = $_FILES['image']['tmp_name'][$key];
                $fileError = $_FILES['image']['error'][$key];
        
                if ($fileError === UPLOAD_ERR_OK) {
                    // Generate a random name for the file
                    $newName = uniqid() . "_" . $fileName;
                    
                    $destination = 'images/Product_service/' . $newName;
                    if (move_uploaded_file($fileTmpName, $destination)) {
                        $uploadedFiles[] = $newName;
                    } else {
                        echo "Error moving file: " . $fileName;
                    }
                } 
            }
                $form_values['image'] = $uploadedFiles; 
        }
        $validation->setRules([
            'description.*' => [
                  'label' => 'Description',
                  'rules' => 'required'
              ],
              'layout_no' => [
                'label' => 'Layout No',
                'rules' => 'required'
            ],
          
        ]);
        
        if ($validation->withRequest($this->request)->run()) 
        {
            if (!empty($form_values['Product_Id'])) {
                $this->m_obj->updateProductDetails($form_values);
            } else {
                $this->m_obj->save_layout3($form_values);
            }
        
            $url = base_url('StandardCard');
             $this->build_responce_array($url);
        } else {
                $this->getProductForm($id="");
            }
    }

    public function saveProductDetails4()
    {
        $form_values = $this->request->getPost(); 
        $validation = \Config\Services::validation();
        $session = \Config\Services::session();
        $validation->setRules([
            'title.*' => [
                  'label' => 'Title',
                  'rules' => 'required'
              ],
            'features.*' => [
                  'label' => 'Features',
                  'rules' => 'required'
              ],
              'layout_no' => [
                'label' => 'Layout No',
                'rules' => 'required'
            ],
        ]);
        if ($validation->withRequest($this->request)->run()) 
        {
            if (!empty($form_values['Product_Id'])) {
                $this->m_obj->updateProductDetails($form_values);
            } else {
                $this->m_obj->save_layout4($form_values);
            }
            $url = base_url('StandardCard');
             $this->build_responce_array($url);
        } else {
                $this->getProductForm($id="");
            }
    }

    public function saveProductDetails5()
    {
        $form_values = $this->request->getPost(); 
        $validation = \Config\Services::validation();
        $session = \Config\Services::session();

        if (!empty($_FILES['icon']['name'][0])) {
            $uploadedFiles = [];
            foreach ($_FILES['icon']['tmp_name'] as $key => $tmpName) {
                $fileName = $_FILES['icon']['name'][$key];
                $fileTmpName = $_FILES['icon']['tmp_name'][$key];
                $fileError = $_FILES['icon']['error'][$key];

                if ($fileError === UPLOAD_ERR_OK) {
                    $newName = uniqid() . "_" . $fileName;
                    $destination = 'images/Product_service/' . $newName;
                    if (move_uploaded_file($fileTmpName, $destination)) {
                        $uploadedFiles[] = $newName;
                    } else {
                        $session->setFlashdata('error', 'File upload failed. Please try again.');
                        return redirect()->back();
                    }
                } 
            }

            if (!empty($uploadedFiles)) {
                $form_values['icon'] = $uploadedFiles;
            }
        }

        $validation->setRules([
            'features.*' => [
                'label' => 'Features',
                'rules' => 'required'
            ],
            'layout_no' => [
                'label' => 'Layout No',
                'rules' => 'required'
            ]
        ]);

        if ($validation->withRequest($this->request)->run()) {
            if (!empty($form_values['Product_Id'])) {
                $this->m_obj->updateProductDetails($form_values);
            } else {
                $this->m_obj->save_layout5($form_values);
            }

            $url = base_url('StandardCard');
            $this->build_responce_array($url);
        } else {
            $this->getProductForm(""); // Removed undefined $id
        }
    }


    public function saveProductDetails7()
    {
        $form_values = $this->request->getPost(); 
        $validation = \Config\Services::validation();
        $session = \Config\Services::session();
        $validation->setRules([
            'features.*' => [
                  'label' => 'Features',
                  'rules' => 'required'
              ],
              'layout_no' => [
                'label' => 'Layout No',
                'rules' => 'required'
            ],
              
        ]);

        if ($validation->withRequest($this->request)->run()) 
        {
            // array_print($form_values,true);
            if (!empty($form_values['Product_Id'])) {
                $this->m_obj->updateProductDetails($form_values);
            } else {
                // echo"test"; exit;
                $this->m_obj->save_layout7($form_values);
            }
        
            $url = base_url('StandardCard');
             $this->build_responce_array($url);
        } else {
                $this->getProductForm($id="");
            }
    }

    private function build_responce_array($redirect)
    {
        $resp_arr["code"] = 1;
        $resp_arr["redirectPath"] = $redirect;
        echo json_encode($resp_arr);
    }
}
